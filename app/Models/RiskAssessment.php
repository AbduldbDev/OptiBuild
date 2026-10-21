<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskAssessment extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'start_date'             => 'date',
        'target_completion_date' => 'date',
        'assessment_date'        => 'date',
        'total_budget'           => 'decimal:2',
        'factor_ratings'         => 'array',
        'disruption_breakdown'   => 'array',
        'cost_breakdown'         => 'array',
        'recommendations'        => 'array',
        'ai_feedback'            => 'array',
        'ai_generated_at'        => 'datetime',
        'privacy_consent_at'     => 'datetime',
        'closed_at'              => 'datetime',
    ];

    public function contractor(): BelongsTo
    {
        return $this->belongsTo(Contractor::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isClosed(): bool
    {
        return $this->closed_at !== null;
    }
}
