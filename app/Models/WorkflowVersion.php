<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowVersion extends Model
{
    protected $fillable = [
        'objet_type',
        'objet_id',
        'version',
        'parent_version_id',
        'user_id',
    ];

    public function parentVersion(): BelongsTo
    {
        return $this->belongsTo(WorkflowVersion::class, 'parent_version_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
