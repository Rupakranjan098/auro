<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrScan extends Model
{
    protected $fillable = [
        'qr_code_id',
        'ip_address',
        'user_agent',
        'scanned_at',
        'converted_to_review',
        'clicked_google_review',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
        'converted_to_review' => 'boolean',
        'clicked_google_review' => 'boolean',
    ];

    public function qrCode()
    {
        return $this->belongsTo(QrCode::class);
    }
}

