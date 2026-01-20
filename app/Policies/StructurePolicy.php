<?php

namespace App\Policies;

use App\Models\Structure;
use App\Models\User;

class StructurePolicy extends BasePolicy
{
    protected string $prefix = 'structures';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, Structure $structure): bool
    {
        if (!$this->hasPermission($user, "{$this->prefix}.view")) {
            return false;
        }

        if ($this->isGlobalAccess($user)) {
            return true;
        }

        return (int) $user->structure_id === (int) $structure->id;
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, Structure $structure): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.update");
    }

    public function delete(User $user, Structure $structure): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.delete");
    }
}
