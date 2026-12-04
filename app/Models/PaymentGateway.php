<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PaymentGateway extends Model
{
    protected $fillable = [
        'name',
        'provider',
        'key_id',
        'encrypted_secret_key',
        'encrypted_webhook_secret',
        'mode',
        'is_active',
        'is_default',
        'extra_config',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'extra_config' => 'array',
    ];

    protected $hidden = [
        'encrypted_secret_key',
        'encrypted_webhook_secret',
    ];

    public function setSecretKeyAttribute($value): void
    {
        $this->attributes['encrypted_secret_key'] = $value ? Crypt::encryptString(trim($value)) : null;
    }

    public function getSecretKey(): ?string
    {
        if (empty($this->attributes['encrypted_secret_key'])) {
            return null;
        }

        try {
            return Crypt::decryptString($this->attributes['encrypted_secret_key']);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function setWebhookSecretAttribute($value): void
    {
        $this->attributes['encrypted_webhook_secret'] = $value ? Crypt::encryptString(trim($value)) : null;
    }

    public function getWebhookSecret(): ?string
    {
        if (empty($this->attributes['encrypted_webhook_secret'])) {
            return null;
        }

        try {
            return Crypt::decryptString($this->attributes['encrypted_webhook_secret']);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function isConfigured(): bool
    {
        return !empty($this->key_id) && !empty($this->attributes['encrypted_secret_key']);
    }

    public function getMaskedSecretKeyAttribute(): string
    {
        $secret = $this->getSecretKey();
        if (!$secret) {
            return '';
        }
        $len = strlen($secret);
        if ($len <= 8) {
            return str_repeat('•', $len);
        }
        return substr($secret, 0, 4) . str_repeat('•', $len - 8) . substr($secret, -4);
    }
}

