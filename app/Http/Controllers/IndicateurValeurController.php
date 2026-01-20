<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIndicateurValeurRequest;
use App\Models\Indicateur;
use App\Models\IndicateurValeur;
use App\Models\DocumentLien;
use App\Services\WorkflowService;
use App\Support\WorkflowState;
use Illuminate\Http\RedirectResponse;

class IndicateurValeurController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
        $this->middleware('auth');
    }
    public function store(StoreIndicateurValeurRequest $request, Indicateur $indicateur): RedirectResponse
    {
        $this->authorize('update', $indicateur);

        if ($this->workflowService->isFrozen($indicateur)) {
            return redirect()
                ->route('indicateurs.show', $indicateur)
                ->with('error', 'Operation impossible: indicateur valide ou verrouille.');
        }

        $data = $request->validated();
        $data['indicateur_id'] = $indicateur->id;
        $data['statut_validation'] = WorkflowState::DRAFT;

        $valeur = IndicateurValeur::create($data);
        $this->workflowService->ensureVersion($valeur, $request->user()?->id);

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with('status', 'Valeur enregistree.');
    }

    public function destroy(Indicateur $indicateur, IndicateurValeur $indicateurValeur): RedirectResponse
    {
        $this->authorize('update', $indicateur);

        if ($indicateurValeur->indicateur_id !== $indicateur->id) {
            abort(404);
        }

        if ($this->workflowService->isFrozen($indicateurValeur) || $this->workflowService->isFrozen($indicateur)) {
            return redirect()
                ->route('indicateurs.show', $indicateur)
                ->with('error', 'Suppression impossible: donnee validee ou verrouillee.');
        }

        $indicateurValeur->delete();

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with('status', 'Valeur supprimee.');
    }

    public function submitWorkflow(Indicateur $indicateur, IndicateurValeur $indicateurValeur): RedirectResponse
    {
        $this->authorize('update', $indicateur);

        if ($indicateurValeur->indicateur_id !== $indicateur->id) {
            abort(404);
        }

        $result = $this->workflowService->transition(
            $indicateurValeur,
            WorkflowState::SUBMITTED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function reviewWorkflow(Indicateur $indicateur, IndicateurValeur $indicateurValeur): RedirectResponse
    {
        $this->authorize('update', $indicateur);

        if ($indicateurValeur->indicateur_id !== $indicateur->id) {
            abort(404);
        }

        $result = $this->workflowService->transition(
            $indicateurValeur,
            WorkflowState::IN_REVIEW,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function validateWorkflow(Indicateur $indicateur, IndicateurValeur $indicateurValeur): RedirectResponse
    {
        $this->authorize('update', $indicateur);

        if ($indicateurValeur->indicateur_id !== $indicateur->id) {
            abort(404);
        }

        if ($indicateurValeur->type_valeur === 'REALISATION') {
            $hasDoc = DocumentLien::query()
                ->where('indicateur_id', $indicateur->id)
                ->where('periode_ref', $indicateurValeur->periode_ref)
                ->exists();
            if (!$hasDoc) {
                return redirect()
                    ->route('indicateurs.show', $indicateur)
                    ->with('error', 'Validation refusee: justificatif requis pour la realisation.');
            }
        }

        $result = $this->workflowService->transition(
            $indicateurValeur,
            WorkflowState::VALIDATED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function lockWorkflow(Indicateur $indicateur, IndicateurValeur $indicateurValeur): RedirectResponse
    {
        $this->authorize('update', $indicateur);

        if ($indicateurValeur->indicateur_id !== $indicateur->id) {
            abort(404);
        }

        $result = $this->workflowService->transition(
            $indicateurValeur,
            WorkflowState::LOCKED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function requestRectification(Indicateur $indicateur, IndicateurValeur $indicateurValeur): RedirectResponse
    {
        $this->authorize('update', $indicateur);

        if ($indicateurValeur->indicateur_id !== $indicateur->id) {
            abort(404);
        }

        $result = $this->workflowService->transition(
            $indicateurValeur,
            WorkflowState::RECTIFICATION_REQUESTED,
            request('commentaire'),
            request('justification')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with($flashKey, $result['message']);
    }

    public function validateRectification(Indicateur $indicateur, IndicateurValeur $indicateurValeur): RedirectResponse
    {
        $this->authorize('update', $indicateur);

        if ($indicateurValeur->indicateur_id !== $indicateur->id) {
            abort(404);
        }

        $result = $this->workflowService->transition(
            $indicateurValeur,
            WorkflowState::RECTIFIED,
            request('commentaire')
        );

        return redirect()
            ->route('indicateurs.show', $indicateur)
            ->with('status', $result['message']);
    }
}
