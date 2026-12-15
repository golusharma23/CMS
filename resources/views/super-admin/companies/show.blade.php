@extends('theme.index')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Company Details: {{ $company->name }}</strong>
                <div>
                    <a href="{{ route('super-admin.users.index') }}" class="btn btn-info btn-sm mr-1">
                        <i class="fa fa-users"></i> Users
                    </a>
                    <a href="{{ route('super-admin.companies.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Back to Companies
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3">Company Info</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 180px;">Name</th>
                                <td>{{ $company->name }}</td>
                            </tr>
                            <tr>
                                <th>Code</th>
                                <td>{{ $company->company_code ?? $company->code ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $company->contact_email ?? $company->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $company->contact_phone ?? $company->phone ?? $company->mobile ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @php
                                        $badgeClass = match($company->status) {
                                            'active' => 'badge-success',
                                            'suspended' => 'badge-danger',
                                            default => 'badge-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($company->status) }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h5 class="mb-3">Assigned Company Admin</h5>
                        @if($companyAdmin)
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 180px;">Admin Name</th>
                                    <td>{{ $companyAdmin->name }}</td>
                                </tr>
                                <tr>
                                    <th>Admin Email</th>
                                    <td>
                                        <span id="adminEmailText">{{ $companyAdmin->email }}</span>
                                        <button type="button" id="copyAdminEmailBtn" class="btn btn-outline-dark btn-sm ml-2 py-0 px-2">
                                            Copy
                                        </button>
                                        <small id="copiedNotice" class="text-success ml-1" style="display:none;">Copied</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Role</th>
                                    <td><span class="badge badge-info">{{ $companyAdmin->role }}</span></td>
                                </tr>
                                <tr>
                                    <th>Account Status</th>
                                    <td>
                                        @php
                                            $adminStatus = $companyAdmin->status ?? 'active';
                                            $adminBadge = $adminStatus === 'active' ? 'badge-success' : 'badge-secondary';
                                        @endphp
                                        <span class="badge {{ $adminBadge }}">{{ ucfirst($adminStatus) }}</span>
                                    </td>
                                </tr>
                            </table>
                        @else
                            <div class="alert alert-warning mb-0">
                                No company admin assigned yet.
                            </div>
                        @endif
                    </div>
                </div>

                <hr>

                <form action="{{ route('super-admin.companies.status', $company->id) }}" method="POST" class="form-inline">
                    @csrf
                    @method('PATCH')
                    <label for="status" class="mr-2"><strong>Update Status:</strong></label>
                    <select name="status" id="status" class="form-control form-control-sm mr-2">
                        <option value="active" {{ $company->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $company->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ $company->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                    <button type="submit" class="btn btn-dark btn-sm">Save Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const copyBtn = document.getElementById('copyAdminEmailBtn');
    const emailEl = document.getElementById('adminEmailText');
    const copiedEl = document.getElementById('copiedNotice');

    if (copyBtn && emailEl) {
        copyBtn.addEventListener('click', function () {
            const text = emailEl.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).catch(() => {});
            }
            if (copiedEl) {
                copiedEl.style.display = 'inline';
                setTimeout(() => { copiedEl.style.display = 'none'; }, 1500);
            }
        });
    }
});
</script>
@endsection
