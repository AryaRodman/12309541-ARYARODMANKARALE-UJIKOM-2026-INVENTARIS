<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GuestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // kalau SUDAH login
        if (Auth::check()) {

            // redirect sesuai role
            if (Auth::user()->role == 'admin') {
                return redirect('/dashboard');
            }

            if (Auth::user()->role == 'staff') {
                return redirect('/dashboard');
            }

            // fallback
            return redirect('/dashboard');
        }

        // kalau belum login → lanjut
        return $next($request);
    }
}
