<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $companies = Schema::hasTable('companies')
            ? Company::where('status', 'active')->orderBy('name')->get()
            : collect();

        return view('auth.register', compact('companies'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'company_id' => ['required', 'integer', 'exists:companies,id'],
        ]);

        $company = Company::whereKey($validated['company_id'])
            ->where('status', 'active')
            ->first();

        if (! $company) {
            return back()
                ->withInput()
                ->with('error', 'Selected company is not active.');
        }

        $user = new User();
        $user->name = trim($validated['name']);
        $user->email = strtolower(trim($validated['email']));
        $user->password = Hash::make($validated['password']);

        if (Schema::hasColumn('users', 'role')) {
            $user->role = 'user'; // Forced customer role; never admin/staff via signup
        }
        if (Schema::hasColumn('users', 'company_id')) {
            $user->company_id = $company->id;
        }
        if (Schema::hasColumn('users', 'status')) {
            $user->status = 'active';
        }
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Account created. Viewing services for ' . $company->name . '.');
    }
}