<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLoginForm()
    {
        return view('pages.auth.signin');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        $field = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($field)) {

            $request->session()->regenerate();

            $user = Auth::user();

            // redirect sesuai role
            if ($user->role === 'admin') {
                return redirect('/dashboard')->with('success', 'Login berhasil sebagai Admin');
            }

            if ($user->role === 'staff') {
                return redirect('/dashboard')->with('success', 'Login berhasil sebagai staff');
            }

            // fallback
            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah'
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logout berhasil');
    }
}
