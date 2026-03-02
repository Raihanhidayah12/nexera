<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Jika admin, arahkan ke halaman admin
            if ($user && $user->email === 'admin@gmail.com') {
                return redirect()->route('admin.dashboard');
            }

            // User biasa, arahkan ke halaman utama
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    
public function logout()
{
    Auth::logout(); // hapus session login
    return redirect('/'); // arahkan ke login
}
}

