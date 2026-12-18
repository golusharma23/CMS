@extends('theme.index')

@section('content')
<style>
    .cd-hero-strip {
        background: linear-gradient(120deg, #0b132b 0%, #1c2541 55%, #0f4c81 100%);
        border-radius: 12px;
        padding: 20px 24px;
        color: #ffffff;
        box-shadow: 0 10px 25px rgba(11, 19, 43, 0.14);
        margin-bottom: 20px;
    }
    .cd-section-card {
        border: 1px solid #e6ebf2;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }
    .cd-section-card .card-header {
        background: #f8fafc;
        border-bottom: 1px solid #e6ebf2;
        font-weight: 700;
        color: #0f172a;
        padding: 14px 20px;
    }
    .cd-section-label {
        font-size: 11px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        font-weight: 700;
        color: #0f4c81;
        margin-bottom: 10px;
        display: block;
    }
</style>

<div class="cd-hero-strip d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <span class="badge badge-info mb-1" style="font-size: 11px;">Tenant Onboarding</span>
        <h4 class="mb-1 text-white font-weight-bold">Create New Company & Admin</h4>
        <div class="small text-light" style="opacity: 0.88;">Register a company workspace and provision its primary Company Admin login</div>
    </div>
    <div class="mt-2 mt-md-0">
        <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-light mr-2">
            All Companies
        </a>
        <a href="{{ route('super-admin.dashboard') }}" class="btn btn-sm btn-light font-weight-bold">
            Dashboard
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following details:</strong>
        <ul class="mb-0 mt-1 pl-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('super-admin.companies.store') }}">
    @csrf
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card cd-section-card h-100">
                <div class="card-header">1. Company Details</div>
                <div class="card-body">
                    <span class="cd-section-label">Organization Identity</span>
                    <div class="form-row">
                        <div class="form-group col-md-7">
                            <label for="company_name" class="font-weight-bold">Company Name <span class="text-danger">*</span></label>
                            <input type="text" id="company_name" name="company_name"
                                   class="form-control @error('company_name') is-invalid @enderror"
                                   value="{{ old('company_name') }}" placeholder="e.g. Apex CoolCare Pvt Ltd" required>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="company_code" class="font-weight-bold">Company Code <span class="text-danger">*</span></label>
                            <input type="text" id="company_code" name="company_code"
                                   class="form-control @error('company_code') is-invalid @enderror"
                                   value="{{ old('company_code') }}" placeholder="e.g. CMP-APEX01" required>
                        </div>
                    </div>

                    <span class="cd-section-label mt-2">Contact & Lifecycle Status</span>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="company_email" class="font-weight-bold">Company Email <span class="text-danger">*</span></label>
                            <input type="email" id="company_email" name="company_email"
                                   class="form-control @error('company_email') is-invalid @enderror"
                                   value="{{ old('company_email') }}" placeholder="contact@company.com" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="company_phone" class="font-weight-bold">Company Phone <span class="text-danger">*</span></label>
                            <input type="text" id="company_phone" name="company_phone"
                                   class="form-control @error('company_phone') is-invalid @enderror"
                                   value="{{ old('company_phone') }}" placeholder="9876543210" required>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="status" class="font-weight-bold">Initial Status</label>
                        <select id="status" name="status" class="form-control">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Immediate access)</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Hold onboarding)</option>
                            <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended (Access blocked)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card cd-section-card h-100">
                <div class="card-header">2. Primary Company Admin</div>
                <div class="card-body">
                    <span class="cd-section-label">Admin Account Credentials</span>

                    <div class="form-group">
                        <label for="admin_name" class="font-weight-bold">Admin Name <span class="text-danger">*</span></label>
                        <input type="text" id="admin_name" name="admin_name"
                               class="form-control @error('admin_name') is-invalid @enderror"
                               value="{{ old('admin_name') }}" placeholder="Full name" required>
                    </div>

                    <div class="form-group">
                        <label for="admin_email" class="font-weight-bold">Admin Login Email <span class="text-danger">*</span></label>
                        <input type="email" id="admin_email" name="admin_email"
                               class="form-control @error('admin_email') is-invalid @enderror"
                               value="{{ old('admin_email') }}" placeholder="admin@company.com" required>
                    </div>

                    <div class="form-group mb-4">
                        <label for="admin_password" class="font-weight-bold">Temporary Password <span class="text-danger">*</span></label>
                        <input type="password" id="admin_password" name="admin_password"
                               class="form-control @error('admin_password') is-invalid @enderror"
                               placeholder="Minimum 6 characters" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block font-weight-bold py-2">
                        Create Company & Admin
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection