<?php

namespace App\Http\Middleware;

use App\Services\SubAdminAccess;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->role === 'admin') {
            return $next($request);
        }

        if ($user && $user->role === 'sub_admin') {
            if (SubAdminAccess::allows($user, $request)) {
                return $next($request);
            }

            // Login always opens the dashboard: go to their first allowed page instead
            $startRoute = $request->is('admin/dashboard') ? SubAdminAccess::startRoute($user) : null;
            abort_unless($startRoute, 403, 'You do not have permission to access this page.');

            return redirect()->route($startRoute);
        }

        return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
    }
}
