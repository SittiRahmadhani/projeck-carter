<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthCheck
{
    /**
     * Memastikan user sudah login sebelum mengakses route tertentu.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('id_user')) {
            return redirect('/#modal-auth')->withErrors(['loginError' => 'Silakan login terlebih dahulu.']);
        }

        return $next($request);
    }
}