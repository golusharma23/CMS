<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    private function getCompany($user): ?Company
    {
        if (!Schema::hasTable('companies') || !$user || empty($user->company_id)) {
            return null;
        }
        return Company::find($user->company_id);
    }

    public function edit(Request $request)
    {
        $admin = $request->user();
        $company = $this->getCompany($admin);

        return view('company-admin.profile.edit', compact('admin', 'company'));
    }

    public function update(Request $request)
    {
        $admin = $request->user();
        $company = $this->getCompany($admin);

        $validated = $request->validate([
            // Admin own profile
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email,' . $admin->id],
            'admin_phone' => ['nullable', 'string', 'max:30'],
            'admin_designation' => ['nullable', 'string', 'max:120'],
            'admin_avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:6'],

            // Company profile & logo
            'company_name' => ['nullable', 'string', 'max:255'],
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:30'],
            'company_address' => ['nullable', 'string', 'max:1000'],
            'company_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $admin->name = $validated['admin_name'];
        $admin->email = $validated['admin_email'];
        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }
        foreach (['phone' => 'admin_phone', 'designation' => 'admin_designation'] as $col => $inputKey) {
            if (Schema::hasColumn('users', $col) && array_key_exists($inputKey, $validated)) {
                $admin->{$col} = $validated[$inputKey];
            }
        }
        if ($request->hasFile('admin_avatar') && Schema::hasColumn('users', 'avatar')) {
            if (!empty($admin->avatar) && Storage::disk('public')->exists($admin->avatar)) {
                Storage::disk('public')->delete($admin->avatar);
            }
            $admin->avatar = $request->file('admin_avatar')->store('admin-avatars', 'public');
        }
        $admin->save();

        if ($company) {
            if (!empty($validated['company_name']) && Schema::hasColumn('companies', 'name')) {
                $company->name = $validated['company_name'];
            }
            foreach (['email' => 'company_email', 'phone' => 'company_phone', 'address' => 'company_address'] as $col => $inputKey) {
                if (Schema::hasColumn('companies', $col) && array_key_exists($inputKey, $validated)) {
                    $company->{$col} = $validated[$inputKey];
                }
            }
            if ($request->hasFile('company_logo')) {
                $logoCol = Schema::hasColumn('companies', 'logo') ? 'logo' : (Schema::hasColumn('companies', 'logo_path') ? 'logo_path' : null);
                if ($logoCol) {
                    if (!empty($company->{$logoCol}) && Storage::disk('public')->exists($company->{$logoCol})) {
                        Storage::disk('public')->delete($company->{$logoCol});
                    }
                    $company->{$logoCol} = $request->file('company_logo')->store('company-logos', 'public');
                }
            }
            $company->save();
        }

        return back()->with('success', 'Company & Admin profile saved.');
    }
}