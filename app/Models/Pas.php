<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Pas extends Authenticatable
{
    use HasFactory, HasApiTokens, SoftDeletes;

    protected $table = 'pas';

    protected $fillable = [
        'name',
        'email',
        'password',
        'fcm_token',
        'rating_score',
        'total_closures',
        'on_time_closures',
        'avg_response_seconds',
        'total_offered',
        'total_accepted',
        'is_active',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'rating_score' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function session()
    {
        return $this->hasOne(PasSession::class);
    }

    public function assignments()
    {
        return $this->hasMany(OpportunityAssignment::class);
    }

    public function rejections()
    {
        return $this->hasMany(PasRejection::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->active()
            ->whereHas('session', function ($q) {
                $q->where('is_available', true)
                    ->where('last_heartbeat', '>=', now()->subMinutes(2));
            });
    }
}
