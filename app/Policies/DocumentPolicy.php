<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy extends BasePolicy
{
    protected string $prefix = 'documents';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, Document $document): bool
    {
        if (!$this->hasPermission($user, "{$this->prefix}.view")) {
            return false;
        }

        if ($this->isGlobalAccess($user)) {
            return true;
        }

        $structureId = $user->structure_id;
        if (!$structureId) {
            return false;
        }

        $document->loadMissing('liens.papElement', 'liens.indicateur');

        return $document->liens->contains(function ($lien) use ($structureId) {
            $papStructure = $lien->papElement?->responsable_structure_id;
            $indicateurStructure = $lien->indicateur?->responsable_structure_id;
            return (int) $structureId === (int) $papStructure || (int) $structureId === (int) $indicateurStructure;
        });
    }

    public function create(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.create");
    }

    public function update(User $user, Document $document): bool
    {
        if ($this->isFrozenState($document->statut)) {
            return false;
        }

        return $this->view($user, $document) && $user->can("{$this->prefix}.update");
    }

    public function delete(User $user, Document $document): bool
    {
        if ($this->isFrozenState($document->statut)) {
            return false;
        }

        return $this->view($user, $document) && $user->can("{$this->prefix}.delete");
    }

    public function validate(User $user, Document $document): bool
    {
        return $this->view($user, $document) && $user->can("{$this->prefix}.validate");
    }
}
