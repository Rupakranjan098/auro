<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AdminAuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'user_name',
        'action',
        'module',
        'details',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'details' => 'array',
    ];

    public static function record(string $action, string $module, array $details = []): self
    {
        $user = Auth::user();

        // Sanitize any sensitive keys that might accidentally be passed
        $sanitizedDetails = collect($details)->map(function ($value, $key) {
            if (preg_match('/(secret|password|token|cvv|key_secret)/i', $key)) {
                return '[ENCRYPTED_OR_HIDDEN]';
            }
            return $value;
        })->toArray();

        return static::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'action' => $action,
            'module' => $module,
            'details' => $sanitizedDetails,
            'ip_address' => Request::ip(),
            'user_agent' => substr((string) Request::userAgent(), 0, 500),
        ]);
    }
}

