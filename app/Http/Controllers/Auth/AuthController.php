<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            $redirectUrl = match ($user->user_type) {
                    'ADMIN', 'ADMINISTRATOR' => route('admin.dashboard'),
                    'SALES' => route('sales.dashboard'),
                    'DESIGNER' => route('designer.dashboard'),
                    'ACCOUNTS' => route('accounts.dashboard'),
                    'OPERATIONS' => route('operations.dashboard'),
                    default => route('dashboard'),
                };

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Login successful.',
                    'redirect' => $redirectUrl
                ]);
            }
            return redirect()->intended($redirectUrl);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'errors' => [
                    'email' => ['The provided credentials do not match our records.']
                ]
            ], 422);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.login', ['active_tab' => 'registration-form']);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:20'],
            'current_city' => ['nullable', 'string', 'max:255'],
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'user_uid' => 'CRM-' . mt_rand(100000, 999999),
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'current_city' => $validated['current_city'] ?? null,
            'user_type' => 'BUSINESS_OWNER', // Default enum user type
        ]);

        Auth::login($user);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Registration successful.',
                'redirect' => route('dashboard')
            ]);
        }

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    /**
     * Simulation method to transition between role-specific admin dashboards
     */
    public function autoLogin(Request $request, $role, $name)
    {
        // Define redirect based on role
        $url = match ($role) {
                'sales' => route('sales.dashboard'),
                'designer' => route('designer.dashboard'),
                'accounts' => route('accounts.dashboard'),
                'operations' => route('operations.dashboard'),
                default => route('admin.dashboard'),
            };

        return redirect($url . "/" . urlencode($name));
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Password reset logic here

        return back()->with('status', 'Password reset link sent!');
    }
}
