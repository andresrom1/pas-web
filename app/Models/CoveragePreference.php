<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoveragePreference extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'preference',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    // Relationships
    public function opportunities()
    {
        return $this->hasMany(Opportunity::class);
    }
}
