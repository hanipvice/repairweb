<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|exists:users,email|email',
            'password' => 'required'
        ]);
        $paspor = $request->only('email','password');
        if(Auth::attempt($paspor)){
            return redirect()->route('dashboard');
        }
        else{
            return redirect()->route('login');
        }
        dd($request);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}


