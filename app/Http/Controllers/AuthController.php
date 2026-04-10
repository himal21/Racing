<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RacingCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ─── Login ────────────────────────────────────────────────────────────────

    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('user.dashboard');
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    }

    // ─── Register ─────────────────────────────────────────────────────────────

    public function showRegister()
    {
        $categories = RacingCategory::where('status', 1)->get();
        return view('auth.register', compact('categories'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                          => 'required|string|max:100',
            'email'                         => 'required|email|unique:users',
            'password'                      => 'required|min:6|confirmed',
            'mobile'                        => 'nullable|string|max:15',
            'gender'                        => 'nullable|in:Male,Female,Other',
            'date_of_birth'                 => 'nullable|date',
            'address'                       => 'nullable|string',
            'preferred_racing_category_id'  => 'nullable|exists:racing_categories,id',
        ]);

        $user = User::create([
            ...$validated,
            'password' => Hash::make($validated['password']),
            'role'     => 'racer',
        ]);

        Auth::login($user);

        return redirect()->route('user.dashboard')->with('success', 'Welcome to MultiRacing System!');
    }

    // ─── Logout ───────────────────────────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
