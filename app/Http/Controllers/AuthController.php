<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    // Show Login Form
    public function showLogin(){
        return view('auth.login');
    }

    // Handle Login
    public function login(Request $request){
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            if (auth()->user()->role === 'admin') {
                return redirect()->route('teams.index');  
            }
                return redirect('/teams');
            }
            return back()->with('error', 'Invalid credentials');
    }

    // Logout
    public function logout(){
        auth()->logout();
        return redirect()->route('login')->with('error', 'Logout successfully !');
    }
}