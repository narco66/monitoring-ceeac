<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentLien extends Model
{
    public const TYPE_PAP_ELEMENT = 'pap_element';
    public const TYPE_INDICATEUR = 'indicateur';

    protected $fillable = [
        'document_id',
        'pap_element_id',
        'indicateur_id',
        'periode_ref',
        'description',
        'lien_type',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function papElement(): BelongsTo
    {
        return $this->belongsTo(PapElement::class);
    }

    public function indicateur(): BelongsTo
    {
        return $this->belongsTo(Indicateur::class);
    }
}
