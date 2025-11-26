<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View {
        return view('auth.login');
    }

    public function loginProcess(Request $request) {
        $credientials = $request->only('email', 'password');

        if(Auth::attempt($credientials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        } else {
            return back()->withErrors('invalid credentials');
        }
    }

    public function showRegisterForm(): View {
        return view('auth.register');
    }

    public function registerProcess(Request $request) {
        $validated = $request->validate([
            'name' => "required|string",
            'email' => "required|email|unique:users",
            'password' => "required|string|min:8"
        ]);

        //dd($validated);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password'])
        ]);

        //dd($user);
        if($user)
            return redirect('login');
        else
            return redirect()->back()->withErrors(['name' => "Incorrect name", 'email' => "Incorrect email", 'password' => "Incorrect password"]);
    }


    public function logout(Request $request) {

        Auth::logout();
        $request->session()->invalidate();
        return redirect('/');
    }
}
