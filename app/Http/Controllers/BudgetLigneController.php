<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetLigneRequest;
use App\Http\Requests\UpdateBudgetLigneRequest;
use App\Models\BudgetLigne;
use App\Services\WorkflowService;
use App\Support\WorkflowState;
use App\Models\PapElement;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BudgetLigneController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
        $this->middleware('auth');
        $this->authorizeResource(BudgetLigne::class, 'budgetLigne');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $query = BudgetLigne::query()->with('papElement');
        $user = request()->user();

        if ($user && !$user->hasGlobalAccess()) {
            $query->whereHas('papElement', function ($q) use ($user) {
                $q->where('responsable_structure_id', $user->structure_id);
            });
        }

        if ($papElementId = request('pap_element_id')) {
            $query->where('pap_element_id', $papElementId);
        }
        $baseQuery = clone $query;
        if ($justificatif = request('justificatif')) {
            if ($justificatif === 'with') {
                $query->whereHas('papElement.documentLiens');
            }
            if ($justificatif === 'without') {
                $query->whereDoesntHave('papElement.documentLiens');
            }
        }

        $budgets = $query->orderByDesc('id')->paginate(20);
        $justificatifCounts = [
            'with' => (clone $baseQuery)->whereHas('papElement.documentLiens')->count(),
            'without' => (clone $baseQuery)->whereDoesntHave('papElement.documentLiens')->count(),
        ];
        $totalBudgets = $justificatifCounts['with'] + $justificatifCounts['without'];
        $justificatifRatios = [
            'with' => $totalBudgets > 0 ? round(($justificatifCounts['with'] / $totalBudgets) * 100, 2) : 0,
            'without' => $totalBudgets > 0 ? round(($justificatifCounts['without'] / $totalBudgets) * 100, 2) : 0,
        ];
        $elementsQuery = PapElement::query()->orderBy('code');
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();

        return view('budgets.index', compact('budgets', 'elements', 'justificatifCounts', 'totalBudgets', 'justificatifRatios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $elementsQuery = PapElement::query()->orderBy('code');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();

        return view('budgets.create', compact('elements'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBudgetLigneRequest $request): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            $element = PapElement::query()->find($request->input('pap_element_id'));
            if (!$element || (int) $element->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
        }

        if ($existing = BudgetLigne::query()->where('pap_element_id', $request->input('pap_element_id'))->first()) {
            return redirect()
                ->route('budgets.show', $existing)
                ->with('error', 'Budget deja existant pour cette activite.');
        }

        $data = $request->validated();
        $data['statut'] = WorkflowState::DRAFT;
        $budget = BudgetLigne::create($data);
        $this->workflowService->ensureVersion($budget, $user?->id);

        return redirect()
            ->route('budgets.show', $budget)
            ->with('status', 'Budget cree.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BudgetLigne $budgetLigne): View
    {
        $budgetLigne->load('papElement.documentLiens.document', 'executions');

        $totalExecutions = $budgetLigne->executions->sum('montant');

        if ($totalExecutions > (float) $budgetLigne->budget_total) {
            session()->flash('error', 'Alerte: les executions depassent le budget total.');
        }

        $totaux = [
            'prevision' => $budgetLigne->executions->where('type', 'PREVISION')->sum('montant'),
            'engagement' => $budgetLigne->executions->where('type', 'ENGAGEMENT')->sum('montant'),
            'decaissement' => $budgetLigne->executions->where('type', 'DECAISSEMENT')->sum('montant'),
        ];
        $taux = $budgetLigne->budget_total > 0
            ? round(($totaux['decaissement'] / $budgetLigne->budget_total) * 100, 2)
            : null;

        return view('budgets.show', compact('budgetLigne', 'totaux', 'taux'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BudgetLigne $budgetLigne): View
    {
        $elementsQuery = PapElement::query()->orderBy('code');
        $user = request()->user();
        if ($user && !$user->hasGlobalAccess()) {
            $elementsQuery->where('responsable_structure_id', $user->structure_id);
        }
        $elements = $elementsQuery->get();

        return view('budgets.edit', compact('budgetLigne', 'elements'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBudgetLigneRequest $request, BudgetLigne $budgetLigne): RedirectResponse
    {
        $user = $request->user();
        if ($user && !$user->hasGlobalAccess()) {
            if ((int) $budgetLigne->papElement?->responsable_structure_id !== (int) $user->structure_id) {
                abort(403);
            }
        }

        if ($this->workflowService->isFrozen($budgetLigne)) {
            return redirect()
                ->route('budgets.show', $budgetLigne)
                ->with('error', 'Modification impossible: budget valide ou verrouille.');
        }

        $budgetLigne->update($request->validated());

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with('status', 'Budget mis a jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BudgetLigne $budgetLigne): RedirectResponse
    {
        if ($this->workflowService->isFrozen($budgetLigne)) {
            return redirect()
                ->route('budgets.show', $budgetLigne)
                ->with('error', 'Suppression impossible: budget valide ou verrouille.');
        }

        $budgetLigne->delete();

        return redirect()
            ->route('budgets.index')
            ->with('status', 'Budget supprime.');
    }

    public function submitWorkflow(BudgetLigne $budgetLigne): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $budgetLigne,
            WorkflowState::SUBMITTED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with($flashKey, $result['message']);
    }

    public function reviewWorkflow(BudgetLigne $budgetLigne): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $budgetLigne,
            WorkflowState::IN_REVIEW,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with($flashKey, $result['message']);
    }

    public function validateWorkflow(BudgetLigne $budgetLigne): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $budgetLigne,
            WorkflowState::VALIDATED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with($flashKey, $result['message']);
    }

    public function lockWorkflow(BudgetLigne $budgetLigne): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $budgetLigne,
            WorkflowState::LOCKED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with($flashKey, $result['message']);
    }

    public function requestRectification(BudgetLigne $budgetLigne): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $budgetLigne,
            WorkflowState::RECTIFICATION_REQUESTED,
            request('commentaire'),
            request('justification')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with($flashKey, $result['message']);
    }

    public function validateRectification(BudgetLigne $budgetLigne): RedirectResponse
    {
        $result = $this->workflowService->transition(
            $budgetLigne,
            WorkflowState::RECTIFIED,
            request('commentaire')
        );

        $flashKey = $result['ok'] ? 'status' : 'error';

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with($flashKey, $result['message']);
    }
}
