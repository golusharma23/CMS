@extends('theme.index')

@section('content')
@php
    $adminName = $admin->name ?? (auth()->user()->name ?? 'Super Admin');
    $adminEmail = $admin->email ?? (auth()->user()->email ?? '');
    $adminPhone = $admin->phone ?? ($admin->mobile ?? '');
    $avatarPath = $admin->avatar ?? ($admin->profile_photo_path ?? (auth()->user()->avatar ?? null));
    $avatarUrl = !empty($avatarPath)
        ? (\Illuminate\Support\Str::startsWith($avatarPath, ['http://', 'https://']) ? $avatarPath : asset('storage/' . ltrim($avatarPath, '/')))
        : asset('images/admin.jpg');
@endphp

<style>
    .cd-profile-hero {
        background: linear-gradient(125deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
        color: #ffffff;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 16px;
    }
    .cd-profile-hero h4,
    .cd-profile-hero p,
    .cd-profile-hero small {
        color: #ffffff;
    }
    .cd-preview-box {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        padding: 14px;
    }
    .cd-section-badge {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 999px;
        padding: 3px 10px;
        margin-bottom: 12px;
        margin-top: 4px;
    }
</style>

<div class="cd-profile-hero d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 font-weight-bold"><i class="fa fa-user-circle mr-1"></i> CoreDesk Super Admin Profile & Branding</h4>
        <p class="mb-0 small" style="opacity: .9;">Manage your administrator credentials, profile photo, and CoreDesk platform logo.</p>
    </div>
    <div class="mt-2 mt-md-0">
        @if(\Illuminate\Support\Facades\Route::has('super-admin.dashboard'))
            <a href="{{ route('super-admin.dashboard') }}" class="btn btn-sm btn-light font-weight-bold">
                <i class="fa fa-arrow-left mr-1"></i> Back to Dashboard
            </a>
        @endif
    </div>
</div>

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

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong><i class="fa fa-sliders mr-1 text-primary"></i> Account & Branding Settings</strong>
                <span class="badge badge-primary">SUPER ADMIN</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="cd-section-badge">1. Profile Information</div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label class="font-weight-bold">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $adminName) }}" required>
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label class="font-weight-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $adminEmail) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label class="font-weight-bold">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $adminPhone) }}" placeholder="+91 98765 43210">
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label class="font-weight-bold">New Password (Optional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                        </div>
                    </div>

                    <hr>

                    <div class="cd-section-badge">2. Media & CoreDesk Platform Logo</div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label class="font-weight-bold"><i class="fa fa-camera mr-1 text-info"></i> Super Admin Photo</label>
                            <div class="cd-preview-box">
                                <input type="file" name="avatar" accept="image/*" class="form-control-file">
                                <small class="text-muted d-block mt-1">Recommended: Square PNG/JPG image.</small>
                            </div>
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label class="font-weight-bold"><i class="fa fa-image mr-1 text-success"></i> CoreDesk Platform Logo</label>
                            <div class="cd-preview-box">
                                <input type="file" name="cms_logo" accept="image/*" class="form-control-file">
                                <small class="text-muted d-block mt-1">Shown across CoreDesk navigation & admin panels.</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 border-top">
                        <small class="text-muted">Changes take effect immediately after saving.</small>
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="fa fa-save mr-1"></i> Save Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <strong><i class="fa fa-id-badge mr-1 text-success"></i> Admin Identity Card</strong>
            </div>
            <div class="card-body text-center">
                <img src="{{ $avatarUrl }}" alt="Super Admin Avatar"
                     class="rounded-circle border mb-2" style="width: 84px; height: 84px; object-fit: cover;">
                <div class="h6 font-weight-bold mb-0">{{ $adminName }}</div>
                <div class="small text-muted mb-2">{{ $adminEmail }}</div>
                <span class="badge badge-success">Active Session</span>
                @if(!empty($adminPhone))
                    <div class="small text-muted mt-2"><i class="fa fa-phone mr-1"></i> {{ $adminPhone }}</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <strong><i class="fa fa-eye mr-1 text-info"></i> CoreDesk Branding Preview</strong>
            </div>
            <div class="card-body text-center">
                <div class="cd-preview-box mb-2">
                    @if(!empty($platformLogo))
                        <img src="{{ asset('storage/' . $platformLogo) }}" alt="CoreDesk Logo"
                             class="img-fluid" style="max-height: 76px; object-fit: contain;">
                    @else
                        <div class="text-muted small py-2">No CoreDesk logo uploaded yet.</div>
                    @endif
                </div>
                <div class="small text-muted">
                    Status: <strong>{{ !empty($platformLogo) ? 'Custom CoreDesk Logo Active' : 'Default Brand' }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection