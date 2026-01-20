<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hypothese extends Model
{
    protected $fillable = [
        'pap_element_id',
        'libelle',
        'description',
        'categorie',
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
}
