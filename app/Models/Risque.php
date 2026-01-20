<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Risque extends Model
{
    protected $fillable = [
        'pap_element_id',
        'libelle',
        'categorie',
        'probabilite',
        'impact',
        'criticite',
        'etat',
    ];

    public function papElement(): BelongsTo
    {
        return $this->belongsTo(PapElement::class);
    }

    public function mitigations(): HasMany
    {
        return $this->hasMany(Mitigation::class);
    }
}
