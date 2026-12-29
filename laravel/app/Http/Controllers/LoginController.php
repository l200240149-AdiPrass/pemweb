<?php

/**
 * Controller autentikasi administrator. Menampilkan formulir login, memeriksa kredensial, memperbarui session, dan melakukan logout.
 */


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController
{
    public function show(Request $request)
    {
        return $request->user()?->is_admin ? redirect()->route('admin.dashboard') : view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email|max:254', 'password' => 'required|string|max:64']);
        if (!Auth::attempt($credentials + ['is_admin' => true])) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
