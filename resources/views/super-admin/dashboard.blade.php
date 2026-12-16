@extends('theme.index')

@section('content')
@php
    $compList = $companies ?? collect();
    $recentCmpList = isset($details['complaints']) ? $details['complaints']->take(5) : collect();
    $activeCompCount = $compList->where('status', 'active')->count();
    $inactiveOrSuspendedCount = $compList->whereIn('status', ['inactive', 'suspended'])->count();
    $hasUsersRoute = \Illuminate\Support\Facades\Route::has('super-admin.users.index');
    $employeesUrl = $hasUsersRoute ? route('super-admin.users.index', ['role' => 'employee']) : route('super-admin.companies.index');
    $customersUrl = $hasUsersRoute ? route('super-admin.users.index', ['role' => 'customer']) : route('super-admin.companies.index');
    $usersUrl = $hasUsersRoute ? route('super-admin.users.index') : route('super-admin.companies.index');
    $profileUrl = \Illuminate\Support\Facades\Route::has('super-admin.profile.edit') ? route('super-admin.profile.edit') : route('super-admin.dashboard');
@endphp

<style>
    .cd-hero-bar {
        background: linear-gradient(125deg, #0f172a 0%, #1e3a8a 58%, #2563eb 100%);
        color: #fff;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 16px;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .12);
    }
    .cd-stat-card {
        display: block;
        text-decoration: none !important;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 15px 16px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }
    .cd-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(37, 99, 235, .12);
        border-color: #93c5fd;
    }
    .cd-stat-title {
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #64748b;
        margin-bottom: 6px;
    }
    .cd-stat-value {
        font-size: 26px;
        font-weight: 700;
        line-height: 1.1;
    }
    .cd-table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #475569;
        background-color: #f8fafc;
        border-top: none !important;
    }
    .cd-row-link {
        cursor: pointer;
        transition: background-color .14s ease;
    }
    .cd-row-link:hover {
        background-color: #f1f5f9 !important;
    }
    .cd-logo-box {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        padding: 12px;
    }
</style>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="cd-hero-bar d-flex flex-wrap justify-content-between align-items-center">
    <div class="d-flex align-items-center mb-2 mb-md-0">
        @if(!empty($platformLogo))
            <img src="{{ asset('storage/' . $platformLogo) }}" alt="CoreDesk"
                 class="rounded bg-white p-1 mr-3" style="width: 46px; height: 46px; object-fit: contain;">
        @endif
        <div>
            <h4 class="mb-1 text-white font-weight-bold">CoreDesk Super Admin</h4>
            <div class="small text-light" style="opacity:.92;">Companies, team members, customers, and platform controls</div>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-center">
        <a href="{{ route('super-admin.companies.create') }}" class="btn btn-sm btn-light font-weight-bold mr-2 mb-1 mb-md-0">
            <i class="fa fa-plus mr-1"></i> Create Company
        </a>
        <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-light mr-2 mb-1 mb-md-0">
            <i class="fa fa-building mr-1"></i> Companies
        </a>
        <a href="{{ $usersUrl }}" class="btn btn-sm btn-outline-light mb-1 mb-md-0">
            <i class="fa fa-users mr-1"></i> Users
        </a>
    </div>
</div>

<div class="alert {{ $inactiveOrSuspendedCount > 0 ? 'alert-warning' : 'alert-light border' }} d-flex flex-wrap justify-content-between align-items-center py-2 px-3 mb-3" style="border-radius: 8px;">
    <div class="small">
        @if($inactiveOrSuspendedCount > 0)
            <i class="fa fa-exclamation-triangle mr-1"></i>
            <strong>{{ $inactiveOrSuspendedCount }}</strong> company/companies inactive or suspended.
        @else
            <i class="fa fa-check-circle text-success mr-1"></i>
            All <strong>{{ $activeCompCount }}</strong> registered companies are active.
        @endif
    </div>
    <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm {{ $inactiveOrSuspendedCount > 0 ? 'btn-warning font-weight-bold' : 'btn-outline-secondary' }}">
        Manage Status
    </a>
</div>

<div class="row">
    <div class="col-6 col-md-2">
        <a href="{{ route('super-admin.companies.index') }}" class="cd-stat-card">
            <div class="cd-stat-title">Companies</div>
            <div class="cd-stat-value text-primary">{{ $counts['companies'] ?? 0 }}</div>
        </a>
    </div>
    <div class="col-6 col-md-2">
        <a href="{{ route('super-admin.companies.index') }}" class="cd-stat-card">
            <div class="cd-stat-title">Services</div>
            <div class="cd-stat-value text-info">{{ $counts['services'] ?? 0 }}</div>
        </a>
    </div>
    <div class="col-6 col-md-2">
        <a href="{{ $employeesUrl }}" class="cd-stat-card">
            <div class="cd-stat-title">Employees</div>
            <div class="cd-stat-value text-success">{{ $counts['employees'] ?? 0 }}</div>
        </a>
    </div>
    <div class="col-6 col-md-2">
        <a href="{{ $customersUrl }}" class="cd-stat-card">
            <div class="cd-stat-title">Customers</div>
            <div class="cd-stat-value text-dark">{{ $counts['customers'] ?? 0 }}</div>
        </a>
    </div>
    <div class="col-12 col-md-4">
        <a href="#recent-complaints" class="cd-stat-card">
            <div class="cd-stat-title">Complaints</div>
            <div class="cd-stat-value text-warning">{{ $counts['complaints'] ?? 0 }}</div>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Recent Companies</strong>
                <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover cd-table mb-0">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Code</th>
                                <th>Status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($compList->take(5) as $comp)
                                @php $showUrl = route('super-admin.companies.show', $comp->id); @endphp
                                <tr class="cd-row-link" onclick="window.location='{{ $showUrl }}'">
                                    <td><strong>{{ $comp->name }}</strong></td>
                                    <td>{{ $comp->company_code ?? ('#' . $comp->id) }}</td>
                                    <td>
                                        <span class="badge badge-{{ ($comp->status ?? 'active') === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($comp->status ?? 'active') }}
                                        </span>
                                    </td>
                                    <td class="text-right" onclick="event.stopPropagation();">
                                        <a href="{{ $showUrl }}" class="btn btn-sm btn-outline-primary">Inspect & Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No companies created yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card" id="recent-complaints">
            <div class="card-header">
                <strong>Recent Complaints</strong>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover cd-table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCmpList as $cmp)
                                <tr>
                                    <td>{{ $cmp->id }}</td>
                                    <td>{{ $cmp->subject }}</td>
                                    <td><span class="badge badge-info">{{ strtoupper(str_replace('_', ' ', $cmp->status ?? 'pending')) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">No recent complaints.</td></tr>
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
                <strong>Quick Controls</strong>
            </div>
            <div class="card-body">
                <a href="{{ route('super-admin.companies.create') }}" class="btn btn-primary btn-sm btn-block text-left mb-2">
                    <i class="fa fa-plus mr-1"></i> Create Company
                </a>
                <a href="{{ route('super-admin.companies.index') }}" class="btn btn-outline-primary btn-sm btn-block text-left mb-2">
                    <i class="fa fa-building mr-1"></i> Companies & Status
                </a>
                <a href="{{ $employeesUrl }}" class="btn btn-outline-success btn-sm btn-block text-left mb-2">
                    <i class="fa fa-wrench mr-1"></i> Employees ({{ $counts['employees'] ?? 0 }})
                </a>
                <a href="{{ $customersUrl }}" class="btn btn-outline-dark btn-sm btn-block text-left mb-2">
                    <i class="fa fa-user-plus mr-1"></i> Customers ({{ $counts['customers'] ?? 0 }})
                </a>
                <a href="{{ $profileUrl }}" class="btn btn-outline-info btn-sm btn-block text-left mb-3">
                    <i class="fa fa-id-card mr-1"></i> CoreDesk Branding & Profile
                </a>

                <div class="cd-logo-box">
                    <div class="small font-weight-bold text-dark mb-1">CoreDesk Platform Logo</div>
                    <div class="small text-muted mb-2">Public CoreDesk brand logo; client companies keep their own company details.</div>
                    <form method="POST" action="{{ route('super-admin.platform-logo.update') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="cms_logo" accept="image/*" class="form-control-file form-control-sm mb-2" required>
                        <button type="submit" class="btn btn-sm btn-secondary btn-block">Save Platform Logo</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection