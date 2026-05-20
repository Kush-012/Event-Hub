<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    /**
     * Read JWT from the HttpOnly "auth_token" cookie,
     * authenticate the user, and inject into the request lifecycle.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->cookie('auth_token');

        if (!$token) {
            // Clear stale user_info cookie on redirect
            return redirect()->route('login')
                ->withErrors(['auth' => 'Please log in to continue.'])
                ->withCookie(cookie()->forget('user_info'));
        }

        try {
            JWTAuth::setToken($token);
            $user = JWTAuth::authenticate();

            if (!$user) {
                return redirect()->route('login')
                    ->withErrors(['auth' => 'User not found.'])
                    ->withCookie(cookie()->forget('auth_token'))
                    ->withCookie(cookie()->forget('user_info'));
            }

            // Set the authenticated user on the request
            auth()->setUser($user);
            $request->merge(['auth_user' => $user]);

        } catch (TokenExpiredException $e) {
            // Attempt to refresh the token silently
            try {
                $newToken = JWTAuth::refresh($token);
                JWTAuth::setToken($newToken);
                $user = JWTAuth::authenticate();
                auth()->setUser($user);
                $request->merge(['auth_user' => $user]);

                // Continue with refreshed token and set new cookies
                $response = $next($request);
                return $this->setAuthCookies($response, $newToken, $user);

            } catch (JWTException $e) {
                return redirect()->route('login')
                    ->withErrors(['auth' => 'Session expired. Please log in again.'])
                    ->withCookie(cookie()->forget('auth_token'))
                    ->withCookie(cookie()->forget('user_info'));
            }

        } catch (TokenInvalidException $e) {
            return redirect()->route('login')
                ->withErrors(['auth' => 'Invalid session. Please log in again.'])
                ->withCookie(cookie()->forget('auth_token'))
                ->withCookie(cookie()->forget('user_info'));

        } catch (JWTException $e) {
            return redirect()->route('login')
                ->withErrors(['auth' => 'Authentication error. Please log in again.'])
                ->withCookie(cookie()->forget('auth_token'))
                ->withCookie(cookie()->forget('user_info'));
        }

        return $next($request);
    }

    /**
     * Attach refreshed auth cookies to the response.
     */
    private function setAuthCookies(Response $response, string $token, $user): Response
    {
        $ttl = config('jwt.ttl', 1440); // minutes

        $authCookie = cookie(
            'auth_token',
            $token,
            $ttl,
            '/',
            null,
            false, // Secure — set to true in production with HTTPS
            true,  // HttpOnly
            false,
            'Lax'
        );

        $userInfoCookie = cookie(
            'user_info',
            json_encode([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]),
            $ttl,
            '/',
            null,
            false,
            false, // NOT HttpOnly — accessible by JavaScript/Alpine.js
            false,
            'Lax'
        );

        $response->headers->setCookie($authCookie);
        $response->headers->setCookie($userInfoCookie);

        return $response;
    }
}
