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
        // Pastikan ini mengarah ke route login yang sudah Anda definisikan di Breeze
        return $request->expectsJson() ? null : route('login'); 
    }
}