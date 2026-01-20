<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowHistorique extends Model
{
    protected $fillable = [
        'objet_type',
        'objet_id',
        'etat_avant',
        'etat_apres',
        'action',
        'role',
        'commentaire',
        'justification',
        'meta',
        'user_id',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
