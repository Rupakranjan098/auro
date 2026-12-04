<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'booking_reference',
        'customer_name',
        'customer_email',
        'customer_phone',
        'guest_count',
        'reservation_date',
        'reservation_time',
        'table_preference',
        'special_requests',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'guest_count' => 'integer',
        ];
    }

    public static function generateReference(): string
    {
        return 'AURA-RES-' . strtoupper(substr(uniqid(), -6));
    }
}

