<?php
// app/Models/Project.php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'active'    => 'Active',
        'on_hold'   => 'On hold',
        'completed' => 'Completed',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'project_type',
        'location',
        'contractor',
        'project_manager',
        'start_date',
        'target_completion_date',
        'total_budget',
        'status',
        'description',
        'archived_at',
        'archived_by',
        'archive_reason',
        'deleted_by',
    ];

    protected $casts = [
        'start_date'             => 'date',
        'target_completion_date' => 'date',
        'total_budget'           => 'decimal:2',
        'archived_at'            => 'datetime',
    ];

    public function assessments(): HasMany
    {
        return $this->hasMany(RiskAssessment::class)->latest('assessment_date')->latest('id');
    }

    public function latestAssessment(): HasOne
    {
        return $this->hasOne(RiskAssessment::class)->latestOfMany();
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ProjectHistory::class)->latest('id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function archivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'archived_by');
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->whereNull('archived_at');
    }

    public function scopeArchived(Builder $q): Builder
    {
        return $q->whereNotNull('archived_at');
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }
}
