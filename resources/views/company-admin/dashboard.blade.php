@extends('theme.index')

@section('content')
@php
    $user = auth()->user();
    $companyId = $company->id ?? ($user->company_id ?? null);
    $companyObj = $company ?? ($companyId && \Illuminate\Support\Facades\Schema::hasTable('companies') ? \App\Models\Company::find($companyId) : null);

    $servicesList = isset($services)
        ? $services
        : (\Illuminate\Support\Facades\Schema::hasTable('services')
            ? ($companyId ? \App\Models\Service::where('company_id', $companyId)->latest()->get() : \App\Models\Service::latest()->get())
            : collect());

    $employeesList = isset($technicians)
        ? $technicians
        : (\Illuminate\Support\Facades\Schema::hasTable('users')
            ? ($companyId
                ? \App\Models\User::where('company_id', $companyId)->whereIn('role', ['staff', 'technician'])->latest()->get()
                : \App\Models\User::whereIn('role', ['staff', 'technician'])->latest()->get())
            : collect());

    $customersList = \Illuminate\Support\Facades\Schema::hasTable('users')
        ? ($companyId
            ? \App\Models\User::where('company_id', $companyId)->where('role', 'user')->latest()->get()
            : \App\Models\User::where('role', 'user')->latest()->get())
        : collect();

    $allComplaints = isset($complaints)
        ? $complaints
        : (\Illuminate\Support\Facades\Schema::hasTable('complaints')
            ? ($companyId ? \App\Models\Complaint::where('company_id', $companyId)->latest()->get() : \App\Models\Complaint::latest()->get())
            : collect());

    $servicesCount = $servicesList->count();
    $employeesCount = $employeesList->count();
    $customersCount = $customersList->count();
    $complaintsCount = $allComplaints->count();

    $pendingCount = $allComplaints->whereIn('status', ['pending', 'open', 'reopened'])->count();
    $inProgressCount = $allComplaints->whereIn('status', ['in_progress', 'forwarded', 'assigned'])->count();
    $escalatedCount = $allComplaints->where('status', 'cannot_solve')->count();
    $resolvedCount = $allComplaints->whereIn('status', ['resolved', 'closed'])->count();

    $recentComplaints = $allComplaints->take(8);

    $servicesUrl = \Illuminate\Support\Facades\Route::has('company-admin.services.index') ? route('company-admin.services.index') : url('/company-admin/services');
    $employeesUrl = \Illuminate\Support\Facades\Route::has('company-admin.employees.index')
        ? route('company-admin.employees.index')
        : (\Illuminate\Support\Facades\Route::has('company-admin.technicians.index') ? route('company-admin.technicians.index') : url('/company-admin/employees'));
    $customersUrl = \Illuminate\Support\Facades\Route::has('company-admin.customers.index') ? route('company-admin.customers.index') : url('/company-admin/customers');
    $complaintsUrl = \Illuminate\Support\Facades\Route::has('company-admin.complaints.index') ? route('company-admin.complaints.index') : url('/company-admin/complaints');
    $profileUrl = \Illuminate\Support\Facades\Route::has('company-admin.profile.edit') ? route('company-admin.profile.edit') : url('/company-admin/profile');

    $compLogoRaw = $companyObj->logo ?? ($companyObj->logo_path ?? null);
    $compLogoUrl = !empty($compLogoRaw)
        ? (\Illuminate\Support\Str::startsWith($compLogoRaw, ['http://', 'https://']) ? $compLogoRaw : asset('storage/' . ltrim($compLogoRaw, '/')))
        : null;
@endphp

<style>
  .saas-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 58%, #312e81 100%);
    border: 1px solid rgba(148, 163, 184, 0.22);
    border-radius: 16px;
    color: #f8fafc;
    box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.45);
  }
  .saas-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    background: rgba(255, 255, 255, 0.1);
    color: #e2e8f0;
    border: 1px solid rgba(255, 255, 255, 0.14);
  }
  .saas-live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #38bdf8;
    display: inline-block;
  }
  .saas-metric {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  }
  .saas-metric:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
    box-shadow: 0 10px 22px -16px rgba(15, 23, 42, 0.22);
  }
  .saas-metric-num {
    font-size: 28px;
    font-weight: 700;
    line-height: 1.15;
    color: #0f172a;
    letter-spacing: -0.02em;
  }
  .saas-metric-lbl {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: #64748b;
    margin-bottom: 6px;
  }
  .saas-pill-tag {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #334155;
    border: 1px solid #e2e8f0;
  }
  .saas-pill-ok {
    background: #ecfdf5;
    color: #047857;
    border-color: #a7f3d0;
  }
  .saas-pill-warn {
    background: #fffbeb;
    color: #b45309;
    border-color: #fde68a;
  }
  .saas-pill-alert {
    background: #fef2f2;
    color: #b91c1c;
    border-color: #fecaca;
  }
  .saas-action-btn {
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 600;
    padding: 7px 13px;
  }
</style>

<div id="ca-live-root" class="container-fluid px-0">
  <div class="saas-hero p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        @if($compLogoUrl)
          <img src="{{ $compLogoUrl }}" alt="{{ $companyObj->name ?? 'Company' }}"
               class="rounded bg-white p-1 mr-3" style="width: 54px; height: 54px; object-fit: contain;">
        @else
          <div class="rounded bg-white text-dark font-weight-bold d-flex align-items-center justify-content-center mr-3"
               style="width: 54px; height: 54px; font-size: 21px; color: #0f172a !important;">
            {{ strtoupper(substr($companyObj->name ?? 'C', 0, 1)) }}
          </div>
        @endif
        <div>
          <div class="d-flex align-items-center flex-wrap mb-1" style="gap: 8px;">
            <span class="saas-chip">Workspace Overview</span>
            <span class="saas-chip"><span class="saas-live-dot"></span> Auto-Sync Active</span>
          </div>
          <h3 class="mb-1 text-white font-weight-bold" style="letter-spacing: -0.02em;">{{ $companyObj->name ?? 'Company Workspace' }}</h3>
          <div class="small" style="color: #cbd5e1;">
            Signed in as <strong class="text-white">{{ $user->name ?? 'Company Admin' }}</strong>
            @if(!empty($companyObj->code))
              • Code: <span class="text-white font-weight-bold">{{ $companyObj->code }}</span>
            @endif
          </div>
        </div>
      </div>

      <div class="mt-3 mt-md-0 d-flex flex-wrap" style="gap: 8px;">
        <a href="{{ $servicesUrl }}" class="btn btn-light saas-action-btn text-dark" style="color: #0f172a !important;">Services</a>
        <a href="{{ $employeesUrl }}" class="btn btn-light saas-action-btn text-dark" style="color: #0f172a !important;">Employees</a>
        <a href="{{ $customersUrl }}" class="btn btn-light saas-action-btn text-dark" style="color: #0f172a !important;">Customers</a>
        <a href="{{ $complaintsUrl }}" class="btn btn-primary saas-action-btn" style="background: #4f46e5; border-color: #4f46e5;">Complaints</a>
        <a href="{{ $profileUrl }}" class="btn btn-outline-light saas-action-btn">Profile</a>
      </div>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-xl-3 col-md-6 mb-3">
      <a href="{{ $servicesUrl }}" class="text-decoration-none d-block h-100">
        <div class="saas-metric h-100 d-flex justify-content-between align-items-center">
          <div>
            <div class="saas-metric-lbl">Services</div>
            <div class="saas-metric-num">{{ $servicesCount }}</div>
            <div class="small mt-1" style="color: #4f46e5; font-weight: 600;">Manage catalog →</div>
          </div>
          <span class="saas-pill-tag">Active</span>
        </div>
      </a>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
      <a href="{{ $employeesUrl }}" class="text-decoration-none d-block h-100">
        <div class="saas-metric h-100 d-flex justify-content-between align-items-center">
          <div>
            <div class="saas-metric-lbl">Employees</div>
            <div class="saas-metric-num">{{ $employeesCount }}</div>
            <div class="small mt-1" style="color: #4f46e5; font-weight: 600;">Fields & team →</div>
          </div>
          <span class="saas-pill-tag">Staff</span>
        </div>
      </a>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
      <a href="{{ $customersUrl }}" class="text-decoration-none d-block h-100">
        <div class="saas-metric h-100 d-flex justify-content-between align-items-center">
          <div>
            <div class="saas-metric-lbl">Customers</div>
            <div class="saas-metric-num">{{ $customersCount }}</div>
            <div class="small mt-1" style="color: #4f46e5; font-weight: 600;">Client accounts →</div>
          </div>
          <span class="saas-pill-tag">Accounts</span>
        </div>
      </a>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
      <a href="{{ $complaintsUrl }}" class="text-decoration-none d-block h-100">
        <div class="saas-metric h-100 d-flex justify-content-between align-items-center">
          <div>
            <div class="saas-metric-lbl">Total Complaints</div>
            <div class="saas-metric-num">{{ $complaintsCount }}</div>
            <div class="small mt-1" style="color: #4f46e5; font-weight: 600;">Ticket queue →</div>
          </div>
          <span class="saas-pill-tag">Live</span>
        </div>
      </a>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-md-3 col-6 mb-2">
      <a href="{{ $complaintsUrl }}?status=pending" class="text-decoration-none d-block h-100">
        <div class="saas-metric py-3 h-100 d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-muted font-weight-bold">Pending / Open</div>
            <div class="h5 font-weight-bold mb-0 mt-1" style="color: #0f172a;">{{ $pendingCount }}</div>
          </div>
          <span class="saas-pill-tag saas-pill-warn">Pending</span>
        </div>
      </a>
    </div>
    <div class="col-md-3 col-6 mb-2">
      <a href="{{ $complaintsUrl }}?status=in_progress" class="text-decoration-none d-block h-100">
        <div class="saas-metric py-3 h-100 d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-muted font-weight-bold">In Progress</div>
            <div class="h5 font-weight-bold mb-0 mt-1" style="color: #0f172a;">{{ $inProgressCount }}</div>
          </div>
          <span class="saas-pill-tag">In Progress</span>
        </div>
      </a>
    </div>
    <div class="col-md-3 col-6 mb-2">
      <a href="{{ $complaintsUrl }}?status=cannot_solve" class="text-decoration-none d-block h-100">
        <div class="saas-metric py-3 h-100 d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-muted font-weight-bold">Escalated</div>
            <div class="h5 font-weight-bold mb-0 mt-1" style="color: #0f172a;">{{ $escalatedCount }}</div>
          </div>
          <span class="saas-pill-tag saas-pill-alert">Escalated</span>
        </div>
      </a>
    </div>
    <div class="col-md-3 col-6 mb-2">
      <a href="{{ $complaintsUrl }}?status=resolved" class="text-decoration-none d-block h-100">
        <div class="saas-metric py-3 h-100 d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-muted font-weight-bold">Resolved / Closed</div>
            <div class="h5 font-weight-bold mb-0 mt-1" style="color: #0f172a;">{{ $resolvedCount }}</div>
          </div>
          <span class="saas-pill-tag saas-pill-ok">Resolved</span>
        </div>
      </a>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-8 mb-3">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Recent Complaints</span>
          <a href="{{ $complaintsUrl }}" class="btn btn-sm btn-outline-secondary">View All</a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Subject & Service</th>
                  <th>Assigned</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentComplaints as $cmp)
                  @php
                    $st = $cmp->status ?? 'pending';
                    $pillClass = match($st) {
                        'resolved', 'closed' => 'saas-pill-ok',
                        'cannot_solve' => 'saas-pill-alert',
                        'in_progress', 'forwarded' => '',
                        default => 'saas-pill-warn',
                    };
                    $itemUrl = $complaintsUrl . '#complaint-' . $cmp->id;
                  @endphp
                  <tr style="cursor: pointer;" onclick="window.location='{{ $itemUrl }}'">
                    <td class="font-weight-bold">#{{ $cmp->id }}</td>
                    <td>
                      <div class="font-weight-bold" style="color: #0f172a;">{{ $cmp->subject ?? ('Complaint #' . $cmp->id) }}</div>
                      @if(!empty($cmp->service->name))
                        <div class="small text-muted">Service: {{ $cmp->service->name }}</div>
                      @endif
                      @if(!empty($cmp->description))
                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($cmp->description, 85) }}</div>
                      @endif
                    </td>
                    <td class="small text-muted">{{ $cmp->technician->name ?? 'Unassigned' }}</td>
                    <td><span class="saas-pill-tag {{ $pillClass }}">{{ strtoupper(str_replace('_', ' ', $st)) }}</span></td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-center text-muted py-4">No complaints recorded yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Workspace & Setup Overview</span>
          <span class="saas-pill-tag saas-pill-ok">{{ ucfirst($companyObj->status ?? 'active') }}</span>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-2">
              <div class="p-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="small text-muted">Company Code</div>
                <div class="font-weight-bold mt-1" style="color: #0f172a;">{{ $companyObj->code ?? '-' }}</div>
              </div>
            </div>
            <div class="col-md-4 mb-2">
              <div class="p-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="small text-muted">Contact Email</div>
                <div class="font-weight-bold mt-1 text-break" style="color: #0f172a;">{{ $companyObj->email ?? ($user->email ?? '-') }}</div>
              </div>
            </div>
            <div class="col-md-4 mb-2">
              <div class="p-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="small text-muted">Contact Phone</div>
                <div class="font-weight-bold mt-1" style="color: #0f172a;">{{ $companyObj->phone ?? ($user->phone ?? '-') }}</div>
              </div>
            </div>
          </div>
          <div class="d-flex flex-wrap align-items-center justify-content-between mt-3 pt-3" style="border-top: 1px solid #eef2f6; gap: 10px;">
            <span class="small text-muted">Add services, assign employees, onboard customers, and track live complaints.</span>
            <div class="d-flex flex-wrap" style="gap: 8px;">
              <a href="{{ $servicesUrl }}" class="btn btn-sm btn-outline-primary">Manage Services</a>
              <a href="{{ $employeesUrl }}" class="btn btn-sm btn-outline-secondary">Manage Employees</a>
              <a href="{{ $customersUrl }}" class="btn btn-sm btn-outline-secondary">Manage Customers</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4 mb-3">
      <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Services</span>
          <a href="{{ $servicesUrl }}" class="small font-weight-bold" style="color: #4f46e5;">View All</a>
        </div>
        <div class="card-body py-2">
          @forelse($servicesList->take(5) as $svc)
            <a href="{{ $servicesUrl }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none" style="border-bottom: 1px solid #f1f5f9; color: #0f172a;">
              <span class="small font-weight-bold">{{ $svc->name }}</span>
              <span class="saas-pill-tag saas-pill-ok">{{ ucfirst($svc->status ?? 'active') }}</span>
            </a>
          @empty
            <div class="small text-muted py-2">No services added yet.</div>
          @endforelse
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Employees</span>
          <a href="{{ $employeesUrl }}" class="small font-weight-bold" style="color: #4f46e5;">View All</a>
        </div>
        <div class="card-body py-2">
          @forelse($employeesList->take(4) as $emp)
            <a href="{{ $employeesUrl }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none" style="border-bottom: 1px solid #f1f5f9; color: #0f172a;">
              <div>
                <div class="small font-weight-bold">{{ $emp->name }}</div>
                <div class="text-muted" style="font-size: 11px;">{{ $emp->email }}</div>
              </div>
              <span class="saas-pill-tag">Staff</span>
            </a>
          @empty
            <div class="small text-muted py-2">No employees added yet.</div>
          @endforelse
        </div>
      </div>

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span>Customers</span>
          <a href="{{ $customersUrl }}" class="small font-weight-bold" style="color: #4f46e5;">View All</a>
        </div>
        <div class="card-body py-2">
          @forelse($customersList->take(4) as $cust)
            <a href="{{ $customersUrl }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none" style="border-bottom: 1px solid #f1f5f9; color: #0f172a;">
              <div>
                <div class="small font-weight-bold">{{ $cust->name }}</div>
                <div class="text-muted" style="font-size: 11px;">{{ $cust->email }}</div>
              </div>
              <span class="saas-pill-tag saas-pill-ok">Customer</span>
            </a>
          @empty
            <div class="small text-muted py-2">No customers registered yet.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  const SYNC_INTERVAL = 4000;
  let lastSnapshot = '';
  let syncing = false;

  function captureSnapshot(container) {
    return container ? container.innerHTML.replace(/\s+/g, ' ').trim() : '';
  }

  async function silentSync() {
    if (syncing || document.hidden) return;
    syncing = true;
    try {
      const res = await fetch(window.location.href, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        cache: 'no-store'
      });
      if (!res.ok) return;
      const html = await res.text();
      const doc = new DOMParser().parseFromString(html, 'text/html');
      const incoming = doc.querySelector('#ca-live-root');
      const current = document.querySelector('#ca-live-root');
      if (incoming && current) {
        const nextSnap = captureSnapshot(incoming);
        if (nextSnap && nextSnap !== lastSnapshot) {
          current.innerHTML = incoming.innerHTML;
          lastSnapshot = nextSnap;
        }
      }
    } catch (_) {
    } finally {
      syncing = false;
    }
  }

  document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('#ca-live-root');
    if (root) {
      lastSnapshot = captureSnapshot(root);
    }
    setInterval(silentSync, SYNC_INTERVAL);
    document.addEventListener('visibilitychange', function () {
      if (!document.hidden) {
        silentSync();
      }
    });
    window.addEventListener('focus', silentSync);
  });
})();
</script>
@endsection