@extends('theme.index')

@section('content')
@php
    $user = auth()->user();
    $companyId = $company->id ?? ($user->company_id ?? null);

    if (isset($services)) {
        $servicesCount = $services->count();
    } elseif (\Illuminate\Support\Facades\Schema::hasTable('services')) {
        $servicesCount = $companyId
            ? \App\Models\Service::where('company_id', $companyId)->count()
            : \App\Models\Service::count();
    } else {
        $servicesCount = 0;
    }

    if (isset($technicians)) {
        $employeesCount = $technicians->count();
    } elseif (\Illuminate\Support\Facades\Schema::hasTable('users')) {
        $employeesCount = $companyId
            ? \App\Models\User::where('company_id', $companyId)->whereIn('role', ['staff', 'technician'])->count()
            : \App\Models\User::whereIn('role', ['staff', 'technician'])->count();
    } else {
        $employeesCount = 0;
    }

    if (\Illuminate\Support\Facades\Schema::hasTable('users')) {
        $customersCount = $companyId
            ? \App\Models\User::where('company_id', $companyId)->where('role', 'user')->count()
            : \App\Models\User::where('role', 'user')->count();
    } else {
        $customersCount = 0;
    }

    if (isset($complaints)) {
        $complaintsCount = $complaints->count();
        $recentComplaints = $complaints->take(6);
    } elseif (\Illuminate\Support\Facades\Schema::hasTable('complaints')) {
        $complaintsCount = $companyId
            ? \App\Models\Complaint::where('company_id', $companyId)->count()
            : \App\Models\Complaint::count();
        $recentComplaints = $companyId
            ? \App\Models\Complaint::where('company_id', $companyId)->latest()->take(6)->get()
            : \App\Models\Complaint::latest()->take(6)->get();
    } else {
        $complaintsCount = 0;
        $recentComplaints = collect();
    }

    $compLogoRaw = $company->logo ?? ($company->logo_path ?? null);
    $compLogoUrl = null;
    if (!empty($compLogoRaw)) {
        $compLogoUrl = \Illuminate\Support\Str::startsWith($compLogoRaw, ['http://', 'https://'])
            ? $compLogoRaw
            : asset('storage/' . ltrim($compLogoRaw, '/'));
    }
@endphp

<div class="card mb-3" style="background: linear-gradient(120deg, #0f172a 0%, #0f766e 55%, #0284c7 100%); color: #fff;">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center">
            @if($compLogoUrl)
                <img src="{{ $compLogoUrl }}" alt="{{ $company->name ?? 'Company' }}"
                     class="rounded bg-white p-1 mr-3" style="width: 48px; height: 48px; object-fit: contain;">
            @endif
            <div>
                <h4 class="mb-0 text-white font-weight-bold">{{ $company->name ?? 'Company Workspace' }}</h4>
                <small class="text-light" style="opacity:.9;">
                    Admin: {{ $user->name ?? 'Company Admin' }} • Isolated Company Operations
                </small>
            </div>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('company-admin.complaints.index') }}" class="btn btn-sm btn-light font-weight-bold mr-1">
                <i class="fa fa-exclamation-circle"></i> Complaints
            </a>
            <a href="{{ route('company-admin.profile.edit') }}" class="btn btn-sm btn-outline-light font-weight-bold">
                <i class="fa fa-id-card"></i> Profile & Logo
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="stat-widget-five">
                    <div class="stat-icon dib flat-color-1"><i class="pe-7f-config"></i></div>
                    <div class="stat-content">
                        <div class="text-left dib">
                            <div class="stat-text">{{ $servicesCount }}</div>
                            <div class="stat-heading">Services</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="stat-widget-five">
                    <div class="stat-icon dib flat-color-2"><i class="pe-7f-users"></i></div>
                    <div class="stat-content">
                        <div class="text-left dib">
                            <div class="stat-text">{{ $employeesCount }}</div>
                            <div class="stat-heading">Employees</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="stat-widget-five">
                    <div class="stat-icon dib flat-color-4"><i class="pe-7f-user"></i></div>
                    <div class="stat-content">
                        <div class="text-left dib">
                            <div class="stat-text">{{ $customersCount }}</div>
                            <div class="stat-heading">Customers</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="stat-widget-five">
                    <div class="stat-icon dib flat-color-3"><i class="pe-7f-tools"></i></div>
                    <div class="stat-content">
                        <div class="text-left dib">
                            <div class="stat-text">{{ $complaintsCount }}</div>
                            <div class="stat-heading">Complaints</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Recent Complaints</strong>
                <a href="{{ route('company-admin.complaints.index') }}" class="small">Manage All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentComplaints as $cmp)
                                <tr>
                                    <td>{{ $cmp->id }}</td>
                                    <td>
                                        <strong>{{ $cmp->subject ?? ('Complaint #' . $cmp->id) }}</strong>
                                        @if(!empty($cmp->description))
                                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($cmp->description, 90) }}</div>
                                        @endif
                                    </td>
                                    <td><span class="badge badge-info">{{ strtoupper(str_replace('_', ' ', $cmp->status ?? 'pending')) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">No complaints yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <strong>Quick Actions</strong>
            </div>
            <div class="card-body">
                <a href="{{ route('company-admin.services.index') }}" class="btn btn-outline-primary btn-sm btn-block text-left mb-2">
                    <i class="fa fa-cogs mr-1"></i> Services ({{ $servicesCount }})
                </a>
                <a href="{{ route('company-admin.employees.index') }}" class="btn btn-outline-success btn-sm btn-block text-left mb-2">
                    <i class="fa fa-wrench mr-1"></i> Employees ({{ $employeesCount }})
                </a>
                <a href="{{ route('company-admin.customers.index') }}" class="btn btn-outline-dark btn-sm btn-block text-left mb-2">
                    <i class="fa fa-user-plus mr-1"></i> Customers ({{ $customersCount }})
                </a>
                <a href="{{ route('company-admin.profile.edit') }}" class="btn btn-outline-info btn-sm btn-block text-left">
                    <i class="fa fa-id-card mr-1"></i> Company & My Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection