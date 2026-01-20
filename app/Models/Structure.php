<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Structure extends Model
{
    protected $fillable = [
        'type',
        'nom',
        'code',
        'parent_id',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Structure::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Structure::class, 'parent_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function papElements(): HasMany
    {
        return $this->hasMany(PapElement::class, 'responsable_structure_id');
    }

    public function indicateurs(): HasMany
    {
        return $this->hasMany(Indicateur::class, 'responsable_structure_id');
    }

    public function mitigations(): HasMany
    {
        return $this->hasMany(Mitigation::class, 'responsable_structure_id');
    }
}
