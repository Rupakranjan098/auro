<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'qr_code_id',
        'customer_name',
        'customer_phone',
        'rating',
        'topics',
        'suggested_review',
        'final_review',
        'language',
        'clicked_google_review',
        'is_approved',
        'is_featured',
    ];

    protected $casts = [
        'rating' => 'integer',
        'topics' => 'array',
        'clicked_google_review' => 'boolean',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }
}

