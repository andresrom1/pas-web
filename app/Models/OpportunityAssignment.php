<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpportunityAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'opportunity_id',
        'pas_id',
        'status',
        'assigned_at',
        'resolved_at',
        'expires_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'resolved_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    // Relationships
    public function opportunity()
    {
        return $this->belongsTo(Opportunity::class);
    }

    public function pas()
    {
        return $this->belongsTo(Pas::class);
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class, 'assignment_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where('expires_at', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'active')
            ->where('expires_at', '<=', now());
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }
}
