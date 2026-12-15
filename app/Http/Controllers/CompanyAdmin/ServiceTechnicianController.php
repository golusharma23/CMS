<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ServiceTechnicianController extends Controller
{
    private const NAME_REGEX = '/^[\pL\s.\'-]+$/u';
    private const MOBILE_REGEX = '/^[0-9+\-\s]{10,15}$/';
    private const CODE_REGEX = '/^[A-Za-z0-9_-]+$/';

    public function index(Request $request)
    {
        $company = $request->user()->company;

        $services = Service::where('company_id', $company->id)
            ->withCount('technicians')
            ->latest()
            ->get();

        $technicians = User::where('company_id', $company->id)
            ->where('role', 'staff')
            ->with('service')
            ->latest()
            ->get();

        $complaints = Complaint::where('company_id', $company->id)
            ->with(['service', 'user', 'technician'])
            ->latest()
            ->get();

        return view('company-admin.dashboard', compact(
            'company',
            'services',
            'technicians',
            'complaints'
        ));
    }

    public function storeService(Request $request)
    {
        $company = $request->user()->company;

        $currentServices = $company->services()->count();
        if ($currentServices >= $company->max_services) {
            return back()
                ->withInput()
                ->with('error', "Service limit reached ({$company->max_services} max allowed for your company).");
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150', 'regex:' . self::NAME_REGEX],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Service name is required.',
            'name.regex' => 'Service name must contain letters only.',
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid service status selected.',
        ]);

        Service::create([
            'company_id' => $company->id,
            'name' => trim($validated['name']),
            'description' => isset($validated['description']) ? trim($validated['description']) : null,
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Service added successfully.');
    }

    public function storeTechnician(Request $request)
    {
        $company = $request->user()->company;

        $currentTechnicians = $company->users()->where('role', 'staff')->count();
        if ($currentTechnicians >= $company->max_technicians) {
            return back()
                ->withInput()
                ->with('error', "Technician limit reached ({$company->max_technicians} max allowed for your company).");
        }

        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'name' => ['required', 'string', 'min:2', 'max:150', 'regex:' . self::NAME_REGEX],
            'email' => ['required', 'email:rfc,dns', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'mobile' => ['required', 'string', 'regex:' . self::MOBILE_REGEX],
            'vendor_id' => ['nullable', 'string', 'min:2', 'max:100', 'regex:' . self::CODE_REGEX],
        ], [
            'service_id.required' => 'Please select a service for the technician.',
            'service_id.exists' => 'Selected service does not exist.',
            'name.required' => 'Technician name is required.',
            'name.regex' => 'Technician name must contain letters only.',
            'email.required' => 'Technician email is required.',
            'email.email' => 'Invalid technician email address.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'mobile.required' => 'Mobile number is required.',
            'mobile.regex' => 'Invalid mobile number; enter digits only.',
            'vendor_id.regex' => 'Invalid Vendor ID format.',
        ]);

        $service = Service::where('id', $validated['service_id'])
            ->where('company_id', $company->id)
            ->first();

        if (! $service) {
            return back()
                ->withInput()
                ->with('error', 'Selected service does not belong to your company.');
        }

        User::create([
            'company_id' => $company->id,
            'service_id' => $service->id,
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
            'mobile' => trim($validated['mobile']),
            'vendor_id' => isset($validated['vendor_id']) ? trim($validated['vendor_id']) : null,
            'status' => 'active',
        ]);

        return back()->with('success', 'Technician added successfully.');
    }

    public function forwardComplaint(Request $request, Complaint $complaint)
    {
        $company = $request->user()->company;

        if ($complaint->company_id !== $company->id) {
            return back()->with('error', 'Complaint does not belong to your company.');
        }

        $validated = $request->validate([
            'technician_id' => ['required', 'integer', 'exists:users,id'],
        ], [
            'technician_id.required' => 'Please select a technician to forward the complaint.',
            'technician_id.exists' => 'Selected technician does not exist.',
        ]);

        $technician = User::where('id', $validated['technician_id'])
            ->where('company_id', $company->id)
            ->where('role', 'staff')
            ->where('status', 'active')
            ->first();

        if (! $technician) {
            return back()->with('error', 'Selected technician is not active in your company.');
        }

        $complaint->update([
            'technician_id' => $technician->id,
            'service_id' => $complaint->service_id ?? $technician->service_id,
            'status' => 'forwarded',
        ]);

        return back()->with('success', 'Complaint forwarded to technician.');
    }
}
