<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Planning extends Model
{
    protected $fillable = [
        'pap_element_id',
        'date_debut',
        'date_fin',
        'periode_type',
        'periode_ref',
        'duree',
        'jalon',
        'progression',
        'statut_execution',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'jalon' => 'boolean',
    ];

    public function papElement(): BelongsTo
    {
        return $this->belongsTo(PapElement::class);
    }
}
