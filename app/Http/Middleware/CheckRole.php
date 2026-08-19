<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = $request->user();

        // 1. Super Admin Bypass
        if ($user->is_admin || $user->hasRole('Super Admin')) {
             return $next($request);
        }

        // 2. Check against required roles (Pipe separated: "admin|editor")
        $allowedRoles = explode('|', $roles);
        
        $hasAccess = false;
        foreach ($allowedRoles as $role) {
            if ($user->hasRole($role)) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            abort(403, 'Unauthorized access - Required Role: ' . implode(' OR ', $allowedRoles));
        }

        return $next($request);
    }
}
