<?php

namespace App\Policies;

use App\Models\BudgetLigne;
use App\Models\User;

class BudgetLignePolicy extends BasePolicy
{
    protected string $prefix = 'budgets';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, BudgetLigne $budgetLigne): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view", $budgetLigne->papElement?->responsable_structure_id);
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, BudgetLigne $budgetLigne): bool
    {
        if ($this->isFrozenState($budgetLigne->statut)) {
            return false;
        }

        return $this->hasPermission($user, "{$this->prefix}.update", $budgetLigne->papElement?->responsable_structure_id);
    }

    public function delete(User $user, BudgetLigne $budgetLigne): bool
    {
        if ($this->isFrozenState($budgetLigne->statut)) {
            return false;
        }

        return $this->hasPermission($user, "{$this->prefix}.delete", $budgetLigne->papElement?->responsable_structure_id);
    }

    public function validate(User $user, BudgetLigne $budgetLigne): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.validate", $budgetLigne->papElement?->responsable_structure_id);
    }
}
