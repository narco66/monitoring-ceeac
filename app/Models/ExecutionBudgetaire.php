<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExecutionBudgetaire extends Model
{
    protected $fillable = [
        'budget_ligne_id',
        'type',
        'periode_ref',
        'montant',
        'reference_piece',
    ];

    public function budgetLigne(): BelongsTo
    {
        return $this->belongsTo(BudgetLigne::class);
    }
}
