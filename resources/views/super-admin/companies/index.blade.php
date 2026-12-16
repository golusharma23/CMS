@extends('theme.index')

@section('content')
@php
    $compCollection = $companies ?? collect();
    $totalCount = $compCollection->count();
    $activeCount = $compCollection->where('status', 'active')->count();
    $inactiveCount = $compCollection->where('status', 'inactive')->count();
    $suspendedCount = $compCollection->where('status', 'suspended')->count();
    $hasUsersRoute = \Illuminate\Support\Facades\Route::has('super-admin.users.index');
@endphp

<style>
    .cd-comp-banner {
        background: linear-gradient(125deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
        color: #fff;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 16px;
    }
    .cd-status-pill.active-filter {
        background-color: #1d4ed8 !important;
        color: #fff !important;
        border-color: #1d4ed8 !important;
    }
</style>

<div class="cd-comp-banner d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 text-white font-weight-bold">Companies Directory</h4>
        <div class="small text-light" style="opacity:.9;">Manage tenant companies, active status, and details</div>
    </div>
    <div class="mt-2 mt-md-0">
        @if($hasUsersRoute)
            <a href="{{ route('super-admin.users.index') }}" class="btn btn-sm btn-outline-light mr-2">
                <i class="fa fa-users mr-1"></i> Users
            </a>
        @endif
        <a href="{{ route('super-admin.companies.create') }}" class="btn btn-sm btn-light font-weight-bold">
            <i class="fa fa-plus mr-1"></i> Create Company
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 pl-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row mb-3">
    <div class="col-6 col-md-3">
        <div class="card mb-0">
            <div class="card-body py-3">
                <div class="small text-muted">Total Companies</div>
                <div class="h4 mb-0 font-weight-bold text-primary">{{ $totalCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card mb-0">
            <div class="card-body py-3">
                <div class="small text-muted">Active</div>
                <div class="h4 mb-0 font-weight-bold text-success">{{ $activeCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card mb-0">
            <div class="card-body py-3">
                <div class="small text-muted">Inactive</div>
                <div class="h4 mb-0 font-weight-bold text-secondary">{{ $inactiveCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card mb-0">
            <div class="card-body py-3">
                <div class="small text-muted">Suspended</div>
                <div class="h4 mb-0 font-weight-bold text-danger">{{ $suspendedCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex flex-wrap align-items-center mb-2 mb-md-0">
            <button type="button" data-status="" class="btn btn-sm btn-outline-secondary mr-2 mb-1 cd-status-pill active-filter">
                All ({{ $totalCount }})
            </button>
            <button type="button" data-status="active" class="btn btn-sm btn-outline-success mr-2 mb-1 cd-status-pill">
                Active ({{ $activeCount }})
            </button>
            <button type="button" data-status="inactive" class="btn btn-sm btn-outline-secondary mr-2 mb-1 cd-status-pill">
                Inactive ({{ $inactiveCount }})
            </button>
            <button type="button" data-status="suspended" class="btn btn-sm btn-outline-danger mr-2 mb-1 cd-status-pill">
                Suspended ({{ $suspendedCount }})
            </button>
        </div>
        <span class="small text-muted" id="companyVisibleCount">Showing {{ $totalCount }} of {{ $totalCount }}</span>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-5">
                <input type="text" id="companySearchInput" class="form-control form-control-sm"
                       placeholder="Search company name, code or email...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0" id="companiesTable">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Company</th>
                        <th>Code</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th style="width: 245px;">Change Status</th>
                        <th class="text-right" style="width: 90px;">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($compCollection as $index => $company)
                        @php
                            $statusVal = strtolower((string) ($company->status ?? 'active'));
                            $badgeClass = match($statusVal) {
                                'active' => 'badge-success',
                                'suspended' => 'badge-danger',
                                default => 'badge-secondary',
                            };
                        @endphp
                        <tr class="company-row" data-status="{{ $statusVal }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <a href="{{ route('super-admin.companies.show', $company->id) }}">
                                    <strong>{{ $company->name }}</strong>
                                </a>
                            </td>
                            <td>{{ $company->company_code ?? $company->code ?? '-' }}</td>
                            <td>
                                <div>{{ $company->contact_email ?? $company->email ?? '-' }}</div>
                                <small class="text-muted">{{ $company->contact_phone ?? $company->phone ?? $company->mobile ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $badgeClass }}">{{ ucfirst($statusVal) }}</span>
                            </td>
                            <td>
                                <form action="{{ route('super-admin.companies.status', $company->id) }}" method="POST" class="d-flex">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-control form-control-sm mr-2">
                                        <option value="active" {{ $statusVal === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $statusVal === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ $statusVal === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                    <button type="submit" class="btn btn-dark btn-sm">Update</button>
                                </form>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('super-admin.companies.show', $company->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No companies created yet. Click <strong>Create Company</strong> to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('companySearchInput');
    const pills = document.querySelectorAll('.cd-status-pill');
    const rows = document.querySelectorAll('#companiesTable tbody tr.company-row');
    const countLabel = document.getElementById('companyVisibleCount');
    let activeStatus = '';

    function applyFilters() {
        const query = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';
        let shown = 0;

        rows.forEach(row => {
            const matchesText = !query || row.innerText.toLowerCase().includes(query);
            const matchesStatus = !activeStatus || row.getAttribute('data-status') === activeStatus;
            const show = matchesText && matchesStatus;
            row.style.display = show ? '' : 'none';
            if (show) shown++;
        });

        pills.forEach(btn => {
            btn.classList.toggle('active-filter', (btn.getAttribute('data-status') || '') === activeStatus);
        });

        if (countLabel) {
            countLabel.textContent = 'Showing ' + shown + ' of ' + rows.length;
        }
    }

    pills.forEach(btn => {
        btn.addEventListener('click', function () {
            activeStatus = this.getAttribute('data-status') || '';
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
});
</script>
@endsection