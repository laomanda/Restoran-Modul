<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login_view(Request $request) {
        if($request->user()) {
            return redirect('dashboard');
        }

        return view('login');
    }
    public function login(Request $request) {
        $credentials = $request->only(['email','password']);

        if(Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('dashboard');
        }

        return redirect()->back();
    }
    
    public function logout(Request $request) {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login');
    }
}
