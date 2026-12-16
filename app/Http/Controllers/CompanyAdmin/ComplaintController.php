<?php

namespace App\Http\Controllers\CompanyAdmin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ComplaintController extends Controller
{
    private function currentCompanyId($user): ?int
    {
        if (!$user) {
            return null;
        }
        return !empty($user->company_id) ? (int) $user->company_id : null;
    }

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
        $companyId = $this->currentCompanyId($user);

        $query = Complaint::with(['service', 'user', 'technician', 'parentComplaint']);
        if ($user->role !== 'super_admin' && $companyId) {
            $query->where('company_id', $companyId);
        } elseif ($user->role !== 'super_admin') {
            $query->whereRaw('1 = 0');
        }

        $complaints = $query->latest()->get();

        $empQuery = User::query();
        if (Schema::hasColumn('users', 'role')) {
            $empQuery->where('role', 'staff');
        }
        if ($user->role !== 'super_admin' && $companyId && Schema::hasColumn('users', 'company_id')) {
            $empQuery->where('company_id', $companyId);
        }
        $employees = $empQuery->orderBy('name')->get();

        $employeeServicesMap = [];
        $serviceNames = Schema::hasTable('services') ? Service::pluck('name', 'id')->all() : [];
        if (Schema::hasTable('employee_services') && $employees->isNotEmpty()) {
            $pivots = DB::table('employee_services')
                ->whereIn('user_id', $employees->pluck('id'))
                ->get();
            foreach ($pivots as $p) {
                $employeeServicesMap[$p->user_id][] = [
                    'id' => (int) $p->service_id,
                    'name' => $serviceNames[$p->service_id] ?? ('Service #' . $p->service_id),
                ];
            }
        }

        return view('company-admin.complaints.index', compact('complaints', 'employees', 'employeeServicesMap'));
    }

    public function assign(Request $request, Complaint $complaint)
    {
        $admin = $request->user();
        if ($admin->role !== 'super_admin' && (int) $complaint->company_id !== (int) $admin->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'technician_id' => ['required', 'integer', 'exists:users,id'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $employee = User::findOrFail($validated['technician_id']);
        $complaint->technician_id = $employee->id;
        if ($complaint->status === 'pending' || $complaint->status === 'cannot_solve') {
            $complaint->status = 'in_progress';
        }
        if (!empty($validated['admin_note']) && Schema::hasColumn('complaints', 'admin_note')) {
            $complaint->admin_note = $validated['admin_note'];
        }

        $noteText = !empty($validated['admin_note']) ? " — Note: {$validated['admin_note']}" : '';
        $this->appendActivity($complaint, $admin->name, "Assigned problem to {$employee->name}{$noteText}");
        $complaint->save();

        return back()->with('success', "Assigned to {$employee->name}.");
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $admin = $request->user();
        if ($admin->role !== 'super_admin' && (int) $complaint->company_id !== (int) $admin->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,cannot_solve,resolved,reopened,closed'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $complaint->status = $validated['status'];
        if (!empty($validated['admin_note']) && Schema::hasColumn('complaints', 'admin_note')) {
            $complaint->admin_note = $validated['admin_note'];
        }

        $noteText = !empty($validated['admin_note']) ? " — {$validated['admin_note']}" : '';
        $this->appendActivity($complaint, $admin->name, "Updated status to {$validated['status']}{$noteText}");
        $complaint->save();

        return back()->with('success', 'Complaint action/status updated.');
    }
}