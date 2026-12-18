<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('complaintLogin');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email:rfc,dns', 'max:191'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Invalid email address format.',
            'password.required' => 'Password is required.',
        ]);

        if (! Auth::attempt([
            'email' => trim($credentials['email']),
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Invalid email or password.',
                ]);
        }

        $request->session()->regenerate();

        $user = $request->user();

        if (($user->status ?? 'active') !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->with('error', 'Your account is ' . ($user->status ?? 'inactive') . '. Contact support.');
        }

        if ($user->role !== 'super_admin' && !empty($user->company_id) && Schema::hasTable('companies')) {
            $companyStatus = Company::whereKey($user->company_id)->value('status');
            if ($companyStatus && strtolower((string) $companyStatus) !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->with('error', 'Your company is ' . strtolower((string) $companyStatus) . '. Contact Super Admin.');
            }
        }

        return $this->redirectByRole($user->role)
            ->with('success', 'Logged in successfully.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Logged out successfully.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'super_admin'   => redirect()->route('super-admin.dashboard'),
            'company_admin' => redirect()->route('company-admin.dashboard'),
            'staff'         => redirect()->route('staff.dashboard'),
            'user'          => redirect()->route('user.dashboard'),
            default         => redirect('/'),
        };
    }
}