<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('user.auth.login');
    }

    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // REDIRECT KE DASHBOARD / HOMEPAGE
        return redirect('/dashboard');
    }

    return back()->with('error', 'Email atau Password salah');
}



    // === REGISTER PAGE ===
    public function showRegister()
    {
        return view('user.auth.register');
    }

    // === PROCESS REGISTER ===
    public function register(Request $request)
    {
        // Validasi form
        $request->validate([
            'full_name' => 'required|max:100',
            'username'  => 'required|unique:users,username|max:50',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6|same:confirm_password'
        ]);

        // Simpan ke database
        User::create([
            'name'     => $request->full_name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
