<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mitigation extends Model
{
    protected $fillable = [
        'risque_id',
        'mesure',
        'mesure_hash',
        'responsable_structure_id',
        'date_echeance',
        'etat',
    ];

    protected $casts = [
        'date_echeance' => 'date',
    ];

    public function risque(): BelongsTo
    {
        return $this->belongsTo(Risque::class);
    }

    public function responsableStructure(): BelongsTo
    {
        return $this->belongsTo(Structure::class, 'responsable_structure_id');
    }
}
