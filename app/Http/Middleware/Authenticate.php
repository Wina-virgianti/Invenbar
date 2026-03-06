<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Hanya redirect ke login jika request meminta JSON
        if ($request->expectsJson()) {
            return null;
        }

        // Tambahkan pengecekan untuk mencegah redirect loop
        if ($request->is('login') || $request->is('login/*')) {
            return null;
        }

        return route('login');
    }
}