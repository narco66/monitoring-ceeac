<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowNotification extends Model
{
    protected $fillable = [
        'objet_type',
        'objet_id',
        'etat',
        'action',
        'canal',
        'destinataire_id',
        'destinataire_email',
        'contenu',
        'lien',
        'date_limite',
        'priorite',
        'declenche_par',
        'meta',
    ];

    protected $casts = [
        'date_limite' => 'datetime',
        'meta' => 'array',
    ];

    public function destinataire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'destinataire_id');
    }

    public function declencheur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'declenche_par');
    }
}
