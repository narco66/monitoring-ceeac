<?php

namespace App\Policies;

use App\Models\Risque;
use App\Models\User;

class RisquePolicy extends BasePolicy
{
    protected string $prefix = 'risques';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, Risque $risque): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view", $risque->papElement?->responsable_structure_id);
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, Risque $risque): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.update", $risque->papElement?->responsable_structure_id);
    }

    public function delete(User $user, Risque $risque): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.delete", $risque->papElement?->responsable_structure_id);
    }

    public function validate(User $user, Risque $risque): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.validate", $risque->papElement?->responsable_structure_id);
    }
}
