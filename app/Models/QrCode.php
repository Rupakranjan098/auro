<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    protected $fillable = [
        'code',
        'title',
        'type',
        'table_number',
        'target_url',
        'scan_count',
        'review_count',
        'google_clicks',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'scan_count' => 'integer',
        'review_count' => 'integer',
        'google_clicks' => 'integer',
    ];

    public function scans()
    {
        return $this->hasMany(QrScan::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getReviewUrlAttribute(): string
    {
        return url('/review/' . $this->code);
    }
}

