<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'company',
        'coverage_type',
        'monthly_price',
        'annual_price',
        'details',
        'pdf_path',
        'normalized_grade',
        'titulo',
        'marketing_title',
        'sum_insured_text',
        'features_tags',
        'external_code',
        'external_quote_id',
        'confidence_score',
        'parsed_at',
    ];

    protected $casts = [
        'monthly_price' => 'decimal:2',
        'annual_price' => 'decimal:2',
        'details' => 'array',
        'features_tags' => 'array',
        'parsed_at' => 'datetime',
    ];

    // Relationships
    public function assignment()
    {
        return $this->belongsTo(OpportunityAssignment::class, 'assignment_id');
    }
}
