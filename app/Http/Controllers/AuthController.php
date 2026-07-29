<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (in_array($user->role, ['admin', 'kasir'])) {
                return $this->redirectByRole($user);
            }
            Auth::logout(); // role invalid, paksa logout
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    protected function redirectByRole($user)
        {
            return match ($user->role) {
                UserRole::Admin => redirect('/admin'),
                UserRole::Kasir => redirect()->route('kasir.index'),
                default => redirect('/'),
            };
        }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}