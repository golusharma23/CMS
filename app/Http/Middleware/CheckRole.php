<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()
                ->route('login')
                ->with('error', 'Please log in first to access this page.');
        }

        if ($request->user()->status !== 'active') {
            return redirect()
                ->route('login')
                ->with('error', 'Your account is ' . $request->user()->status . '. Contact support.');
        }

        // Super Admin ko sab kuch ka access / bypass
        if ($request->user()->role === 'super_admin') {
            return $next($request);
        }

        if (! in_array($request->user()->role, $roles, true)) {
            $homeRoute = match ($request->user()->role) {
                'company_admin' => 'company-admin.dashboard',
                'staff'         => 'staff.dashboard',
                'user'          => 'user.dashboard',
                default         => 'login',
            };

            return redirect()
                ->route($homeRoute)
                ->with('error', 'Access denied for your role.');
        }

        return $next($request);
    }
}
