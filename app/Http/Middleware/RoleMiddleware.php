<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage in routes: middleware('role:admin') or middleware('role:admin,employee')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Load role relationship if not already loaded
        $user->loadMissing('role');

        if (! $user->role) {
            abort(403, 'Access denied. No role assigned.');
        }

        $userRole = strtolower($user->role->name);
        $allowed  = array_map('strtolower', $roles);

        if (! in_array($userRole, $allowed)) {
            abort(403, 'Access denied. You do not have permission to access this page.');
        }

        return $next($request);
    }
}
