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

        if (($user->status ?? 'active') !== 'active') {
            $msg = 'Your account is ' . ($user->status ?? 'inactive') . '. Contact support.';
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', $msg);
        }

        if ($user->role === 'super_admin') {
            return $next($request);
        }

        if (! empty($user->company_id) && Schema::hasTable('companies')) {
            $companyStatus = Company::whereKey($user->company_id)->value('status');
            if ($companyStatus && strtolower((string) $companyStatus) !== 'active') {
                $msg = 'Your company is ' . strtolower((string) $companyStatus) . '. Contact Super Admin.';
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', $msg);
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