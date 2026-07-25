<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(Request $request) {
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if(Auth::attempt($validated)) {
            $user = Auth::user();
            return redirect('/dasboard', compact('user'))->with('berhasil', 'Welocome back '. $request->username.'!');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function register(Request $request) {
        $role = Auth::user()->role; 
        if($role != 'admin') {
            return back()->with('error', 'Anda bukan admin');
        }
        $request->validate([
            'username' => 'required|unique:users,username',
            'password' => 'required|confirmed',
            'role' => 'required'
        ]);

        User::create([
            $request->all()
        ]);

        return back()->with('berhasil', 'Berhasil mendaftarkan akun');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('berhasil', 'Berhasil logout!');
    }
}
