<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndicateurValeur extends Model
{
    protected $fillable = [
        'indicateur_id',
        'type_valeur',
        'periode_type',
        'periode_ref',
        'valeur',
        'valeur_numerique',
        'commentaire',
        'statut_validation',
    ];

    public function indicateur(): BelongsTo
    {
        return $this->belongsTo(Indicateur::class);
    }
}
