<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiskAssessment extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected $casts = [
        'start_date'             => 'date',
        'target_completion_date' => 'date',
        'assessment_date'        => 'date',
        'total_budget'           => 'decimal:2',
        'factor_ratings'         => 'array',
        'disruption_breakdown'   => 'array',
        'disruption_regression'  => 'array',
        'cost_breakdown'         => 'array',
        'cost_regression'        => 'array',
        'recommendations'        => 'array',
        'ai_feedback'            => 'array',
        'ai_generated_at'        => 'datetime',
        'privacy_consent_at'     => 'datetime',
        'closed_at'              => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function isClosed(): bool
    {
        return $this->closed_at !== null;
    }
}
