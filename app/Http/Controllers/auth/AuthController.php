<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function loginShow() {
        return view('auth/login');
    }

    public function login(Request $request) {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($validatedData)) {
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function registerShow() {
        return view('auth/register');
    }

    public function register(Request $request) {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'confirm_password' => 'required'
        ]);

        if ($validatedData['confirm_password'] === $validatedData['password']) {
            $user = User::create([
                'name' => 'testUser',
                'email' => $validatedData['email'],
                'password' => $validatedData['password'],
            ]);

            Auth::login($user);
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors(['password' => 'Passwords do not match']);
    }
}
