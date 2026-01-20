<?php

namespace App\Policies;

use App\Models\Mitigation;
use App\Models\User;

class MitigationPolicy extends BasePolicy
{
    protected string $prefix = 'mitigations';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, Mitigation $mitigation): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view", $mitigation->risque?->papElement?->responsable_structure_id);
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, Mitigation $mitigation): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.update", $mitigation->risque?->papElement?->responsable_structure_id);
    }

    public function delete(User $user, Mitigation $mitigation): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.delete", $mitigation->risque?->papElement?->responsable_structure_id);
    }
}
