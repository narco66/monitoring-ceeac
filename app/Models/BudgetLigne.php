<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetLigne extends Model
{
    protected $fillable = [
        'pap_element_id',
        'budget_ceeac',
        'budget_partenaires',
        'budget_total',
        'devise',
        'annee',
        'statut',
    ];

    public function papElement(): BelongsTo
    {
        return $this->belongsTo(PapElement::class);
    }

    public function executions(): HasMany
    {
        return $this->hasMany(ExecutionBudgetaire::class);
    }
}
