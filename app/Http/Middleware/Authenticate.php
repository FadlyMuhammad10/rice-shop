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
        // Jangan redirect untuk request JSON (Livewire / API)
        if ($request->expectsJson()) {
            return null;
        }

        // Jika mengakses CMS
        if ($request->is('cms/*')) {
            return route('cms.login');
        }

        // Default (frontend / landing)
        return '/';
    }
}
