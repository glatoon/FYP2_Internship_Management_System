<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show the form (Tier 1)
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle the form submission (Backend Logic)
    public function register(Request $request)
    {
        // 1. Validate the input
        // We ensure the email is unique and passwords match
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:student,recruiter', // Only allow these two roles
        ]);

        // 2. Create the User in the Database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Always hash passwords!
            'role' => $request->role,
        ]);

        // 3. Log the user in immediately
        Auth::login($user);

        // 4. Redirect based on Role (Tier 2 Dashboards)
        if ($user->role === 'student') {
            return redirect()->route('student.dashboard');
        }

        return redirect()->route('recruiter.dashboard');
    }

    // Show Login Form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle Login Submission
    public function login(Request $request)
    {
        // 1. Validate Input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Attempt Logic
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Redirect based on Role
            $role = Auth::user()->role;
            if ($role === 'student') {
                return redirect()->route('student.dashboard');
            }
            return redirect()->route('recruiter.dashboard');
        }

        // 4. Failed Login
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Handle Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
