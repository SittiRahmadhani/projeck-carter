<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthCheck
{
    public function handle(Request $request, Closure $next)
    {
        // Jika session id_user tidak ada, arahkan ke login modal
        if (!$request->session()->has('id_user')) {
            return redirect('/#modal-auth')->withErrors([
                'loginError' => 'Silakan login terlebih dahulu untuk mengakses fitur ini.'
            ]);
        }

        return $next($request);
    }
}
