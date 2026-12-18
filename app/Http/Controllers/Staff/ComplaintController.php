<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ComplaintController extends Controller
{
    private const ALLOWED_STATUSES = ['in_progress', 'resolved', 'escalated'];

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
        $staff = $request->user();

        $declaredServices = collect();
        if (Schema::hasTable('employee_services')) {
            $svcIds = DB::table('employee_services')->where('user_id', $staff->id)->pluck('service_id');
            $declaredServices = Service::whereIn('id', $svcIds)->get();
        }

        $baseQuery = Complaint::where('company_id', $staff->company_id)
            ->where('technician_id', $staff->id)
            ->with(['service', 'user', 'parentComplaint'])
            ->latest();

        $complaints = (clone $baseQuery)
            ->whereRaw("LOWER(COALESCE(status, '')) != ?", ['resolved'])
            ->get();

        $resolvedOrdered = Complaint::where('company_id', $staff->company_id)
            ->where('technician_id', $staff->id)
            ->whereRaw("LOWER(COALESCE(status, '')) = ?", ['resolved'])
            ->with(['service', 'user', 'parentComplaint'])
            ->orderBy('updated_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $total = $resolvedOrdered->count();
        $resolvedComplaints = $resolvedOrdered->values()->map(function ($item, $idx) use ($total) {
            $item->developer_seq = $idx + 1;
            $item->developer_reverse_seq = $total - $idx;
            return $item;
        })->reverse()->values();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'active_count' => $complaints->count(),
                'resolved_count' => $resolvedComplaints->count(),
                'server_time_ist' => now('Asia/Kolkata')->format('d M Y, h:i:s A'),
            ]);
        }

        return view('staff.dashboard', compact('staff', 'complaints', 'resolvedComplaints', 'declaredServices'));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $staff = $request->user();

        
        if (strtolower((string) $complaint->status) === 'resolved') {
            return back()->with('error', 'This complaint is resolved and locked until Company Admin reassigns it.');
        }
if ((int) $complaint->company_id !== (int) $staff->company_id || (int) $complaint->technician_id !== (int) $staff->id) {
            return back()->with('error', 'You are not assigned to this complaint.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', self::ALLOWED_STATUSES)],
            'staff_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $complaint->status = $validated['status'];
        if (!empty($validated['staff_note']) && Schema::hasColumn('complaints', 'escalation_note')) {
            $complaint->escalation_note = $validated['staff_note'];
        }

        $noteText = !empty($validated['staff_note']) ? " � Note: {$validated['staff_note']}" : '';
        $this->appendActivity($complaint, $staff->name, "Marked complaint as {$validated['status']}{$noteText}");
        $complaint->save();

        return back()->with('success', 'Complaint status updated.');
    }

    public function escalate(Request $request, Complaint $complaint)
    {
        $staff = $request->user();

        
        if (strtolower((string) $complaint->status) === 'resolved') {
            return back()->with('error', 'This complaint is resolved and locked until Company Admin reassigns it.');
        }
if ((int) $complaint->company_id !== (int) $staff->company_id || (int) $complaint->technician_id !== (int) $staff->id) {
            return back()->with('error', 'You are not assigned to this complaint.');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $complaint->status = 'escalated';
        if (Schema::hasColumn('complaints', 'escalation_note')) {
            $complaint->escalation_note = $validated['reason'];
        }

        $this->appendActivity($complaint, $staff->name, "Could not solve - escalated to Company Admin: {$validated['reason']}");
        $complaint->save();

        return back()->with('success', 'Escalated to Company Admin for action.');
    }
}