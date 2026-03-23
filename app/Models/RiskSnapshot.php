<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiskSnapshot extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'marca',
        'modelo',
        'version',
        'year',
        'combustible',
        'uso',
        'codigo_postal',
        'dni',
        'edad_conductor',
    ];

    protected $casts = [
        'year' => 'integer',
        'edad_conductor' => 'date',
    ];

    // Relationships
    public function opportunities()
    {
        return $this->hasMany(Opportunity::class);
    }
}
