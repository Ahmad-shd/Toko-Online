<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'user_type' => 'required|in:admin,user'
        ]);

        $user = User::where('username', $request->username)
                   ->where('user_type', $request->user_type)
                   ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Session::put('user_id', $user->id);
            Session::put('user_type', $user->user_type);
            Session::put('username', $user->username);
            Session::put('user_name', $user->name);
            Session::put('authenticated', true);
            
            if ($user->user_type === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin!');
            } else {
                return redirect()->route('user.dashboard')->with('success', 'Selamat datang User!');
            }
        }

        return back()->withErrors([
            'login' => 'Username atau password salah!'
        ])->withInput();
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => 'user', // Default user type
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        Session::put('user_id', $user->id);
        Session::put('user_type', $user->user_type);
        Session::put('username', $user->username);
        Session::put('user_name', $user->name);
        Session::put('authenticated', true);

        return redirect()->route('user.dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang!');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout!');
    }
}
