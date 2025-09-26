<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RenterAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.renter.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $credentials['role'] = 'penyewa'; // Hanya user dengan role penyewa

        if (Auth::guard('renter')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('renter.dashboard');
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password salah, atau Anda bukan penyewa.'],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('renter')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('renter.login')->with('success', 'Logout berhasil');
    }
}
