<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Ensure the authenticated user has the required role.
     *
     * Usage in routes: ->middleware('role:organiser') or ->middleware('role:attendee')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['auth' => 'Please log in to continue.']);
        }

        if (!in_array($user->role, $roles)) {
            // Redirect to appropriate dashboard based on actual role
            if ($user->role === 'organiser') {
                return redirect()->route('organiser.dashboard')
                    ->with('error', 'You do not have permission to access that page.');
            }

            return redirect()->route('attendee.events')
                ->with('error', 'You do not have permission to access that page.');
        }

        return $next($request);
    }
}
