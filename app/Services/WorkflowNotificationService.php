<?php

namespace App\Services;

use App\Models\User;
use App\Models\WorkflowNotification;
use App\Notifications\WorkflowEventNotification;
use App\Support\WorkflowState;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;

class WorkflowNotificationService
{
    public function notifyTransition(Model $model, string $from, string $to, string $action, ?User $actor, ?string $commentaire = null): void
    {
        $recipients = $this->resolveRecipients($model, $from, $to);
        if ($recipients->isEmpty()) {
            return;
        }

        $payload = $this->buildPayload($model, $to, $action, $commentaire);
        $deadline = $this->resolveDeadline($to);
        Notification::send($recipients, new WorkflowEventNotification($payload));

        $this->logNotification($recipients, $model, $to, $action, $payload, $actor, false, $deadline);
    }

    public function notifyUnauthorized(Model $model, string $reason, ?User $actor): void
    {
        $recipients = User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', ['Admin', 'DSI', 'Audit']))
            ->get();

        if ($recipients->isEmpty()) {
            return;
        }

        $payload = [
            'title' => 'Alerte de securite workflow',
            'message' => $reason,
            'objet' => $this->resolveObjectLabel($model),
            'etat' => WorkflowState::label($this->resolveState($model)),
            'action' => 'Revue de securite',
            'date_limite' => now()->addDay()->format('d/m/Y'),
            'lien' => $this->resolveObjectLink($model),
            'priorite' => 'critique',
        ];

        Notification::send($recipients, new WorkflowEventNotification($payload));

        $this->logNotification($recipients, $model, $this->resolveState($model), 'SECURITY_ALERT', $payload, $actor, true);
    }

    private function resolveRecipients(Model $model, string $from, string $to)
    {
        $state = WorkflowState::normalize($to);
        $owner = $this->resolveOwner($model);
        $validators = $this->resolveTechnicalValidators($model);
        $authorities = $this->resolveAuthorities();
        $auditors = $this->resolveAuditors();

        return match ($state) {
            WorkflowState::SUBMITTED => $validators,
            WorkflowState::IN_REVIEW => $authorities,
            WorkflowState::VALIDATED => $this->mergeUsers($owner, $authorities),
            WorkflowState::LOCKED => $auditors,
            WorkflowState::RECTIFICATION_REQUESTED => $this->mergeUsers($owner, $auditors),
            WorkflowState::RECTIFIED => $this->mergeUsers($owner, $validators, $authorities, $auditors),
            default => collect(),
        };
    }

    private function resolveOwner(Model $model)
    {
        $ownerId = $this->resolveOwnerId($model);
        if (!$ownerId) {
            return collect();
        }

        return User::query()->whereKey($ownerId)->get();
    }

    private function resolveOwnerId(Model $model): ?int
    {
        return match (true) {
            method_exists($model, 'getAttribute') && $model->getAttribute('responsable_user_id') => (int) $model->getAttribute('responsable_user_id'),
            method_exists($model, 'getAttribute') && $model->getAttribute('uploaded_by') => (int) $model->getAttribute('uploaded_by'),
            $model->relationLoaded('indicateur') && $model->indicateur?->responsable_user_id => (int) $model->indicateur->responsable_user_id,
            method_exists($model, 'indicateur') && $model->indicateur?->responsable_user_id => (int) $model->indicateur->responsable_user_id,
            $model->relationLoaded('papElement') && $model->papElement?->responsable_user_id => (int) $model->papElement->responsable_user_id,
            method_exists($model, 'papElement') && $model->papElement?->responsable_user_id => (int) $model->papElement->responsable_user_id,
            default => null,
        };
    }

    private function resolveTechnicalValidators(Model $model)
    {
        $permission = match (true) {
            $model instanceof \App\Models\PapElement => 'pap_elements.validate',
            $model instanceof \App\Models\Indicateur => 'indicateurs.validate',
            $model instanceof \App\Models\IndicateurValeur => 'indicateurs.validate',
            $model instanceof \App\Models\BudgetLigne => 'budgets.validate',
            $model instanceof \App\Models\Document => 'documents.validate',
            default => null,
        };

        if (!$permission) {
            return collect();
        }

        return User::permission($permission)->get();
    }

    private function resolveAuthorities()
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', [
                'SG',
                'DPPB',
                'Presidence',
                'VicePresidence',
                'Commissaire',
            ]))
            ->get();
    }

    private function resolveAuditors()
    {
        return User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', ['Audit']))
            ->get();
    }

    private function mergeUsers(...$collections)
    {
        return collect($collections)
            ->flatten()
            ->filter()
            ->unique('id')
            ->values();
    }

    private function buildPayload(Model $model, string $to, string $action, ?string $commentaire): array
    {
        return [
            'title' => 'Notification workflow',
            'message' => $commentaire ?: 'Une action est requise sur une donnee critique.',
            'objet' => $this->resolveObjectLabel($model),
            'etat' => WorkflowState::label($to),
            'action' => $action,
            'date_limite' => $this->resolveDeadline($to)?->format('d/m/Y'),
            'lien' => $this->resolveObjectLink($model),
            'priorite' => $this->resolvePriority($to),
        ];
    }

    private function resolveObjectLabel(Model $model): string
    {
        foreach (['code', 'libelle', 'nom', 'annee'] as $field) {
            if ($model->getAttribute($field)) {
                return (string) $model->getAttribute($field);
            }
        }

        return class_basename($model).' #'.$model->getKey();
    }

    private function resolveObjectLink(Model $model): ?string
    {
        if (!Route::has('pap-elements.show')) {
            return null;
        }

        return match (true) {
            $model instanceof \App\Models\PapElement => route('pap-elements.show', $model),
            $model instanceof \App\Models\Indicateur => route('indicateurs.show', $model),
            $model instanceof \App\Models\IndicateurValeur => route('indicateurs.show', $model->indicateur),
            $model instanceof \App\Models\BudgetLigne => route('budgets.show', $model),
            $model instanceof \App\Models\Document => route('documents.show', $model),
            default => null,
        };
    }

    private function resolveDeadline(string $state): ?\Illuminate\Support\Carbon
    {
        return match (WorkflowState::normalize($state)) {
            WorkflowState::SUBMITTED => now()->addDays(3),
            WorkflowState::IN_REVIEW => now()->addDays(3),
            WorkflowState::VALIDATED => now()->addDays(2),
            WorkflowState::LOCKED => now()->addDays(5),
            WorkflowState::RECTIFICATION_REQUESTED => now()->addDays(4),
            WorkflowState::RECTIFIED => now()->addDays(2),
            default => null,
        };
    }

    private function resolvePriority(string $state): string
    {
        return in_array(WorkflowState::normalize($state), [WorkflowState::LOCKED, WorkflowState::RECTIFICATION_REQUESTED], true)
            ? 'critique'
            : 'normal';
    }

    private function resolveState(Model $model): string
    {
        $attribute = in_array('statut_validation', $model->getFillable(), true) ? 'statut_validation' : 'statut';

        return (string) $model->getAttribute($attribute);
    }

    private function logNotification(
        $recipients,
        Model $model,
        string $state,
        string $action,
        array $payload,
        ?User $actor,
        bool $critical = false,
        ?\Illuminate\Support\Carbon $deadline = null
    ): void
    {
        foreach ($recipients as $user) {
            $base = [
                'objet_type' => $model::class,
                'objet_id' => $model->getKey(),
                'etat' => WorkflowState::normalize($state),
                'action' => $action,
                'destinataire_id' => $user->id,
                'destinataire_email' => $user->email,
                'contenu' => $payload['message'] ?? null,
                'lien' => $payload['lien'] ?? null,
                'date_limite' => $deadline,
                'priorite' => $critical ? 'critique' : ($payload['priorite'] ?? 'normal'),
                'declenche_par' => $actor?->id,
                'meta' => $payload,
            ];

            WorkflowNotification::create($base + ['canal' => 'in_app']);

            if (!empty($user->email)) {
                WorkflowNotification::create($base + ['canal' => 'email']);
            }
        }
    }
}
