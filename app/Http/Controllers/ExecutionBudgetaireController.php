<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExecutionBudgetaireRequest;
use App\Models\BudgetLigne;
use App\Models\ExecutionBudgetaire;
use Illuminate\Http\RedirectResponse;
use App\Support\WorkflowState;

class ExecutionBudgetaireController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(StoreExecutionBudgetaireRequest $request, BudgetLigne $budgetLigne): RedirectResponse
    {
        $this->authorize('update', $budgetLigne);

        $data = $request->validated();
        $data['budget_ligne_id'] = $budgetLigne->id;

        if ($budgetLigne->statut !== WorkflowState::DRAFT
            && $budgetLigne->statut !== WorkflowState::SUBMITTED) {
            return redirect()
                ->route('budgets.show', $budgetLigne)
                ->with('error', 'Execution impossible: budget valide ou verrouille.');
        }

        ExecutionBudgetaire::create($data);

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with('status', 'Execution enregistree.');
    }

    public function destroy(BudgetLigne $budgetLigne, ExecutionBudgetaire $executionBudgetaire): RedirectResponse
    {
        $this->authorize('update', $budgetLigne);

        if ($executionBudgetaire->budget_ligne_id !== $budgetLigne->id) {
            abort(404);
        }

        if ($budgetLigne->statut !== WorkflowState::DRAFT
            && $budgetLigne->statut !== WorkflowState::SUBMITTED) {
            return redirect()
                ->route('budgets.show', $budgetLigne)
                ->with('error', 'Suppression impossible: budget valide ou verrouille.');
        }

        $executionBudgetaire->delete();

        return redirect()
            ->route('budgets.show', $budgetLigne)
            ->with('status', 'Execution supprimee.');
    }
}
