<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsManagerOrAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login dan rolenya adalah manager atau superadmin
        if (Auth::check() && (Auth::user()->role === 'manager' || Auth::user()->role === 'superadmin')) {
            return $next($request);
        }

        // Jika yang masuk adalah level Staff, lempar balik dengan pesan error
        return redirect()->route('dashboard')->with('error', '🔒 Akses ditolak! Hanya Manager atau Admin yang dapat mengatur jadwal Roster.');
    }
}