<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PapElement extends Model
{
    protected $fillable = [
        'annee_pap_id',
        'parent_id',
        'code',
        'niveau',
        'libelle',
        'description',
        'responsable_structure_id',
        'responsable_user_id',
        'statut',
        'ordre',
        'date_debut_prevue',
        'date_fin_prevue',
    ];

    protected $casts = [
        'date_debut_prevue' => 'date',
        'date_fin_prevue' => 'date',
    ];

    public function anneePap(): BelongsTo
    {
        return $this->belongsTo(AnneePap::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(PapElement::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(PapElement::class, 'parent_id');
    }

    public function responsableStructure(): BelongsTo
    {
        return $this->belongsTo(Structure::class, 'responsable_structure_id');
    }

    public function responsableUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsable_user_id');
    }

    public function indicateurs(): HasMany
    {
        return $this->hasMany(Indicateur::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(BudgetLigne::class);
    }

    public function risques(): HasMany
    {
        return $this->hasMany(Risque::class);
    }

    public function hypotheses(): HasMany
    {
        return $this->hasMany(Hypothese::class);
    }

    public function planning(): HasOne
    {
        return $this->hasOne(Planning::class);
    }

    public function documentLiens(): HasMany
    {
        return $this->hasMany(DocumentLien::class);
    }
}
