<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:organiser,attendee',
        ], [
            'name.required'      => 'Please enter your full name.',
            'email.required'     => 'Please enter your email address.',
            'email.unique'       => 'This email is already registered.',
            'password.required'  => 'Please create a password.',
            'password.min'       => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Passwords do not match.',
            'role.required'      => 'Please select your account type.',
            'role.in'            => 'Invalid account type selected.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, // Hashed via model cast
            'role'     => $request->role,
        ]);

        // Generate JWT token
        $token = JWTAuth::fromUser($user);

        // Redirect to appropriate dashboard with dual cookies
        return redirect()->route('dashboard.home')
            ->withCookie($this->makeAuthCookie($token))
            ->withCookie($this->makeUserInfoCookie($user));
    }

    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('email'));
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return redirect()->back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->withInput($request->only('email'));
        }

        // Generate JWT token
        $token = JWTAuth::fromUser($user);

        // Redirect to appropriate dashboard
        return redirect()->route('dashboard.home')
            ->withCookie($this->makeAuthCookie($token))
            ->withCookie($this->makeUserInfoCookie($user));
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        $token = $request->cookie('auth_token');

        if ($token) {
            try {
                JWTAuth::setToken($token)->invalidate();
            } catch (\Exception $e) {
                // Token may already be invalid — continue logout
            }
        }

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.')
            ->withCookie(cookie()->forget('auth_token'))
            ->withCookie(cookie()->forget('user_info'));
    }

    // ─── Cookie Helpers ─────────────────────────────────────────────────

    /**
     * Create the HttpOnly auth_token cookie.
     */
    private function makeAuthCookie(string $token): \Symfony\Component\HttpFoundation\Cookie
    {
        $ttl = config('jwt.ttl', 1440);

        return cookie(
            'auth_token',
            $token,
            $ttl,        // minutes
            '/',         // path
            null,        // domain
            false,       // secure (set true in production)
            true,        // httpOnly
            false,       // raw
            'Lax'        // sameSite
        );
    }

    /**
     * Create the JavaScript-accessible user_info cookie.
     */
    private function makeUserInfoCookie(User $user): \Symfony\Component\HttpFoundation\Cookie
    {
        $ttl = config('jwt.ttl', 1440);

        return cookie(
            'user_info',
            json_encode([
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ]),
            $ttl,
            '/',
            null,
            false,
            false,  // NOT HttpOnly — accessible by JS/Alpine
            false,
            'Lax'
        );
    }
}
