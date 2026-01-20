<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JournalAudit extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'objet_type',
        'objet_id',
        'avant',
        'apres',
        'ip_address',
    ];

    protected $casts = [
        'avant' => 'array',
        'apres' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function logAction(string $action, string $objetType, int $objetId, ?array $before = null, ?array $after = null): void
    {
        self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'objet_type' => $objetType,
            'objet_id' => $objetId,
            'avant' => $before,
            'apres' => $after,
            'ip_address' => request()->ip(),
        ]);
    }
}
