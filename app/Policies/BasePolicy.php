<?php

namespace App\Policies;

use App\Models\User;
use App\Support\WorkflowState;

abstract class BasePolicy
{
    protected string $prefix;

    protected function hasPermission(User $user, string $permission, ?int $structureId = null): bool
    {
        if (!$user->can($permission)) {
            return false;
        }

        if ($structureId === null) {
            return true;
        }

        if ($this->isGlobalAccess($user)) {
            return true;
        }

        if (!$user->structure_id) {
            return false;
        }

        return (int) $user->structure_id === (int) $structureId;
    }

    protected function isGlobalAccess(User $user): bool
    {
        return $user->hasAnyRole([
            'Admin',
            'DSI',
            'SG',
            'DPPB',
            'Audit',
            'Presidence',
            'VicePresidence',
            'Commissaire',
        ]);
    }

    protected function isFrozenState(?string $state): bool
    {
        $normalized = WorkflowState::normalize($state);

        return in_array($normalized, [
            WorkflowState::VALIDATED,
            WorkflowState::LOCKED,
            WorkflowState::RECTIFIED,
        ], true);
    }
}
