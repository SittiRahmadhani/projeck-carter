<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class GuestCheck
{
    public function handle(Request $request, Closure $next)
    {
        if (session()->has('id_user')) {
            if (strtolower(session('role', '')) === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect('/')->with('info', 'Anda sudah masuk ke sistem.');
        }

        return $next($request);
    }
}
