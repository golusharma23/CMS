@extends('theme.index')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Users (On-Demand View)</strong>
                <a href="{{ route('super-admin.dashboard') }}" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="text" id="userSearchInput" class="form-control form-control-sm" placeholder="Search name, email or company...">
                    </div>
                    <div class="col-md-3">
                        <select id="userRoleFilter" class="form-control form-control-sm">
                            <option value="">All Roles</option>
                            <option value="super_admin">super_admin</option>
                            <option value="company_admin">company_admin</option>
                            <option value="staff">staff</option>
                            <option value="user">user</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="resetUserFilters" class="btn btn-light btn-sm border">
                            Reset
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0" id="usersTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Company</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $user)
                                <tr data-role="{{ $user->role }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge badge-info">{{ $user->role }}</span></td>
                                    <td>{{ optional($user->company)->name ?? 'Platform / Unassigned' }}</td>
                                    <td>{{ ucfirst($user->status ?? 'active') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('userSearchInput');
    const roleFilter = document.getElementById('userRoleFilter');
    const resetBtn = document.getElementById('resetUserFilters');
    const rows = document.querySelectorAll('#usersTable tbody tr[data-role]');

    function filterUsers() {
        const query = (searchInput.value || '').toLowerCase().trim();
        const role = roleFilter.value;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const rowRole = row.getAttribute('data-role');
            const matchesText = !query || text.includes(query);
            const matchesRole = !role || rowRole === role;
            row.style.display = (matchesText && matchesRole) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterUsers);
    roleFilter.addEventListener('change', filterUsers);

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            searchInput.value = '';
            roleFilter.value = '';
            filterUsers();
        });
    }
});
</script>
@endsection
