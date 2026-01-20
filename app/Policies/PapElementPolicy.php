<?php

namespace App\Policies;

use App\Models\PapElement;
use App\Models\User;

class PapElementPolicy extends BasePolicy
{
    protected string $prefix = 'pap_elements';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, PapElement $papElement): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view", $papElement->responsable_structure_id);
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, PapElement $papElement): bool
    {
        if ($this->isFrozenState($papElement->statut)) {
            return false;
        }

        return $this->hasPermission($user, "{$this->prefix}.update", $papElement->responsable_structure_id);
    }

    public function delete(User $user, PapElement $papElement): bool
    {
        if ($this->isFrozenState($papElement->statut)) {
            return false;
        }

        return $this->hasPermission($user, "{$this->prefix}.delete", $papElement->responsable_structure_id);
    }

    public function validate(User $user, PapElement $papElement): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.validate", $papElement->responsable_structure_id);
    }
}
