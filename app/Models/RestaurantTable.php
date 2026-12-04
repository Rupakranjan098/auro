<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class RestaurantTable extends Model
{
    protected $fillable = [
        'table_number',
        'qr_token',
        'name',
        'capacity',
        'seating_area',
        'status',
        'is_active',
        'qr_code_id',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($table) {
            if (empty($table->qr_token)) {
                $table->qr_token = 'tbl_' . Str::lower(Str::random(16));
            }
        });

        static::created(function ($table) {
            $table->ensureQrCode();
        });
    }

    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QrCode::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'restaurant_table_id');
    }

    public function activeOrders(): HasMany
    {
        return $this->orders()->whereIn('order_status', ['pending', 'accepted', 'preparing', 'ready', 'served']);
    }

    /**
     * Secure Table-wise QR URL: /menu/TABLE-SECURE-TOKEN
     */
    public function getQrUrlAttribute(): string
    {
        return url('/menu/' . $this->qr_token);
    }

    /**
     * Fallback URL: /menu?table=01
     */
    public function getLegacyUrlAttribute(): string
    {
        return url('/menu?table=' . urlencode($this->table_number));
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ? "{$this->name} (Table {$this->table_number})" : "Table {$this->table_number}";
    }

    /**
     * Regenerate unique secure token and refresh QR code record
     */
    public function regenerateQrToken(): string
    {
        $this->qr_token = 'tbl_' . Str::lower(Str::random(16));
        $this->save();

        if ($this->qrCode) {
            $this->qrCode->update([
                'target_url' => $this->qr_url,
                'is_active' => true,
            ]);
        } else {
            $this->ensureQrCode();
        }

        return $this->qr_token;
    }

    /**
     * Ensure this table has an active associated QrCode record
     */
    public function ensureQrCode(): QrCode
    {
        if ($this->qrCode) {
            if ($this->qrCode->target_url !== $this->qr_url) {
                $this->qrCode->update([
                    'target_url' => $this->qr_url,
                    'is_active' => $this->is_active,
                ]);
            }
            return $this->qrCode;
        }

        // Find existing by table_number or create new
        $qr = QrCode::where('table_number', $this->table_number)->first();
        if (!$qr) {
            $code = 'TBL-' . strtoupper($this->table_number) . '-' . Str::upper(Str::random(4));
            $qr = QrCode::create([
                'code' => $code,
                'title' => "Table {$this->table_number} Menu QR",
                'type' => 'table',
                'table_number' => $this->table_number,
                'target_url' => $this->qr_url,
                'is_active' => $this->is_active,
            ]);
        } else {
            $qr->update([
                'target_url' => $this->qr_url,
                'is_active' => $this->is_active,
            ]);
        }

        $this->update(['qr_code_id' => $qr->id]);
        return $qr;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
