<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'max:10', 'confirmed'],
        ]);

        // Create user (password auto-hashed in User model)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'user', // default role
        ]);

        // Auto-login
        Auth::login($user);

        // Redirect based on role
        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }

    /**
     * Check if email belongs to an admin (for favorite color field).
     */
    public function checkAdmin(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        return response()->json([
            'isAdmin' => $user ? $user->isAdmin() : false
        ]);
    }
}
