<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminCheck
{
    /**
     * Memastikan user yang login memiliki role admin.
     */
    public function handle(Request $request, Closure $next)
    {
        if (strtolower(session('role')) !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak! Halaman ini khusus untuk Admin.');
        }

        return $next($request);
    }
}