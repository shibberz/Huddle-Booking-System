<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserType;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // --- REGISTRATION LOGIC ---

    public function showRegisterForm()
    {
        // Get all roles EXCEPT Admin (ID 1)
        $userTypes = UserType::where('user_type_id', '!=', 1)->get();
        return view('auth.register', compact('userTypes'));
    }

    public function register(Request $request)
    {
        // 1. VALIDATION
        $request->validate([
            'first_name'   => 'required|string|max:50',
            'last_name'    => 'required|string|max:50',
            'up_mail'      => 'required|email|unique:users,email', 
            'password'     => 'required|min:6|confirmed', 
            'user_type_id' => 'required|exists:user_types,user_type_id', 
            'id_number'    => 'nullable|string|max:20', 
        ]);

        // 2. COMBINE NAMES
        $fullName = $request->first_name . ' ' . $request->last_name;

        // 3. CREATE USER
        $user = User::create([
            'name'         => $fullName,
            'email'        => $request->up_mail, 
            'password'     => Hash::make($request->password),
            'user_type_id' => $request->user_type_id,
            'id_number'    => $request->id_number,
        ]);

        // 4. LOGIN & REDIRECT
        Auth::login($user);

        // Check if by any chance an admin was created, otherwise go to student dashboard
        if ($user->user_type_id == 1) {
            return redirect()->route('admin.dashboard')->with('success', 'Registration successful!');
        }

        return redirect()->route('dashboard')->with('success', 'Registration successful!');
    }

    // --- LOGIN LOGIC ---

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'up_mail'  => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login using 'email' column but 'up_mail' input
        if (Auth::attempt(['email' => $credentials['up_mail'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            // --- ADMIN REDIRECTION LOGIC ---
            if (Auth::user()->user_type_id == 1) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'up_mail' => 'The provided credentials do not match our records.',
        ])->onlyInput('up_mail');
    }

    // --- LOGOUT LOGIC ---

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}