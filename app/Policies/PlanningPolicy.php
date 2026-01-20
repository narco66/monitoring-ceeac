<?php

namespace App\Policies;

use App\Models\Planning;
use App\Models\User;

class PlanningPolicy extends BasePolicy
{
    protected string $prefix = 'planning';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, Planning $planning): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view", $planning->papElement?->responsable_structure_id);
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, Planning $planning): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.update", $planning->papElement?->responsable_structure_id);
    }

    public function delete(User $user, Planning $planning): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.delete", $planning->papElement?->responsable_structure_id);
    }
}
