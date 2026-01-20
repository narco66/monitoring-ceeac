<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DependanceTache extends Model
{
    protected $fillable = [
        'source_tache_id',
        'cible_tache_id',
        'type',
    ];

    public function sourceTache(): BelongsTo
    {
        return $this->belongsTo(PapElement::class, 'source_tache_id');
    }

    public function cibleTache(): BelongsTo
    {
        return $this->belongsTo(PapElement::class, 'cible_tache_id');
    }
}
