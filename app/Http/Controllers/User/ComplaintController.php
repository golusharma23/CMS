<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ComplaintController extends Controller
{
    private const NAME_REGEX = '/^[\pL\s.\'-]+$/u';
    private const MOBILE_REGEX = '/^[0-9+\-\s]{10,15}$/';
    private const CODE_REGEX = '/^[A-Za-z0-9_-]+$/';

    private function appendActivity(Complaint $complaint, string $actorName, string $message): void
    {
        if (!Schema::hasColumn('complaints', 'activity_log')) {
            return;
        }
        $log = is_array($complaint->activity_log) ? $complaint->activity_log : (json_decode($complaint->activity_log ?? '[]', true) ?: []);
        $log[] = [
            'by' => $actorName,
            'message' => $message,
            'at' => now()->format('d M Y, h:i A'),
        ];
        $complaint->activity_log = Schema::getColumnType('complaints', 'activity_log') === 'json' ? $log : json_encode($log);
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $services = Service::where('company_id', $user->company_id)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $complaints = Complaint::where('company_id', $user->company_id)
            ->where('user_id', $user->id)
            ->with(['service', 'technician', 'parentComplaint'])
            ->latest()
            ->get();

        return view('user.dashboard', compact('user', 'services', 'complaints'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'complaint_type' => ['required', 'in:direct,service_based'],
            'service_id' => ['nullable', 'required_if:complaint_type,service_based', 'integer', 'exists:services,id'],
            'parent_complaint_id' => ['nullable', 'integer', 'exists:complaints,id'],
            'requester_name' => ['nullable', 'string', 'min:2', 'max:150', 'regex:' . self::NAME_REGEX],
            'requester_email' => ['nullable', 'email:rfc,dns', 'max:191'],
            'requester_mobile' => ['nullable', 'string', 'regex:' . self::MOBILE_REGEX],
            'vendor_id' => ['nullable', 'string', 'min:2', 'max:100', 'regex:' . self::CODE_REGEX],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $serviceId = null;
        if ($validated['complaint_type'] === 'service_based') {
            $service = Service::where('id', $validated['service_id'])
                ->where('company_id', $user->company_id)
                ->where('status', 'active')
                ->first();

            if (!$service) {
                return back()->withInput()->with('error', 'Selected service is not available for your company.');
            }
            $serviceId = $service->id;
        }

        $parentId = null;
        $status = 'pending';
        if (!empty($validated['parent_complaint_id'])) {
            $parentComplaint = Complaint::where('id', $validated['parent_complaint_id'])
                ->where('company_id', $user->company_id)
                ->where('user_id', $user->id)
                ->first();

            if (!$parentComplaint) {
                return back()->withInput()->with('error', 'Parent complaint does not belong to your account.');
            }
            $parentId = $parentComplaint->id;
            $status = 'reopened';
        }

        $complaint = Complaint::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'service_id' => $serviceId,
            'technician_id' => null,
            'parent_complaint_id' => $parentId,
            'complaint_type' => $validated['complaint_type'],
            'requester_name' => isset($validated['requester_name']) ? trim($validated['requester_name']) : $user->name,
            'requester_email' => isset($validated['requester_email']) ? trim($validated['requester_email']) : $user->email,
            'requester_mobile' => isset($validated['requester_mobile']) ? trim($validated['requester_mobile']) : ($user->mobile ?? null),
            'vendor_id' => isset($validated['vendor_id']) ? trim($validated['vendor_id']) : ($user->vendor_id ?? null),
            'subject' => trim($validated['subject']),
            'description' => trim($validated['description']),
            'status' => $status,
        ]);

        $this->appendActivity($complaint, $user->name, 'Submitted complaint.');
        $complaint->save();

        return back()->with('success', 'Complaint submitted successfully.');
    }

    public function update(Request $request, Complaint $complaint)
    {
        $user = $request->user();
        if ((int) $complaint->user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $complaint->subject = trim($validated['subject']);
        $complaint->description = trim($validated['description']);
        $this->appendActivity($complaint, $user->name, 'Edited complaint subject/description.');
        $complaint->save();

        return back()->with('success', 'Complaint updated.');
    }

    public function followUp(Request $request, Complaint $complaint)
    {
        $user = $request->user();
        if ((int) $complaint->user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:3', 'max:1500'],
            'reopen' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('reopen')) {
            $complaint->status = 'reopened';
            $complaint->technician_id = null;
        }

        $this->appendActivity($complaint, $user->name, "Follow-up: {$validated['message']}");
        $complaint->save();

        return back()->with('success', 'Follow-up posted.');
    }
}