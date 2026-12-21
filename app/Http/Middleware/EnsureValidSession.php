<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureValidSession
{
    /**
     * Ensure the authenticated session has not been force-logged out or suspended.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user) {
            $freshUser = $user->fresh(['company']);

            if (! $freshUser) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return $request->expectsJson()
                    ? response()->json(['authenticated' => false], 401)
                    : redirect()->route('login');
            }

            $isInactiveUser = $freshUser->status !== 'ACTIVE';
            $isInactiveCompany = $freshUser->company !== null && $freshUser->company->status !== 'ACTIVE';
            $matchesSessionUser = (string) $request->session()->get('session_user_id') === (string) $freshUser->getAuthIdentifier();
            $hasSessionVersion = $matchesSessionUser && $request->session()->has('session_version');
            $isStaleSession = $hasSessionVersion
                && (int) $request->session()->get('session_version') !== (int) ($freshUser->session_version ?? 1);

            if ($isInactiveUser || $isInactiveCompany || $isStaleSession) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'authenticated' => false,
                        'message' => 'Your session has been terminated.',
                    ], 401);
                }

                $message = $isInactiveCompany
                    ? 'Your company account is INACTIVE. Please contact support.'
                    : ($isInactiveUser
                        ? 'Your account is INACTIVE. Please contact the Administrator.'
                        : 'Your session was terminated by an administrator. Please sign in again.');

                return redirect()->route('login')->withErrors(['email' => $message]);
            }
        }

        $response = $next($request);

        if ($user) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        return $response;
    }
}
