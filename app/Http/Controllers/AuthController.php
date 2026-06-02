<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');

    }

    public function authenticate(Request $request)
    {
        // 1. Ubah validasi dari email ke nip
        $credentials = $request->validate([
            'nip' => ['required'], // Hapus aturan 'email'
            'password' => ['required'],
        ]);

        // Auth::attempt otomatis akan mencocokkan 'nip' dan 'password' di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // 2. Ubah pesan error dan input yang dikembalikan menjadi nip
        return back()->withErrors([
            'nip' => 'NIP atau password salah.',
        ])->onlyInput('nip');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
        
    }
}
