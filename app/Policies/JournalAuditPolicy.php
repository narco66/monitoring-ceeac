<?php

namespace App\Policies;

use App\Models\JournalAudit;
use App\Models\User;

class JournalAuditPolicy extends BasePolicy
{
    protected string $prefix = 'audit';

    public function viewAny(User $user): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function view(User $user, JournalAudit $journalAudit): bool
    {
        return $this->hasPermission($user, "{$this->prefix}.view");
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, JournalAudit $journalAudit): bool
    {
        return false;
    }

    public function delete(User $user, JournalAudit $journalAudit): bool
    {
        return false;
    }
}
