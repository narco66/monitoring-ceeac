<?php

namespace App\Observers;

use App\Models\JournalAudit;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->log('CREATE', $model, null, $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $before = [];
        foreach ($model->getOriginal() as $key => $value) {
            if ($model->isDirty($key)) {
                $before[$key] = $value;
            }
        }

        $this->log('UPDATE', $model, $before, $model->getChanges());
    }

    public function deleted(Model $model): void
    {
        $this->log('DELETE', $model, $model->getOriginal(), null);
    }

    private function log(string $action, Model $model, ?array $before, ?array $after): void
    {
        if ($model instanceof JournalAudit) {
            return;
        }

        JournalAudit::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'objet_type' => $model::class,
            'objet_id' => $model->getKey(),
            'avant' => $before,
            'apres' => $after,
            'ip_address' => request()->ip(),
        ]);
    }
}
