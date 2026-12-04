<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SanitizeInputMiddleware
{
    /**
     * Fields that should not be stripped of special characters (e.g. passwords, secrets).
     */
    protected array $except = [
        'password',
        'password_confirmation',
        'secret_key',
        'webhook_secret',
        'public_key',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $input = $request->all();

        array_walk_recursive($input, function (&$value, $key) {
            if (is_string($value) && !in_array($key, $this->except, true)) {
                // Strip HTML/PHP tags to prevent Stored & Reflected XSS
                $value = strip_tags(trim($value));
            }
        });

        $request->merge($input);

        return $next($request);
    }
}

