<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Opportunity extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'risk_snapshot_id',
        'coverage_preference_id',
        'external_quote_id',
        'status',
        'expires_at',
        'assignment_count',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'assignment_count' => 'integer',
    ];

    // Relationships
    public function riskSnapshot()
    {
        return $this->belongsTo(RiskSnapshot::class);
    }

    public function coveragePreference()
    {
        return $this->belongsTo(CoveragePreference::class);
    }

    public function assignments()
    {
        return $this->hasMany(OpportunityAssignment::class);
    }

    public function rejections()
    {
        return $this->hasMany(PasRejection::class);
    }

    public function currentAssignment()
    {
        return $this->hasOne(OpportunityAssignment::class)
            ->where('status', 'active')
            ->latest();
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending')
            ->where('expires_at', '>', now());
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'assigned'])
            ->where('expires_at', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now())
            ->whereIn('status', ['pending', 'assigned']);
    }
}
