<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class OwnerAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.owner.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $credentials['role'] = 'pemilik'; // Hanya user dengan role pemilik

        if (Auth::guard('owner')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('owner.dashboard');
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password salah, atau Anda bukan pemilik.'],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('owner')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('owner.login')->with('success', 'Logout berhasil');
    }
}
