<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dari form
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // 2. Cek kecocokan data dengan database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Arahkan rute berdasarkan peran (role)
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin');
            } elseif (Auth::user()->role === 'guru') {
                return redirect()->intended('/guru');
            }

            // Jika peran tidak dikenali, batalkan login
            Auth::logout();
            return back()->with('error', 'Akses ditolak. Peran akun tidak valid.');
        }

        // 4. Jika password/username salah, kembalikan dengan pesan error
        return back()->with('error', 'Username atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}