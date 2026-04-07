<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }


    public function register(Request $request)
    {
        $request->validate([
        'name' => 'required|max:100',
        'email' => 'required|email|unique:users',
        'password' => 'required|confirmed|min:6'
        ]);
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();
        return redirect()->route('login.form')->with(['success' => 'User registered successfully!']);;
    }

    public function showLogin() {
        return view('login');
    }

    public function login(Request $request) 
    {
        if(Auth::attempt($request->only('email','password'))) {
            return redirect()->route('dashboard');
        }

        return back()->with('error','Invalid login details');
    }

    public function dashboard()
    {
        if(!Auth::check()) {
            return redirect()->route('login.form');
        }
        return view('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login.form');
    }
}
