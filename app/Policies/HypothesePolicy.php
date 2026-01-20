<?php

namespace App\Policies;

use App\Models\Hypothese;
use App\Models\User;

class HypothesePolicy extends BasePolicy
{
    protected string $prefix = 'hypotheses';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, Hypothese $hypothese): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view", $hypothese->responsable_structure_id);
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, Hypothese $hypothese): bool
    {
        if ($this->isFrozenState($hypothese->statut)) {
            return false;
        }

        return $this->hasPermission($user, "{$this->prefix}.update", $hypothese->responsable_structure_id);
    }

    public function delete(User $user, Hypothese $hypothese): bool
    {
        if ($this->isFrozenState($hypothese->statut)) {
            return false;
        }

        return $this->hasPermission($user, "{$this->prefix}.delete", $hypothese->responsable_structure_id);
    }

    public function validate(User $user, Hypothese $hypothese): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.validate", $hypothese->responsable_structure_id);
    }
}
