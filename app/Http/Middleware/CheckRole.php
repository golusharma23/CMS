<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()
                ->route('login')
                ->with('error', 'Please log in first to access this page.');
        }

        $userStatus = strtolower((string) ($user->status ?? 'active'));
        if ($userStatus === 'suspended') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Your account is suspended. Contact support.');
        }

        if ($user->role === 'super_admin') {
            return $next($request);
        }

        $isInactive = ($userStatus === 'inactive');

        if (! empty($user->company_id) && Schema::hasTable('companies')) {
            $companyStatus = strtolower((string) Company::whereKey($user->company_id)->value('status'));

            if ($companyStatus === 'suspended') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Your company is suspended. Contact Super Admin.');
            }

            if ($companyStatus === 'inactive') {
                $isInactive = true;
            }
        }

        if ($isInactive) {
            $request->attributes->set('company_readonly', true);
            view()->share('companyReadOnly', true);

            if (! in_array(strtoupper($request->method()), ['GET', 'HEAD', 'OPTIONS'], true)) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Read-only mode is active.'], 403);
                }

                return back()->with('error', 'Read-only mode is active. Changes are not allowed.');
            }
        }

        if (! empty($roles) && ! in_array($user->role, $roles, true)) {
            $homeRoute = match ($user->role) {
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