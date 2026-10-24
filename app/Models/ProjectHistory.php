<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['project_id', 'user_id', 'event', 'description', 'changes', 'ip_address'];

    protected $casts = [
        'changes' => 'array',
    ];

    public const EVENT_LABELS = [
        'created'    => 'Created',
        'updated'    => 'Updated',
        'archived'   => 'Archived',
        'unarchived' => 'Unarchived',
        'deleted'    => 'Deleted',
        'restored'   => 'Restored',
        'assessed'   => 'Assessed',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function eventLabel(): string
    {
        return self::EVENT_LABELS[$this->event] ?? ucfirst($this->event);
    }
}
