<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Handle an incoming request, allowing only active SUPER_ADMIN users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user || ! $user->isSuperAdmin() || $user->status !== 'ACTIVE') {
            abort(403, 'Unauthorized. Super Admin access required.');
        }

        return $next($request);
    }
}
