<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'order_id',
        'transaction_id',
        'gateway',
        'payment_method',
        'amount',
        'currency',
        'status',
        'gateway_response',
        'paid_at',
        'refund_amount',
        'refund_reason',
        'refunded_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'gateway_response' => 'array',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public static function generateTransactionId(string $prefix = 'TXN'): string
    {
        return $prefix . '_' . strtoupper(bin2hex(random_bytes(8)));
    }
}

