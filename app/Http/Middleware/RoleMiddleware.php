<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Define role hierarchy: admin > teacher > student
        $roleHierarchy = [
            'admin' => 3,
            'teacher' => 2,
            'student' => 1,
        ];

        $userLevel = $roleHierarchy[$user->role] ?? 0;
        $requiredLevel = $roleHierarchy[$role] ?? 0;

        // Allow access if user's role level is greater than or equal to required level
        if ($userLevel >= $requiredLevel) {
            return $next($request);
        }

        abort(403, 'Unauthorized access. You do not have permission to view this page.');
    }
}
