<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{

    public function login()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (auth()->attempt($credentials)) {
            return redirect()->intended('/');
        }
        

        return redirect('/login')->withErrors(['error' => 'Invalid credentials'])->withInput();
    }

    public function logout()
    {
        auth()->logout();
        return redirect('/login');
    }

    public function register()
    {
        return view('register');
    }
    
}
