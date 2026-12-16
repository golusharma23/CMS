@extends('theme.index')

@section('content')
@php
    $logoFile = $company->logo ?? ($company->logo_path ?? null);
    $logoUrl = !empty($logoFile)
        ? (\Illuminate\Support\Str::startsWith($logoFile, ['http://', 'https://']) ? $logoFile : asset('storage/' . ltrim($logoFile, '/')))
        : null;

    $avatarFile = $admin->avatar ?? ($admin->profile_photo_path ?? null);
    $avatarUrl = !empty($avatarFile)
        ? (\Illuminate\Support\Str::startsWith($avatarFile, ['http://', 'https://']) ? $avatarFile : asset('storage/' . ltrim($avatarFile, '/')))
        : asset('images/admin.jpg');
@endphp

<style>
    .ca-profile-banner {
        background: linear-gradient(120deg, #0f172a 0%, #0f766e 58%, #0284c7 100%);
        color: #ffffff;
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 16px;
    }
    .ca-profile-banner h4,
    .ca-profile-banner p,
    .ca-profile-banner small {
        color: #ffffff;
    }
    .ca-media-box {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 12px;
    }
    .ca-section-tag {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 5px;
        margin-bottom: 10px;
    }
</style>

<div class="ca-profile-banner d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 font-weight-bold"><i class="fa fa-id-card mr-1"></i> Company & My Profile</h4>
        <p class="mb-0 small" style="opacity: .9;">
            Business: <strong>{{ $company->name ?? 'Assigned Company' }}</strong> • Admin: <strong>{{ $admin->name }}</strong>
        </p>
    </div>
    <div class="mt-2 mt-md-0">
        @if(\Illuminate\Support\Facades\Route::has('company-admin.dashboard'))
            <a href="{{ route('company-admin.dashboard') }}" class="btn btn-sm btn-light font-weight-bold">
                <i class="fa fa-arrow-left mr-1"></i> Dashboard
            </a>
        @endif
    </div>
</div>

<form method="POST" action="{{ route('company-admin.profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong><i class="fa fa-building text-primary mr-1"></i> Company Profile & Logo</strong>
                    <span class="badge badge-info">BUSINESS</span>
                </div>
                <div class="card-body">
                    <div class="ca-media-box d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small font-weight-bold text-dark">Current Company Logo</div>
                            <small class="text-muted">{{ $logoUrl ? 'Custom brand logo active' : 'No logo uploaded yet' }}</small>
                        </div>
                        @if($logoUrl)
                            <img src="{{ $logoUrl }}" alt="Company Logo"
                                 style="max-height: 54px; max-width: 140px; object-fit: contain;"
                                 class="border bg-white p-1 rounded">
                        @else
                            <span class="badge badge-light border">No Logo</span>
                        @endif
                    </div>

                    <div class="ca-section-tag">Organization Details</div>

                    <div class="form-group mb-2">
                        <label for="company_name"><strong>Company / Business Name</strong></label>
                        <input type="text" id="company_name" name="company_name" class="form-control"
                               value="{{ old('company_name', $company->name ?? '') }}">
                    </div>

                    <div class="form-group mb-2">
                        <label for="company_logo"><strong>Company Logo</strong></label>
                        <input type="file" id="company_logo" name="company_logo" class="form-control" accept="image/*">
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-2">
                            <label for="company_email"><strong>Company Email</strong></label>
                            <input type="email" id="company_email" name="company_email" class="form-control"
                                   value="{{ old('company_email', $company->email ?? '') }}">
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <label for="company_phone"><strong>Company Phone</strong></label>
                            <input type="text" id="company_phone" name="company_phone" class="form-control"
                                   value="{{ old('company_phone', $company->phone ?? '') }}">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label for="company_address"><strong>Address</strong></label>
                        <textarea id="company_address" name="company_address" rows="2" class="form-control">{{ old('company_address', $company->address ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <strong><i class="fa fa-user-md text-success mr-1"></i> My Profile (Company Admin)</strong>
                    <span class="badge badge-success">ADMIN ACCOUNT</span>
                </div>
                <div class="card-body">
                    <div class="ca-media-box d-flex align-items-center">
                        <img src="{{ $avatarUrl }}" alt="{{ $admin->name }}"
                             class="rounded-circle border mr-3" style="width: 58px; height: 58px; object-fit: cover;">
                        <div>
                            <div class="font-weight-bold text-dark">{{ $admin->name }}</div>
                            <div class="small text-muted">{{ $admin->email }}</div>
                            <span class="badge badge-light border mt-1">{{ $admin->designation ?? 'Company Admin' }}</span>
                        </div>
                    </div>

                    <div class="ca-section-tag">Personal & Login Credentials</div>

                    <div class="form-group mb-2">
                        <label for="admin_name"><strong>Your Name *</strong></label>
                        <input type="text" id="admin_name" name="admin_name" class="form-control"
                               value="{{ old('admin_name', $admin->name) }}" required>
                    </div>

                    <div class="form-group mb-2">
                        <label for="admin_email"><strong>Your Email *</strong></label>
                        <input type="email" id="admin_email" name="admin_email" class="form-control"
                               value="{{ old('admin_email', $admin->email) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-2">
                            <label for="admin_phone"><strong>Your Phone</strong></label>
                            <input type="text" id="admin_phone" name="admin_phone" class="form-control"
                                   value="{{ old('admin_phone', $admin->phone ?? '') }}">
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <label for="admin_designation"><strong>Role / Title</strong></label>
                            <input type="text" id="admin_designation" name="admin_designation" class="form-control"
                                   value="{{ old('admin_designation', $admin->designation ?? 'Company Admin') }}">
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label for="admin_avatar"><strong>Your Photo</strong></label>
                        <input type="file" id="admin_avatar" name="admin_avatar" class="form-control" accept="image/*">
                    </div>

                    <div class="form-group mb-3">
                        <label for="password"><strong>New Password (Optional)</strong></label>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Leave blank to keep current password">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa fa-save mr-1"></i> Save Profile
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection