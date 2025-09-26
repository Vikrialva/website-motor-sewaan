<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class OwnerAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('OwnerAuth middleware hit', ['guard_check' => Auth::guard('owner')->check()]);
        
        if (!Auth::guard('owner')->check()) {
            Log::info('Owner guard not authenticated, redirecting to owner.login');
            return redirect()->route('owner.login');
        }

        $user = Auth::guard('owner')->user();
        Log::info('Owner user found', ['user_id' => $user->id, 'role' => $user->role]);
        
        if ($user->role !== 'pemilik') {
            Log::info('User role mismatch', ['expected' => 'pemilik', 'actual' => $user->role]);
            Auth::guard('owner')->logout();
            return redirect()->route('owner.login')->with('error', 'Akses ditolak. Hanya pemilik yang diizinkan.');
        }

        return $next($request);
    }
}
