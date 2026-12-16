@extends('theme.index')

@section('content')
<style>
    .cd-create-banner {
        background: linear-gradient(125deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
        color: #fff;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 16px;
    }
    .cd-section-badge {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 999px;
        padding: 3px 10px;
        margin-bottom: 12px;
    }
</style>

<div class="cd-create-banner d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 text-white font-weight-bold">Create Company & Initial Admin</h4>
        <div class="small text-light" style="opacity:.9;">Register a new company workspace and create its primary admin account</div>
    </div>
    <div class="mt-2 mt-md-0">
        <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-light font-weight-bold">
            <i class="fa fa-arrow-left mr-1"></i> Back to Companies
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Onboarding Form</strong>
                <span class="small text-muted">All required fields marked with *</span>
            </div>
            <div class="card-body card-block">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('super-admin.companies.store') }}" method="POST">
                    @csrf

                    <div class="cd-section-badge">1. Company Details</div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="company_name" class="form-control-label font-weight-bold">Company Name *</label>
                            <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" class="form-control" placeholder="e.g. Swiftnix Technologies" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="company_code" class="form-control-label font-weight-bold">Company Code *</label>
                            <input type="text" id="company_code" name="company_code" value="{{ old('company_code') }}" class="form-control" placeholder="e.g. COMP01" required>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="company_email" class="form-control-label font-weight-bold">Company Email</label>
                            <input type="email" id="company_email" name="company_email" value="{{ old('company_email') }}" class="form-control" placeholder="contact@company.com">
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="company_phone" class="form-control-label font-weight-bold">Company Phone</label>
                            <input type="text" id="company_phone" name="company_phone" value="{{ old('company_phone') }}" class="form-control" placeholder="9876543210">
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="status" class="form-control-label font-weight-bold">Initial Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>
                    </div>

                    <hr>

                    <div class="cd-section-badge">2. First Company Admin Account</div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="admin_name" class="form-control-label font-weight-bold">Admin Name *</label>
                            <input type="text" id="admin_name" name="admin_name" value="{{ old('admin_name') }}" class="form-control" placeholder="Admin full name" required>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="admin_email" class="form-control-label font-weight-bold">Admin Email (Login ID) *</label>
                            <input type="email" id="admin_email" name="admin_email" value="{{ old('admin_email') }}" class="form-control" placeholder="admin@company.com" required>
                        </div>

                        <div class="col-md-4 form-group">
                            <label for="admin_password" class="form-control-label font-weight-bold">Admin Password *</label>
                            <div class="input-group">
                                <input type="password" id="admin_password" name="admin_password" class="form-control" placeholder="Minimum 6 characters" required>
                                <div class="input-group-append">
                                    <button type="button" id="toggleAdminPassword" class="btn btn-outline-secondary btn-sm">
                                        Show
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="fa fa-check mr-1"></i> Save Company & Admin
                        </button>
                        <a href="{{ route('super-admin.dashboard') }}" class="btn btn-light btn-sm border ml-1">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggleAdminPassword');
    const passwordInput = document.getElementById('admin_password');

    if (toggleBtn && passwordInput) {
        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleBtn.textContent = isPassword ? 'Hide' : 'Show';
        });
    }
});
</script>
@endsection