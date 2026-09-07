<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginView(Request $request)
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'sales') {
                return redirect()->to('/');
            }
            return redirect()->to('/home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, false)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user->role === 'sales') {
                return redirect()->to('/');
            }

            return redirect()->intended('/home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }
}
