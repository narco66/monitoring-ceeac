<?php

namespace App\Policies;

use App\Models\AnneePap;
use App\Models\User;

class AnneePapPolicy extends BasePolicy
{
    protected string $prefix = 'annee_pap';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, AnneePap $anneePap): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, AnneePap $anneePap): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.update");
    }

    public function delete(User $user, AnneePap $anneePap): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.delete");
    }

    public function validate(User $user, AnneePap $anneePap): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.validate");
    }
}
