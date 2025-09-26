<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showRegister()
    // menampilkan form registrasi
    {
        return view('auth.register');
    }
     // proses registrasi                   
    public function register(Request $request)
    {
        // validasi input data registrasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'role' => 'required|in:penyewa,pemilik',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }



    public function login(Request $request)
    {
        // validasi input login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password salah.'],
        ]);
    }


    // proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Anda berhasil logout');
    }

    public function dashboard()
    {   
        // redirect berdasarkan role nya masing masing
        // Cek guard yang aktif terlebih dahulu
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::guard('owner')->check()) {
            return redirect()->route('owner.dashboard');
        } elseif (Auth::guard('renter')->check()) {
            return redirect()->route('renter.dashboard');
        } else {
            // Fallback untuk legacy auth
            $user = Auth::user();
            if ($user) {
                switch ($user->role) {
                    case 'admin':
                        return redirect()->route('admin.dashboard');
                    case 'pemilik':
                        return redirect()->route('owner.dashboard');
                    case 'penyewa':
                        return redirect()->route('renter.dashboard');
                }
            }
            return redirect('/');
        }
    }
}
