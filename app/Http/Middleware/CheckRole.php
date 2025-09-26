<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $userRole = Auth::user()->role;
        
        if (!in_array($userRole, $roles)) {
            // Redirect ke dashboard sesuai role user dengan pesan error
            $redirectRoute = match($userRole) {
                'admin' => 'admin.dashboard',
                'pemilik' => 'owner.dashboard', 
                'penyewa' => 'renter.dashboard',
                default => 'login'
            };
            
            return redirect()->route($redirectRoute)->with('error', 'Anda tidak memiliki akses ke halaman tersebut. Silakan gunakan menu sesuai role Anda.');
        }

        return $next($request);
    }
}
