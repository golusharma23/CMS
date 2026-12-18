@extends('theme.index')

@section('content')
@php
    $list = $companies ?? collect();
    $totalCount = $list->count();
    $activeCount = $list->where('status', 'active')->count();
    $inactiveCount = $list->where('status', 'inactive')->count();
    $suspendedCount = $list->where('status', 'suspended')->count();
@endphp

<style>
    .cd-comp-hero {
        background: linear-gradient(120deg, #0f172a 0%, #1d4ed8 60%, #0284c7 100%);
        color: #ffffff;
        border-radius: 14px;
        padding: 18px 22px;
        margin-bottom: 16px;
        box-shadow: 0 12px 26px -14px rgba(15, 23, 42, 0.35);
    }
    .cd-comp-stat {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #2563eb;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
        box-shadow: 0 6px 16px -10px rgba(15, 23, 42, 0.14);
    }
    .cd-comp-stat.is-active { border-left-color: #10b981; }
    .cd-comp-stat.is-inactive { border-left-color: #f59e0b; }
    .cd-comp-stat.is-suspended { border-left-color: #e11d48; }
    .cd-comp-stat-label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 4px;
    }
    .cd-comp-stat-num {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }
    .cd-comp-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 10px 24px -14px rgba(15, 23, 42, 0.18);
        overflow: hidden;
    }
    .cd-comp-table th {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #334155;
        background: #f8fafc;
        white-space: nowrap;
    }
    .cd-comp-table td {
        font-size: 14.5px;
        color: #0f172a;
        vertical-align: middle !important;
    }
</style>

<div class="cd-comp-hero d-flex flex-wrap justify-content-between align-items-center">
    <div class="mb-2 mb-md-0">
        <span class="badge badge-light text-primary font-weight-bold mb-2 px-2 py-1">TENANT DIRECTORY</span>
        <h3 class="mb-1 text-white font-weight-bold" style="font-size: 22px;">Companies & Access Status</h3>
        <div class="small text-light" style="opacity: 0.92; font-size: 14px;">
            Manage onboarded companies, filter by status, update access state, or open company details
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
        <a href="{{ route('super-admin.companies.create') }}" class="btn btn-light font-weight-bold btn-sm px-3 py-2">
            <i class="fa fa-plus mr-1"></i> Create Company
        </a>
        <a href="{{ route('super-admin.dashboard') }}" class="btn btn-outline-light font-weight-bold btn-sm px-3 py-2">
            Dashboard
        </a>
    </div>
</div>

<div class="row">
    <div class="col-6 col-xl-3">
        <div class="cd-comp-stat">
            <div class="cd-comp-stat-label">Total Companies</div>
            <div class="cd-comp-stat-num text-primary">{{ $totalCount }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="cd-comp-stat is-active">
            <div class="cd-comp-stat-label">Active</div>
            <div class="cd-comp-stat-num text-success">{{ $activeCount }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="cd-comp-stat is-inactive">
            <div class="cd-comp-stat-label">Inactive</div>
            <div class="cd-comp-stat-num text-warning">{{ $inactiveCount }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="cd-comp-stat is-suspended">
            <div class="cd-comp-stat-label">Suspended</div>
            <div class="cd-comp-stat-num text-danger">{{ $suspendedCount }}</div>
        </div>
    </div>
</div>

<div class="cd-comp-card">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center" style="gap: 10px;">
        <div class="btn-group btn-group-sm flex-wrap" role="group" aria-label="Status Filter">
            <button type="button" class="btn btn-primary font-weight-bold cd-filter-btn" data-filter="all">
                All ({{ $totalCount }})
            </button>
            <button type="button" class="btn btn-outline-success font-weight-bold cd-filter-btn" data-filter="active">
                Active ({{ $activeCount }})
            </button>
            <button type="button" class="btn btn-outline-warning font-weight-bold cd-filter-btn" data-filter="inactive">
                Inactive ({{ $inactiveCount }})
            </button>
            <button type="button" class="btn btn-outline-danger font-weight-bold cd-filter-btn" data-filter="suspended">
                Suspended ({{ $suspendedCount }})
            </button>
        </div>
        <div class="small text-muted font-weight-bold" id="cdShowingCount">
            Showing {{ $totalCount }} companies
        </div>
    </div>

    <div class="p-3">
        <div class="row mb-3 align-items-center">
            <div class="col-md-7 mb-2 mb-md-0">
                <input type="text" id="companySearchInput" class="form-control"
                       placeholder="Search company name, code, email or phone...">
            </div>
            <div class="col-md-5 text-md-right">
                <button type="button" id="resetCompanyFilters" class="btn btn-outline-secondary btn-sm px-4">
                    Reset
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0 cd-comp-table" id="companiesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Company</th>
                        <th>Code</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th style="min-width: 225px;">Change Status</th>
                        <th class="text-right">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($list as $index => $company)
                        @php
                            $st = strtolower((string) ($company->status ?? 'active'));
                            $badgeClass = match($st) {
                                'active' => 'badge-success',
                                'suspended' => 'badge-danger',
                                default => 'badge-secondary',
                            };
                        @endphp
                        <tr class="cd-company-row" data-status="{{ $st }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <a href="{{ route('super-admin.companies.show', $company->id) }}" class="text-dark">
                                    <strong>{{ $company->name }}</strong>
                                </a>
                            </td>
                            <td>
                                <span class="text-danger font-weight-bold">
                                    {{ $company->company_code ?? $company->code ?? ('#' . $company->id) }}
                                </span>
                            </td>
                            <td>
                                <div>{{ $company->contact_email ?? $company->email ?? '-' }}</div>
                                <div class="small text-muted">{{ $company->contact_phone ?? $company->phone ?? $company->mobile ?? '-' }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $badgeClass }} px-2 py-1">{{ ucfirst($st) }}</span>
                            </td>
                            <td>
                                <form action="{{ route('super-admin.companies.status', $company->id) }}" method="POST" class="d-flex align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-control form-control-sm mr-2">
                                        <option value="active" {{ $st === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $st === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ $st === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                    <button type="submit" class="btn btn-dark btn-sm font-weight-bold">Update</button>
                                </form>
                            </td>
                            <td class="text-right">
                                <a href="{{ route('super-admin.companies.show', $company->id) }}" class="btn btn-outline-primary btn-sm font-weight-bold">
                                    View
                                </a>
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
    const resetBtn = document.getElementById('resetCompanyFilters');
    const filterBtns = document.querySelectorAll('.cd-filter-btn');
    const rows = document.querySelectorAll('#companiesTable tbody tr.cd-company-row');
    const countLabel = document.getElementById('cdShowingCount');
    let currentFilter = 'all';

    function applyFilters() {
        const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
        let visible = 0;

        rows.forEach(row => {
            const rowStatus = (row.getAttribute('data-status') || '').toLowerCase();
            const matchesStatus = currentFilter === 'all' || rowStatus === currentFilter;
            const matchesText = !q || row.innerText.toLowerCase().includes(q);
            const show = matchesStatus && matchesText;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (countLabel) {
            countLabel.textContent = 'Showing ' + visible + ' companies';
        }
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            currentFilter = this.getAttribute('data-filter') || 'all';
            filterBtns.forEach(b => {
                b.classList.remove('btn-primary', 'active');
                if (!b.className.includes('btn-outline-')) {
                    b.classList.add('btn-outline-primary');
                }
            });
            this.classList.remove('btn-outline-primary', 'btn-outline-success', 'btn-outline-warning', 'btn-outline-danger');
            this.classList.add('btn-primary', 'active');
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            currentFilter = 'all';
            filterBtns.forEach(b => {
                b.classList.remove('active', 'btn-primary');
                const f = b.getAttribute('data-filter');
                if (f === 'all') {
                    b.classList.add('btn-primary', 'active');
                } else if (f === 'active') {
                    b.classList.add('btn-outline-success');
                } else if (f === 'inactive') {
                    b.classList.add('btn-outline-warning');
                } else if (f === 'suspended') {
                    b.classList.add('btn-outline-danger');
                }
            });
            applyFilters();
        });
    }
});
</script>
@endsection