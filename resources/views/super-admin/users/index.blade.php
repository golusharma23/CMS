@extends('theme.index')

@section('content')
@php
    $requestedRole = strtolower(trim((string) request('role', '')));
    $roleFilterKey = match ($requestedRole) {
        'employee', 'employees', 'staff' => 'staff',
        'customer', 'customers', 'user' => 'user',
        'company_admin', 'company-admin', 'admin' => 'company_admin',
        'super_admin', 'super-admin' => 'super_admin',
        default => '',
    };

    $userCollection = $users ?? collect();

    $pageTitle = match ($roleFilterKey) {
        'staff' => 'Employees Directory',
        'user' => 'Customers Directory',
        'company_admin' => 'Company Admins Directory',
        'super_admin' => 'Super Admins Directory',
        default => 'All Users Across Companies',
    };

    $totalUsers = $userCollection->count();
    $staffTotal = $userCollection->filter(fn($u) => in_array(strtolower((string) ($u->role ?? '')), ['staff', 'employee', 'employees'], true))->count();
    $customerTotal = $userCollection->filter(fn($u) => in_array(strtolower((string) ($u->role ?? '')), ['user', 'customer', 'customers'], true))->count();
@endphp

<style>
    .cd-users-header {
        background: linear-gradient(125deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
        color: #fff;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 16px;
    }
    .cd-role-tab.is-active {
        background-color: #1d4ed8 !important;
        color: #fff !important;
        border-color: #1d4ed8 !important;
    }
    .cd-user-row {
        cursor: pointer;
    }
    .cd-user-row:hover {
        background-color: #f1f5f9 !important;
    }
</style>

<div class="cd-users-header d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 text-white font-weight-bold" id="cdUsersHeading">{{ $pageTitle }}</h4>
        <div class="small text-light" style="opacity:.9;">Click any user row or name to view profile & account details</div>
    </div>
    <div class="mt-2 mt-md-0">
        <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-light mr-2">
            <i class="fa fa-building mr-1"></i> Companies
        </a>
        <a href="{{ route('super-admin.dashboard') }}" class="btn btn-sm btn-light font-weight-bold">
            <i class="fa fa-arrow-left mr-1"></i> Dashboard
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex flex-wrap align-items-center mb-2 mb-md-0">
            <button type="button" data-role-tab="" class="btn btn-sm btn-outline-secondary mr-2 mb-1 cd-role-tab {{ $roleFilterKey === '' ? 'is-active' : '' }}">
                All ({{ $totalUsers }})
            </button>
            <button type="button" data-role-tab="staff" class="btn btn-sm btn-outline-success mr-2 mb-1 cd-role-tab {{ $roleFilterKey === 'staff' ? 'is-active' : '' }}">
                Employees ({{ $staffTotal }})
            </button>
            <button type="button" data-role-tab="user" class="btn btn-sm btn-outline-dark mr-2 mb-1 cd-role-tab {{ $roleFilterKey === 'user' ? 'is-active' : '' }}">
                Customers ({{ $customerTotal }})
            </button>
        </div>
        <span class="small text-muted" id="cdUsersCountText">Showing records</span>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-5 mb-2 mb-md-0">
                <input type="text" id="cdUserSearch" class="form-control form-control-sm" placeholder="Search name, email, role or company...">
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <select id="cdRoleSelect" class="form-control form-control-sm">
                    <option value="" {{ $roleFilterKey === '' ? 'selected' : '' }}>All Roles</option>
                    <option value="staff" {{ $roleFilterKey === 'staff' ? 'selected' : '' }}>Employees (staff)</option>
                    <option value="user" {{ $roleFilterKey === 'user' ? 'selected' : '' }}>Customers (user)</option>
                    <option value="company_admin" {{ $roleFilterKey === 'company_admin' ? 'selected' : '' }}>Company Admin</option>
                    <option value="super_admin" {{ $roleFilterKey === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" id="cdResetFilters" class="btn btn-light btn-sm border btn-block">Reset</button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0" id="cdUsersTable">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th class="text-right">Profile</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($userCollection as $index => $user)
                        @php
                            $rawRole = strtolower(trim((string) ($user->role ?? '')));
                            $normRole = match ($rawRole) {
                                'employee', 'employees', 'staff' => 'staff',
                                'customer', 'customers', 'user' => 'user',
                                'company_admin', 'company-admin', 'admin' => 'company_admin',
                                'super_admin', 'super-admin' => 'super_admin',
                                default => $rawRole,
                            };
                            $badgeClass = match ($normRole) {
                                'staff' => 'badge-success',
                                'user' => 'badge-dark',
                                'company_admin' => 'badge-primary',
                                'super_admin' => 'badge-info',
                                default => 'badge-secondary',
                            };
                            $compName = optional($user->company)->name ?? (!empty($user->company_id) ? ('Company #' . $user->company_id) : 'Platform / Unassigned');
                            $compUrl = (!empty($user->company_id) && \Illuminate\Support\Facades\Route::has('super-admin.companies.show'))
                                ? route('super-admin.companies.show', $user->company_id)
                                : '';
                            $statusLabel = ucfirst((string) ($user->status ?? 'active'));
                        @endphp
                        <tr class="cd-user-row"
                            data-role="{{ $normRole }}"
                            data-id="{{ $user->id }}"
                            data-name="{{ $user->name }}"
                            data-email="{{ $user->email }}"
                            data-raw-role="{{ $user->role }}"
                            data-company="{{ $compName }}"
                            data-company-url="{{ $compUrl }}"
                            data-status="{{ $statusLabel }}"
                            data-company-id="{{ $user->company_id ?? '' }}"
                            data-phone="{{ $user->phone ?? $user->mobile ?? '' }}"
                            data-employee-id="{{ $user->employee_id ?? '' }}"
                            data-designation="{{ $user->designation ?? '' }}"
                            data-department="{{ $user->department ?? '' }}"
                            data-bio="{{ $user->bio ?? '' }}"
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $user->role }}</span></td>
                            <td onclick="event.stopPropagation();">
                                @if($compUrl !== '')
                                    <a href="{{ $compUrl }}">{{ $compName }}</a>
                                @else
                                    {{ $compName }}
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ strtolower($statusLabel) === 'active' ? 'success' : 'secondary' }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="text-right" onclick="event.stopPropagation();">
                                <button type="button" class="btn btn-sm btn-outline-primary cd-view-user-btn">View Profile</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- User Profile / Details Modal -->
<div class="modal fade" id="cdUserProfileModal" tabindex="-1" role="dialog" aria-labelledby="cdUserProfileLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" id="cdUserProfileLabel">User Profile Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-sm mb-0">
                    <tr>
                        <th style="width:130px;">User ID</th>
                        <td id="mUserId">-</td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td id="mUserName">-</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="mUserEmail">-</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td id="mUserRole">-</td>
                    </tr>
                    <tr>
                        <th>Company</th>
                        <td id="mUserCompany">-</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td id="mUserStatus">-</td>
                    </tr>
                </table>
            </div>
                        <hr class="my-3">
            <form id="cdEditUserForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label class="small font-weight-bold">Name</label>
                        <input type="text" name="name" id="euName" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="small font-weight-bold">Email</label>
                        <input type="email" name="email" id="euEmail" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label class="small font-weight-bold">Company</label>
                        <select name="company_id" id="euCompanyId" class="form-control form-control-sm">
                            <option value="">Unassigned</option>
                            @foreach(($companies ?? []) as $cid => $cname)
                                <option value="{{ $cid }}">{{ $cname }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label class="small font-weight-bold">Role</label>
                        <input type="text" name="role" id="euRole" class="form-control form-control-sm" placeholder="staff / user / company_admin">
                    </div>
                    <div class="form-group col-md-4">
                        <label class="small font-weight-bold">Status</label>
                        <input type="text" name="status" id="euStatus" class="form-control form-control-sm" placeholder="active / inactive">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label class="small font-weight-bold">Employee ID</label>
                        <input type="text" name="employee_id" id="euEmployeeId" class="form-control form-control-sm">
                    </div>
                    <div class="form-group col-md-4">
                        <label class="small font-weight-bold">Designation</label>
                        <input type="text" name="designation" id="euDesignation" class="form-control form-control-sm">
                    </div>
                    <div class="form-group col-md-4">
                        <label class="small font-weight-bold">Department</label>
                        <input type="text" name="department" id="euDepartment" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label class="small font-weight-bold">Phone</label>
                        <input type="text" name="phone" id="euPhone" class="form-control form-control-sm">
                    </div>
                    <div class="form-group col-md-6">
                        <label class="small font-weight-bold">New Password (optional)</label>
                        <input type="password" name="password" id="euPassword" class="form-control form-control-sm" minlength="6">
                    </div>
                </div>
                <div class="form-group mb-2">
                    <label class="small font-weight-bold">Bio / Notes</label>
                    <textarea name="bio" id="euBio" rows="2" class="form-control form-control-sm"></textarea>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <button type="submit" class="btn btn-sm btn-primary font-weight-bold">Save Changes</button>
                </div>
            </form>
            <form id="cdDeleteUserForm" method="POST" action="" class="mt-2" onsubmit="return confirm('Delete this user account?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete User</button>
            </form>
            <div class="modal-footer">
                <a href="#" id="mUserCompanyLink" class="btn btn-sm btn-outline-primary d-none">Open Company</a>
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('cdUserSearch');
    const roleSelect = document.getElementById('cdRoleSelect');
    const resetBtn = document.getElementById('cdResetFilters');
    const tabs = document.querySelectorAll('[data-role-tab]');
    const rows = document.querySelectorAll('#cdUsersTable tbody tr.cd-user-row');
    const countText = document.getElementById('cdUsersCountText');
    const headingEl = document.getElementById('cdUsersHeading');

    const headingsMap = {
        '': 'All Users Across Companies',
        'staff': 'Employees Directory',
        'user': 'Customers Directory',
        'company_admin': 'Company Admins Directory',
        'super_admin': 'Super Admins Directory'
    };

    function applyFilter() {
        const q = searchInput ? (searchInput.value || '').toLowerCase().trim() : '';
        const selectedRole = roleSelect ? roleSelect.value : '';
        let visibleCount = 0;

        rows.forEach(row => {
            const rowRole = (row.getAttribute('data-role') || '').toLowerCase();
            const matchesRole = !selectedRole || rowRole === selectedRole;
            const matchesSearch = !q || row.innerText.toLowerCase().includes(q);
            const show = matchesRole && matchesSearch;
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        tabs.forEach(btn => {
            btn.classList.toggle('is-active', (btn.getAttribute('data-role-tab') || '') === selectedRole);
        });

        if (headingEl && headingsMap[selectedRole]) {
            headingEl.textContent = headingsMap[selectedRole] + ' (' + visibleCount + ')';
        }
        if (countText) {
            countText.textContent = 'Showing ' + visibleCount + ' of ' + rows.length + ' records';
        }
    }

    function openUserModalFromRow(row) {
        const uid = row.getAttribute('data-id') || '';
        const editForm = document.getElementById('cdEditUserForm');
        const delForm  = document.getElementById('cdDeleteUserForm');
        if (editForm && uid) editForm.action = '/super-admin/users/' + encodeURIComponent(uid);
        if (delForm && uid)  delForm.action  = '/super-admin/users/' + encodeURIComponent(uid);
        const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v || ''; };
        setVal('euName', row.getAttribute('data-name'));
        setVal('euEmail', row.getAttribute('data-email'));
        setVal('euCompanyId', row.getAttribute('data-company-id'));
        setVal('euRole', row.getAttribute('data-raw-role'));
        setVal('euStatus', (row.getAttribute('data-status') || '').toLowerCase());
        setVal('euEmployeeId', row.getAttribute('data-employee-id'));
        setVal('euDesignation', row.getAttribute('data-designation'));
        setVal('euDepartment', row.getAttribute('data-department'));
        setVal('euPhone', row.getAttribute('data-phone'));
        setVal('euBio', row.getAttribute('data-bio'));
        setVal('euPassword', '');
        if (!row) return;
        document.getElementById('mUserId').textContent = '#' + (row.getAttribute('data-id') || '');
        document.getElementById('mUserName').textContent = row.getAttribute('data-name') || '-';
        document.getElementById('mUserEmail').textContent = row.getAttribute('data-email') || '-';
        document.getElementById('mUserRole').textContent = row.getAttribute('data-raw-role') || '-';
        document.getElementById('mUserStatus').textContent = row.getAttribute('data-status') || '-';

        const compName = row.getAttribute('data-company') || '-';
        const compUrl = row.getAttribute('data-company-url') || '';
        document.getElementById('mUserCompany').textContent = compName;

        const compLink = document.getElementById('mUserCompanyLink');
        if (compUrl) {
            compLink.href = compUrl;
            compLink.classList.remove('d-none');
        } else {
            compLink.classList.add('d-none');
        }

        if (window.jQuery && typeof window.jQuery.fn.modal === 'function') {
            window.jQuery('#cdUserProfileModal').modal('show');
        }
    }

    tabs.forEach(btn => {
        btn.addEventListener('click', function () {
            if (roleSelect) {
                roleSelect.value = this.getAttribute('data-role-tab') || '';
            }
            applyFilter();
        });
    });

    if (searchInput) searchInput.addEventListener('input', applyFilter);
    if (roleSelect) roleSelect.addEventListener('change', applyFilter);

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (roleSelect) roleSelect.value = '';
            applyFilter();
        });
    }

    rows.forEach(row => {
        row.addEventListener('click', function () {
            openUserModalFromRow(this);
        });
        const viewBtn = row.querySelector('.cd-view-user-btn');
        if (viewBtn) {
            viewBtn.addEventListener('click', function () {
                openUserModalFromRow(row);
            });
        }
    });

    applyFilter();
});
</script>
@endsection
