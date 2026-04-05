<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            if (!$request->expectsJson() && !$request->is('api/*')) {
                return redirect('login');
            }

            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Please login first',
            ], 401);
        }

        $userRole = Auth::user()?->role?->name;

        if (!in_array($userRole, $roles, true)) {
            if (!$request->expectsJson() && !$request->is('api/*')) {
                abort(403);
            }

            return response()->json([
                'success' => false,
                'message' => 'Access denied - Insufficient permissions',
            ], 403);
        }

        return $next($request);
    }
}
