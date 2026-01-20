<?php

namespace App\Policies;

use App\Models\Indicateur;
use App\Models\User;

class IndicateurPolicy extends BasePolicy
{
    protected string $prefix = 'indicateurs';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, Indicateur $indicateur): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view", $indicateur->responsable_structure_id);
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, Indicateur $indicateur): bool
    {
        if ($this->isFrozenState($indicateur->statut)) {
            return false;
        }

        return $this->hasPermission($user, "{$this->prefix}.update", $indicateur->responsable_structure_id);
    }

    public function delete(User $user, Indicateur $indicateur): bool
    {
        if ($this->isFrozenState($indicateur->statut)) {
            return false;
        }

        return $this->hasPermission($user, "{$this->prefix}.delete", $indicateur->responsable_structure_id);
    }

    public function validate(User $user, Indicateur $indicateur): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.validate", $indicateur->responsable_structure_id);
    }
}
