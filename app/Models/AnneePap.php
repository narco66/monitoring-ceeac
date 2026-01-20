<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnneePap extends Model
{
    protected $fillable = [
        'annee',
        'date_debut',
        'date_fin',
        'statut',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function papElements(): HasMany
    {
        return $this->hasMany(PapElement::class);
    }
}
