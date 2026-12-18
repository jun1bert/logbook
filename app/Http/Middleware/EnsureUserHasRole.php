<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            abort(403, 'Your account is not authorized.');
        }

        if (!in_array($user->role, $roles, true)) {
            abort(403, 'You do not have permission to access this page.');
        }

        if (
            !$user->isSuperAdmin()
            && (
                !$user->location_id
                || !$user->location?->is_active
            )
        ) {
            abort(403, 'No active location is assigned to your account.');
        }

        return $next($request);
    }
}