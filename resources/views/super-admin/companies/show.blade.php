@extends('theme.index')

@section('content')
@php
    $statusVal = strtolower((string) ($company->status ?? 'active'));
    $badgeClass = match($statusVal) {
        'active' => 'badge-success',
        'suspended' => 'badge-danger',
        default => 'badge-secondary',
    };
    $hasUsersRoute = \Illuminate\Support\Facades\Route::has('super-admin.users.index');
@endphp

<div class="row">
    <div class="col-lg-12">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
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

        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <strong>Company Details: {{ $company->name }}</strong>
                    <span class="badge {{ $badgeClass }} ml-2">{{ ucfirst($statusVal) }}</span>
                </div>
                <div class="mt-2 mt-md-0">
                    @if($hasUsersRoute)
                        <a href="{{ route('super-admin.users.index') }}" class="btn btn-outline-primary btn-sm mr-1">
                            <i class="fa fa-users mr-1"></i> Users
                        </a>
                    @endif
                    <a href="{{ route('super-admin.companies.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left mr-1"></i> Back to Companies
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <h6 class="text-uppercase text-muted font-weight-bold small mb-3">Company Information</h6>
                        <table class="table table-bordered table-sm mb-0">
                            <tr>
                                <th style="width: 170px;">Name</th>
                                <td><strong>{{ $company->name }}</strong></td>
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
                                <td><span class="badge {{ $badgeClass }}">{{ ucfirst($statusVal) }}</span></td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h6 class="text-uppercase text-muted font-weight-bold small mb-3">Assigned Company Admin</h6>
                        @if(!empty($companyAdmin))
                            <table class="table table-bordered table-sm mb-0">
                                <tr>
                                    <th style="width: 170px;">Admin Name</th>
                                    <td><strong>{{ $companyAdmin->name }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Admin Email</th>
                                    <td>
                                        <span id="companyAdminEmailText">{{ $companyAdmin->email }}</span>
                                        <button type="button" id="copyCompanyAdminEmailBtn" class="btn btn-outline-secondary btn-sm py-0 px-2 ml-2">
                                            Copy
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Role</th>
                                    <td><span class="badge badge-info">{{ $companyAdmin->role }}</span></td>
                                </tr>
                                <tr>
                                    <th>Account Status</th>
                                    <td>{{ ucfirst($companyAdmin->status ?? 'active') }}</td>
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
                    <label for="status" class="mr-2 font-weight-bold">Update Status:</label>
                    <select name="status" id="status" class="form-control form-control-sm mr-2">
                        <option value="active" {{ $statusVal === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $statusVal === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ $statusVal === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                    <button type="submit" class="btn btn-dark btn-sm">Save Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const copyBtn = document.getElementById('copyCompanyAdminEmailBtn');
    const emailEl = document.getElementById('companyAdminEmailText');
    if (!copyBtn || !emailEl) return;

    copyBtn.addEventListener('click', function () {
        const text = (emailEl.textContent || '').trim();
        if (!text) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => {
                copyBtn.textContent = 'Copied';
                setTimeout(() => { copyBtn.textContent = 'Copy'; }, 1500);
            });
        }
    });
});
</script>
@endsection