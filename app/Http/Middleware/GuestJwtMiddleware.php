<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class GuestJwtMiddleware
{
    /**
     * If a valid JWT token exists in the cookie, redirect to the appropriate dashboard.
     * This prevents authenticated users from accessing login/register pages.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('auth_token');

        if ($token) {
            try {
                JWTAuth::setToken($token);
                $user = JWTAuth::authenticate();

                if ($user) {
                    return redirect()->route('dashboard.home');
                }
            } catch (\Exception $e) {
                // Token is invalid/expired — let them through to login
            }
        }

        return $next($request);
    }
}
