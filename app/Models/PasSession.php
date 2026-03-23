<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'pas_id',
        'is_available',
        'available_since',
        'last_heartbeat',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'available_since' => 'datetime',
        'last_heartbeat' => 'datetime',
    ];

    // Relationships
    public function pas()
    {
        return $this->belongsTo(Pas::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
            ->where('last_heartbeat', '>=', now()->subMinutes(2));
    }
}
