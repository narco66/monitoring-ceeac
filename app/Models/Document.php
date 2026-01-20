<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $fillable = [
        'nom',
        'type_document',
        'chemin_stockage',
        'hash',
        'taille',
        'mime_type',
        'uploaded_by',
        'statut',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function liens(): HasMany
    {
        return $this->hasMany(DocumentLien::class);
    }
}
