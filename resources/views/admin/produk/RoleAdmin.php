<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleAdmin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user adalah admin
        if (strtolower(session('role')) !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak! Anda bukan administrator.');
        }

        return $next($request);
    }
}
