<?php

namespace App\Observers;

use App\Services\WorkflowService;
use Illuminate\Database\Eloquent\Model;

class WorkflowVersionObserver
{
    public function created(Model $model): void
    {
        app(WorkflowService::class)->ensureVersion($model, auth()->id());
    }
}
