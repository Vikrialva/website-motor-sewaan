<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RenterAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('renter')->check()) {
            return redirect()->route('renter.login');
        }

        $user = Auth::guard('renter')->user();
        if ($user->role !== 'penyewa') {
            Auth::guard('renter')->logout();
            return redirect()->route('renter.login')->with('error', 'Akses ditolak. Hanya penyewa yang diizinkan.');
        }

        return $next($request);
    }
}
