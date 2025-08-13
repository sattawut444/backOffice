<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{

    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth/login');
    }

    public function post_login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'login.password' => 'required|string', // Accessing nested field
        ]);

        $username = $request->input('username');
        $password = $request->input('login.password');

        // Remember me functionality
        $remember = $request->boolean('remember'); // Convert the checkbox value to a boolean

        if (!Auth::attempt(['username' => $username, 'password' => $password], $remember)) {
            return redirect()->back()->withErrors(['username' => 'Invalid username or password.']);
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
