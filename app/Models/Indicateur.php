<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Indicateur extends Model
{
    protected $fillable = [
        'pap_element_id',
        'code',
        'libelle',
        'unite',
        'formule',
        'periodicite',
        'source_verification',
        'responsable_structure_id',
        'responsable_user_id',
        'statut',
    ];

    public function papElement(): BelongsTo
    {
        return $this->belongsTo(PapElement::class);
    }

    public function responsableStructure(): BelongsTo
    {
        return $this->belongsTo(Structure::class, 'responsable_structure_id');
    }

    public function responsableUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_user_id');
    }

    public function valeurs(): HasMany
    {
        return $this->hasMany(IndicateurValeur::class);
    }

    public function baseline(): ?IndicateurValeur
    {
        return $this->valeurs()->where('type_valeur', 'BASELINE_N_1')->first();
    }

    public function cible(): ?IndicateurValeur
    {
        return $this->valeurs()->where('type_valeur', 'CIBLE_N')->first();
    }

    public function derniereRealisation(): ?IndicateurValeur
    {
        return $this->valeurs()
            ->where('type_valeur', 'REALISATION')
            ->orderByDesc('periode_ref')
            ->first();
    }

    public function documentLiens(): HasMany
    {
        return $this->hasMany(DocumentLien::class);
    }
}
