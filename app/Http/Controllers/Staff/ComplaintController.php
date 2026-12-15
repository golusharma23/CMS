<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    private const ALLOWED_STATUSES = ['in_progress', 'resolved'];

    public function index(Request $request)
    {
        $staff = $request->user();

        $complaints = Complaint::where('company_id', $staff->company_id)
            ->where('technician_id', $staff->id)
            ->with(['service', 'user', 'parentComplaint'])
            ->latest()
            ->get();

        return view('staff.dashboard', compact('staff', 'complaints'));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $staff = $request->user();

        if ($complaint->company_id !== $staff->company_id || $complaint->technician_id !== $staff->id) {
            return back()->with('error', 'You are not assigned to this complaint.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', self::ALLOWED_STATUSES)],
        ], [
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid status; allowed values are in_progress or resolved.',
        ]);

        $complaint->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Complaint status updated.');
    }
}
