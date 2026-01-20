<?php

namespace App\Services;

use App\Models\WorkflowHistorique;
use App\Models\WorkflowVersion;
use App\Support\WorkflowState;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkflowService
{
    public function __construct(
        private readonly WorkflowNotificationService $notificationService
    ) {
    }

    public function transition(Model $model, string $to, ?string $commentaire = null, ?string $justification = null): array
    {
        $user = Auth::user();
        $from = $this->getState($model);
        $to = WorkflowState::normalize($to);

        if (!WorkflowState::canTransition($from, $to)) {
            $this->notificationService->notifyUnauthorized($model, 'Transition non autorisee.', $user);
            return ['ok' => false, 'message' => 'Transition non autorisee.'];
        }

        if (!$this->isAuthorizedForTransition($user, $model, $to)) {
            $this->notificationService->notifyUnauthorized($model, 'Tentative non autorisee.', $user);
            return ['ok' => false, 'message' => 'Tentative non autorisee.'];
        }

        if ($to === WorkflowState::RECTIFICATION_REQUESTED && !$justification) {
            return ['ok' => false, 'message' => 'Justification obligatoire pour une demande de rectification.'];
        }

        if (in_array($to, [WorkflowState::IN_REVIEW, WorkflowState::VALIDATED, WorkflowState::LOCKED, WorkflowState::RECTIFIED], true)) {
            $ownerId = $this->resolveOwnerId($model);
            if ($ownerId && $user && (int) $ownerId === (int) $user->id) {
                return ['ok' => false, 'message' => 'Un acteur ne peut pas valider ses propres donnees.'];
            }
        }

        $this->ensureVersion($model, $user?->id);

        $attribute = $this->resolveStateAttribute($model);
        $model->update([$attribute => $to]);

        if ($to === WorkflowState::RECTIFIED) {
            $this->bumpVersion($model, $user?->id);
        }

        $this->logHistory($model, $from, $to, $commentaire, $justification);
        $this->notificationService->notifyTransition($model, $from, $to, $this->resolveActionLabel($to), $user, $commentaire);

        return ['ok' => true, 'message' => 'Transition effectuee.'];
    }

    public function getState(Model $model): string
    {
        $attribute = $this->resolveStateAttribute($model);
        return WorkflowState::normalize($model->getAttribute($attribute));
    }

    public function isFrozen(Model $model): bool
    {
        $state = $this->getState($model);
        return in_array($state, [WorkflowState::VALIDATED, WorkflowState::LOCKED, WorkflowState::RECTIFIED], true);
    }

    public function ensureVersion(Model $model, ?int $userId): void
    {
        WorkflowVersion::query()->firstOrCreate(
            [
                'objet_type' => $model::class,
                'objet_id' => $model->getKey(),
                'version' => 1,
            ],
            [
                'parent_version_id' => null,
                'user_id' => $userId,
            ]
        );
    }

    private function bumpVersion(Model $model, ?int $userId): void
    {
        DB::transaction(function () use ($model, $userId) {
            $latest = WorkflowVersion::query()
                ->where('objet_type', $model::class)
                ->where('objet_id', $model->getKey())
                ->orderByDesc('version')
                ->lockForUpdate()
                ->first();

            $version = ($latest?->version ?? 0) + 1;

            WorkflowVersion::create([
                'objet_type' => $model::class,
                'objet_id' => $model->getKey(),
                'version' => $version,
                'parent_version_id' => $latest?->id,
                'user_id' => $userId,
            ]);
        });
    }

    private function resolveStateAttribute(Model $model): string
    {
        return in_array('statut_validation', $model->getFillable(), true) ? 'statut_validation' : 'statut';
    }

    private function resolveOwnerId(Model $model): ?int
    {
        return match (true) {
            $model->getAttribute('responsable_user_id') => (int) $model->getAttribute('responsable_user_id'),
            $model->getAttribute('uploaded_by') => (int) $model->getAttribute('uploaded_by'),
            method_exists($model, 'indicateur') && $model->indicateur?->responsable_user_id => (int) $model->indicateur->responsable_user_id,
            method_exists($model, 'papElement') && $model->papElement?->responsable_user_id => (int) $model->papElement->responsable_user_id,
            default => null,
        };
    }

    private function isAuthorizedForTransition($user, Model $model, string $to): bool
    {
        if (!$user) {
            return false;
        }

        if (!$this->hasStructureAccess($user, $model)) {
            return false;
        }

        return match ($to) {
            WorkflowState::SUBMITTED => $user->can($this->resolvePermission($model, 'update'))
                || $user->can($this->resolvePermission($model, 'create')),
            WorkflowState::IN_REVIEW => $user->can($this->resolvePermission($model, 'validate')),
            WorkflowState::VALIDATED => $user->hasAnyRole(['SG', 'DPPB', 'Presidence', 'VicePresidence', 'Commissaire']),
            WorkflowState::LOCKED => $user->hasAnyRole(['Audit']),
            WorkflowState::RECTIFICATION_REQUESTED => $user->hasAnyRole(['Audit', 'SG', 'DPPB', 'Presidence', 'VicePresidence', 'Commissaire']),
            WorkflowState::RECTIFIED => $user->hasAnyRole(['SG', 'DPPB', 'Presidence', 'VicePresidence', 'Commissaire']),
            default => false,
        };
    }

    private function hasStructureAccess($user, Model $model): bool
    {
        if (method_exists($user, 'hasGlobalAccess') && $user->hasGlobalAccess()) {
            return true;
        }

        $userStructureId = $user->structure_id ?? null;
        if (!$userStructureId) {
            return false;
        }

        $structureIds = $this->resolveStructureIds($model);
        if ($structureIds === []) {
            return false;
        }

        return in_array((int) $userStructureId, $structureIds, true);
    }

    private function resolveStructureIds(Model $model): array
    {
        $structureIds = [];

        if ($model->getAttribute('responsable_structure_id')) {
            $structureIds[] = (int) $model->getAttribute('responsable_structure_id');
        }

        if (method_exists($model, 'papElement')) {
            $papElement = $model->papElement;
            if ($papElement?->responsable_structure_id) {
                $structureIds[] = (int) $papElement->responsable_structure_id;
            }
        }

        if (method_exists($model, 'indicateur')) {
            $indicateur = $model->indicateur;
            if ($indicateur?->responsable_structure_id) {
                $structureIds[] = (int) $indicateur->responsable_structure_id;
            }
        }

        if ($model instanceof \App\Models\Document && method_exists($model, 'liens')) {
            $model->loadMissing('liens.papElement', 'liens.indicateur');
            foreach ($model->liens as $lien) {
                if ($lien->papElement?->responsable_structure_id) {
                    $structureIds[] = (int) $lien->papElement->responsable_structure_id;
                }
                if ($lien->indicateur?->responsable_structure_id) {
                    $structureIds[] = (int) $lien->indicateur->responsable_structure_id;
                }
            }
        }

        return array_values(array_unique($structureIds));
    }

    private function resolvePermission(Model $model, string $action): string
    {
        $prefix = match (true) {
            $model instanceof \App\Models\PapElement => 'pap_elements',
            $model instanceof \App\Models\Indicateur => 'indicateurs',
            $model instanceof \App\Models\IndicateurValeur => 'indicateurs',
            $model instanceof \App\Models\BudgetLigne => 'budgets',
            $model instanceof \App\Models\Document => 'documents',
            default => '',
        };

        return $prefix ? "{$prefix}.{$action}" : $action;
    }

    private function logHistory(Model $model, string $from, string $to, ?string $commentaire, ?string $justification): void
    {
        $userId = Auth::id();

        WorkflowHistorique::create([
            'objet_type' => $model::class,
            'objet_id' => $model->getKey(),
            'etat_avant' => $from,
            'etat_apres' => $to,
            'commentaire' => $commentaire,
            'action' => $this->resolveActionLabel($to),
            'role' => Auth::user()?->getRoleNames()?->implode(','),
            'justification' => $justification,
            'user_id' => $userId,
            'meta' => [
                'ip' => request()->ip(),
            ],
        ]);
    }

    private function resolveActionLabel(string $state): string
    {
        return match (WorkflowState::normalize($state)) {
            WorkflowState::SUBMITTED => 'SOUMISSION',
            WorkflowState::IN_REVIEW => 'REVUE',
            WorkflowState::VALIDATED => 'VALIDATION',
            WorkflowState::LOCKED => 'VERROUILLAGE',
            WorkflowState::RECTIFICATION_REQUESTED => 'RECTIFICATION_DEMANDEE',
            WorkflowState::RECTIFIED => 'RECTIFICATION_VALIDEE',
            default => 'MISE_A_JOUR',
        };
    }
}
