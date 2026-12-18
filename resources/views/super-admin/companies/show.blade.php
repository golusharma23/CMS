@extends('theme.index')

@section('content')
@php
    $companyId = (int) ($company->id ?? request()->route('company') ?? 0);
    $companyModel = $company ?? (\Illuminate\Support\Facades\Schema::hasTable('companies') ? \App\Models\Company::findOrFail($companyId) : null);

    $svcList = isset($services)
        ? $services
        : (\Illuminate\Support\Facades\Schema::hasTable('services')
            ? \App\Models\Service::where('company_id', $companyModel->id)->latest()->get()
            : collect());

    $empList = isset($employees)
        ? $employees
        : (\Illuminate\Support\Facades\Schema::hasTable('users')
            ? \App\Models\User::where('company_id', $companyModel->id)->whereIn('role', ['staff', 'employee', 'technician'])->orderByDesc('id')->get()
            : collect());

    $custList = isset($customers)
        ? $customers
        : (\Illuminate\Support\Facades\Schema::hasTable('users')
            ? \App\Models\User::where('company_id', $companyModel->id)->whereIn('role', ['user', 'customer'])->orderByDesc('id')->get()
            : collect());

    $cmpList = isset($complaints)
        ? $complaints
        : (\Illuminate\Support\Facades\Schema::hasTable('complaints')
            ? \App\Models\Complaint::where('company_id', $companyModel->id)->latest()->get()
            : collect());

    $logoRaw = $companyModel->logo ?? ($companyModel->logo_path ?? null);
    $logoUrl = !empty($logoRaw)
        ? (\Illuminate\Support\Str::startsWith($logoRaw, ['http://', 'https://']) ? $logoRaw : asset('storage/' . ltrim($logoRaw, '/')))
        : null;
@endphp

<div class="container-fluid px-0">
<div class="card mb-4">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $companyModel->name }}" class="rounded mr-3" style="width: 52px; height: 52px; object-fit: contain; border: 1px solid #e2e8f0; padding: 4px;">
                @else
                    <div class="rounded d-flex align-items-center justify-content-center mr-3 font-weight-bold" style="width: 52px; height: 52px; background: #eef2ff; color: #4f46e5; font-size: 20px;">
                        {{ strtoupper(substr($companyModel->name ?? 'C', 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div class="small text-muted font-weight-bold text-uppercase">Company Workspace (#{{ $companyModel->id }})</div>
                    <h4 class="mb-0 font-weight-bold">{{ $companyModel->name }}</h4>
                    <div class="small text-muted">
                        Code: <strong>{{ $companyModel->company_code ?? $companyModel->code ?? '-' }}</strong>
                        @if(!empty($companyModel->contact_email ?? $companyModel->email)) • Email: <strong>{{ $companyModel->contact_email ?? $companyModel->email }}</strong> @endif
                        @if(!empty($companyModel->contact_phone ?? $companyModel->phone)) • Phone: <strong>{{ $companyModel->contact_phone ?? $companyModel->phone }}</strong> @endif
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center mt-3 mt-md-0" style="gap: 8px;">
                <span class="badge badge-success px-3 py-2">{{ strtoupper($companyModel->status ?? 'active') }}</span>
                @if(\Illuminate\Support\Facades\Route::has('super-admin.companies.status'))
                    <form method="POST" action="{{ route('super-admin.companies.status', $companyModel->id) }}" class="d-inline-flex align-items-center" style="gap: 6px;">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-control form-control-sm" style="width: auto;">
                            @foreach(['active', 'inactive', 'suspended'] as $st)
                                <option value="{{ $st }}" {{ ($companyModel->status ?? 'active') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm btn-primary">Update Status</button>
                    </form>
                @endif
                <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-secondary">All Companies</a>
                <a href="{{ route('super-admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Dashboard</a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-2">
            <div class="card h-100"><div class="card-body"><div class="small text-muted font-weight-bold">SERVICES</div><h3 class="mb-0 font-weight-bold">{{ $svcList->count() }}</h3></div></div>
        </div>
        <div class="col-md-3 col-6 mb-2">
            <div class="card h-100"><div class="card-body"><div class="small text-muted font-weight-bold">EMPLOYEES</div><h3 class="mb-0 font-weight-bold">{{ $empList->count() }}</h3></div></div>
        </div>
        <div class="col-md-3 col-6 mb-2">
            <div class="card h-100"><div class="card-body"><div class="small text-muted font-weight-bold">CUSTOMERS</div><h3 class="mb-0 font-weight-bold">{{ $custList->count() }}</h3></div></div>
        </div>
        <div class="col-md-3 col-6 mb-2">
            <div class="card h-100"><div class="card-body"><div class="small text-muted font-weight-bold">COMPLAINTS</div><h3 class="mb-0 font-weight-bold">{{ $cmpList->count() }}</h3></div></div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header"><strong>Company Services ({{ $svcList->count() }})</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>#</th><th>Service</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($svcList as $svc)
                                    <tr>
                                        <td>{{ $svc->id }}</td>
                                        <td><strong>{{ $svc->name }}</strong></td>
                                        <td><span class="badge badge-info">{{ ucfirst($svc->status ?? 'active') }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">No services for this company.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header"><strong>Company Employees ({{ $empList->count() }})</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead>
                            <tbody>
                                @forelse($empList as $emp)
                                    <tr>
                                        <td><strong>{{ $emp->name }}</strong></td>
                                        <td>{{ $emp->email }}</td>
                                        <td><span class="badge badge-secondary">{{ $emp->role }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">No employees for this company.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header"><strong>Company Customers ({{ $custList->count() }})</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
                            <tbody>
                                @forelse($custList as $cust)
                                    <tr>
                                        <td><strong>{{ $cust->name }}</strong></td>
                                        <td>{{ $cust->email }}</td>
                                        <td>{{ $cust->phone ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">No customers for this company.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header"><strong>Company Complaints ({{ $cmpList->count() }})</strong></div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>#</th><th>Subject</th><th>Status</th></tr></thead>
                            <tbody>
                                @forelse($cmpList as $cmp)
                                    <tr>
                                        <td>#{{ $cmp->id }}</td>
                                        <td><strong>{{ $cmp->subject ?? ('Complaint #' . $cmp->id) }}</strong></td>
                                        <td><span class="badge badge-warning">{{ strtoupper(str_replace('_', ' ', $cmp->status ?? 'pending')) }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">No complaints for this company.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<style id="cd-emp-soft-tint">
  .right-panel .card,
  .right-panel .panel-card,
  .right-panel .box,
  .right-panel .table-responsive,
  .right-panel .bg-white {
    background-color: #f6f8fb !important;
    border-color: #dbe3ee !important;
  }
  .right-panel .form-control,
  .right-panel .custom-select {
    background-color: #fcfdfe !important;
  }
</style>