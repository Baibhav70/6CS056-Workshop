<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle the login form submission.
     */
    public function login(Request $request)
    {
        // 1. Validate the submitted credentials
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Attempt authentication (Laravel checks the hashed password)
        if (Auth::attempt($credentials)) {
            // 3. Regenerate the session ID (stops session fixation attacks)
            $request->session()->regenerate();

            // 4. Redirect to the page they wanted, or the course list
            return redirect()->intended(route('courses.index'));
        }

        // 5. Same message for wrong email OR wrong password,
        //    so we never reveal whether the user exists
        return back()
            ->withErrors(['email' => 'The provided credentials do not match our records.'])
            ->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle the registration form submission.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Only name, email and password are saved. "role" is never read
        // from the form, so the database default "user" is always used.
        // The password is hashed automatically by the 'hashed' cast in User.
        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('courses.index')
            ->with('success', "Welcome, {$user->name}! Your account has been created.");
    }

    /**
     * Log the user out (POST only).
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();      // destroy the old session
        $request->session()->regenerateToken(); // new CSRF token

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out.');
    }
}
