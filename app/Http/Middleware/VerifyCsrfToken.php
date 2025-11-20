<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

/**
 * Verify CSRF Token Middleware
 * 
 * Protects against Cross-Site Request Forgery attacks.
 * All POST, PUT, DELETE requests must include a valid CSRF token.
 */
class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Add any API endpoints that should be excluded from CSRF protection
        // For this CRM, we keep CSRF enabled for all routes
    ];
}

