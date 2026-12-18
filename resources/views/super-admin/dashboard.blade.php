@extends('theme.index')

@section('content')
@php
    $compList = $companies ?? collect();
    $recentCmpList = isset($details['complaints']) ? $details['complaints']->take(5) : collect();
    $activeCompCount = $compList->where('status', 'active')->count();
    $inactiveCompCount = $compList->where('status', 'inactive')->count();
    $suspendedCompCount = $compList->where('status', 'suspended')->count();
    $inactiveOrSuspendedCount = $inactiveCompCount + $suspendedCompCount;

    $hasUsersRoute = \Illuminate\Support\Facades\Route::has('super-admin.users.index');
    $employeesUrl = $hasUsersRoute ? route('super-admin.users.index', ['role' => 'employee']) : route('super-admin.companies.index');
    $customersUrl = $hasUsersRoute ? route('super-admin.users.index', ['role' => 'customer']) : route('super-admin.companies.index');
    $usersUrl = $hasUsersRoute ? route('super-admin.users.index') : route('super-admin.companies.index');
    $profileUrl = \Illuminate\Support\Facades\Route::has('super-admin.profile.edit') ? route('super-admin.profile.edit') : route('super-admin.dashboard');
    $hasLogoRoute = \Illuminate\Support\Facades\Route::has('super-admin.platform-logo.update');
@endphp

<style>
    .cd-sa-canvas {
        background: #dde4f0;
        border-radius: 14px;
        padding: 4px;
    }
    .cd-sa-hero {
        background: linear-gradient(120deg, #0f172a 0%, #1d4ed8 60%, #0284c7 100%);
        color: #ffffff;
        border-radius: 14px;
        padding: 20px 24px;
        margin-bottom: 10px;
        box-shadow: 0 12px 26px -14px rgba(15, 23, 42, 0.35);
    }
    .cd-sa-kpi {
        display: block;
        text-decoration: none !important;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #2563eb;
        border-radius: 12px;
        padding: 15px 16px;
        margin-bottom: 10px;
        box-shadow: 0 6px 16px -10px rgba(15, 23, 42, 0.14);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .cd-sa-kpi:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 22px -12px rgba(15, 23, 42, 0.2);
    }
    .cd-sa-kpi.is-services { border-left-color: #0284c7; }
    .cd-sa-kpi.is-employees { border-left-color: #10b981; }
    .cd-sa-kpi.is-customers { border-left-color: #6366f1; }
    .cd-sa-kpi.is-complaints { border-left-color: #f59e0b; }
    .cd-sa-kpi-label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 4px;
    }
    .cd-sa-kpi-num {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }
    .cd-sa-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 10px;
        box-shadow: 0 8px 20px -14px rgba(15, 23, 42, 0.16);
        overflow: hidden;
    }
    .cd-sa-card-head {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 18px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }
    .cd-sa-table th {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: #475569;
        background: #f8fafc;
    }
    .cd-sa-table td {
        font-size: 14.5px;
        color: #0f172a;
        vertical-align: middle !important;
    }
    .cd-row-click { cursor: pointer; }
</style>

<div class="cd-sa-canvas">
    <div class="cd-sa-hero d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center mb-2 mb-md-0">
            @if(!empty($platformLogo))
                <img src="{{ asset('storage/' . $platformLogo) }}" alt="CoreDesk"
                     class="rounded bg-white p-1 mr-3" style="width: 46px; height: 46px; object-fit: contain;">
            @endif
            <div>
                <div class="small font-weight-bold text-uppercase" style="letter-spacing: .06em; color: #bae6fd;">
                    COREDESK CONTROL CENTER
                </div>
                <h3 class="mb-0 text-white font-weight-bold" style="font-size: 23px;">Super Admin Overview</h3>
                <div class="small text-light" style="opacity: .92; font-size: 14px;">
                    {{ $activeCompCount }} of {{ $compList->count() }} companies active on platform
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <a href="{{ route('super-admin.companies.create') }}" class="btn btn-sm btn-light font-weight-bold px-3 py-2">
                <i class="fa fa-plus mr-1"></i> Create Company
            </a>
            <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-light font-weight-bold px-3 py-2">
                Companies
            </a>
            <a href="{{ $usersUrl }}" class="btn btn-sm btn-outline-light font-weight-bold px-3 py-2">
                Users
            </a>
        </div>
    </div>

    <div class="alert {{ $inactiveOrSuspendedCount > 0 ? 'alert-warning' : 'alert-white bg-white border' }} d-flex flex-wrap justify-content-between align-items-center py-2 px-3 mb-3 rounded">
        <div style="font-size: 14px; color: #0f172a;">
            @if($inactiveOrSuspendedCount > 0)
                <i class="fa fa-exclamation-triangle text-warning mr-1"></i>
                <strong>{{ $inactiveOrSuspendedCount }}</strong> company/companies inactive or suspended.
            @else
                <i class="fa fa-check-circle text-success mr-1"></i>
                All <strong>{{ $activeCompCount }}</strong> registered companies are active.
            @endif
        </div>
        <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm {{ $inactiveOrSuspendedCount > 0 ? 'btn-warning font-weight-bold' : 'btn-outline-primary font-weight-bold' }}">
            Manage Status
        </a>
    </div>

    <div class="row">
        <div class="col-6 col-md-2">
            <a href="{{ route('super-admin.companies.index') }}" class="cd-sa-kpi">
                <div class="cd-sa-kpi-label">Companies</div>
                <div class="cd-sa-kpi-num text-primary">{{ $counts['companies'] ?? 0 }}</div>
            </a>
        </div>
        <div class="col-6 col-md-2">
            <a href="{{ route('super-admin.companies.index') }}" class="cd-sa-kpi is-services">
                <div class="cd-sa-kpi-label">Services</div>
                <div class="cd-sa-kpi-num text-info">{{ $counts['services'] ?? 0 }}</div>
            </a>
        </div>
        <div class="col-6 col-md-2">
            <a href="{{ $employeesUrl }}" class="cd-sa-kpi is-employees">
                <div class="cd-sa-kpi-label">Employees</div>
                <div class="cd-sa-kpi-num text-success">{{ $counts['employees'] ?? 0 }}</div>
            </a>
        </div>
        <div class="col-6 col-md-2">
            <a href="{{ $customersUrl }}" class="cd-sa-kpi is-customers">
                <div class="cd-sa-kpi-label">Customers</div>
                <div class="cd-sa-kpi-num text-dark">{{ $counts['customers'] ?? 0 }}</div>
            </a>
        </div>
        <div class="col-12 col-md-4">
            <a href="#recent-complaints" class="cd-sa-kpi is-complaints">
                <div class="cd-sa-kpi-label">Complaints</div>
                <div class="cd-sa-kpi-num text-warning">{{ $counts['complaints'] ?? 0 }}</div>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="cd-sa-card">
                <div class="cd-sa-card-head d-flex justify-content-between align-items-center">
                    <span>Recent Companies</span>
                    <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-primary font-weight-bold">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 cd-sa-table">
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
                                <tr class="cd-row-click" onclick="window.location='{{ $showUrl }}'">
                                    <td><strong>{{ $comp->name }}</strong></td>
                                    <td><span class="text-danger font-weight-bold">{{ $comp->company_code ?? ('#' . $comp->id) }}</span></td>
                                    <td>
                                        <span class="badge badge-{{ ($comp->status ?? 'active') === 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($comp->status ?? 'active') }}
                                        </span>
                                    </td>
                                    <td class="text-right" onclick="event.stopPropagation();">
                                        <a href="{{ $showUrl }}" class="btn btn-sm btn-outline-dark font-weight-bold">Open</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No companies created yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Middle Editable Quick Controls & Branding Strip --}}
            <div class="cd-sa-card" id="sa_cms_logo">
                <div class="cd-sa-card-head d-flex justify-content-between align-items-center">
                    <span>Editable Platform Controls & Logo</span>
                    <a href="{{ $profileUrl }}" class="btn btn-sm btn-outline-info font-weight-bold">Edit Profile</a>
                </div>
                <div class="p-3">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="font-weight-bold mb-2" style="font-size: 14px;">Quick Status & Onboarding</div>
                            <div class="d-flex flex-wrap" style="gap: 8px;">
                                <a href="{{ route('super-admin.companies.create') }}" class="btn btn-sm btn-primary font-weight-bold">
                                    <i class="fa fa-plus mr-1"></i> New Company
                                </a>
                                <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-primary font-weight-bold">
                                    Change Company Status
                                </a>
                                <a href="{{ $usersUrl }}" class="btn btn-sm btn-outline-dark font-weight-bold">
                                    Manage Users
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if($hasLogoRoute)
                                <form method="POST" action="{{ route('super-admin.platform-logo.update') }}" enctype="multipart/form-data">
                                    @csrf
                                    <label class="small font-weight-bold text-muted mb-1 d-block">Update Platform Logo</label>
                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                        <input type="file" name="cms_logo" accept="image/*" class="form-control-file form-control-sm" required>
                                        <button type="submit" class="btn btn-sm btn-dark font-weight-bold">Save</button>
                                    </div>
                                </form>
                            @else
                                <div class="small text-muted">
                                    Use <strong>Edit Profile</strong> or <strong>Companies</strong> to update account and company details.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="cd-sa-card" id="recent-complaints">
                <div class="cd-sa-card-head">
                    <span>Recent Complaints</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 cd-sa-table">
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

        <div class="col-lg-4">
            <div class="cd-sa-card">
                <div class="cd-sa-card-head">
                    <span>Role & Directory Shortcuts</span>
                </div>
                <div class="p-3">
                    <a href="{{ route('super-admin.companies.create') }}" class="btn btn-primary btn-block text-left font-weight-bold mb-2">
                        + Onboard New Company
                    </a>
                    <a href="{{ $employeesUrl }}" class="btn btn-outline-success btn-block text-left font-weight-bold mb-2">
                        Employees Directory ({{ $counts['employees'] ?? 0 }})
                    </a>
                    <a href="{{ $customersUrl }}" class="btn btn-outline-dark btn-block text-left font-weight-bold mb-2">
                        Customers Directory ({{ $counts['customers'] ?? 0 }})
                    </a>
                    <a href="{{ $profileUrl }}" class="btn btn-outline-secondary btn-block text-left font-weight-bold">
                        Super Admin Profile & Branding
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection