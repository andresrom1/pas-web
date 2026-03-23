<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasRejection extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'opportunity_id',
        'pas_id',
        'rejected_at',
    ];

    protected $casts = [
        'rejected_at' => 'datetime',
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
}
