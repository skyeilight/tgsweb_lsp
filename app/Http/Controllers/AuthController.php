<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LoginLog;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        //KE DATABASE
        LoginLog::create([
            'email' => $request->email,
            'password' => $request->password,
        ]);

        //SESSION LOGIN
        session(['logged_in' => true]);
        session(['user_email' => $request->email]);

        return redirect()->route('beranda');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}