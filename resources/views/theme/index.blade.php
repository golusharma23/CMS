<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $headerBrandName ?? "CoreDesk" }} — CMS</title>
    <meta name="description" content="CoreDesk - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="https://i.imgur.com/QRAUqs9.png">
    <link rel="shortcut icon" href="https://i.imgur.com/QRAUqs9.png">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.0/css/flag-icon.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/cs-skin-elastic.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        html, body {
            background-color: #e9eff6;
            color: #1e293b;
            overflow-x: hidden;
        }
        .content {
            background-color: #e9eff6;
            padding: 16px 20px 24px 20px;
        }
        .left-panel {
            background: #f8fafc;
            border-right: 1px solid #cbd5e1;
        }
        .left-panel .navbar .navbar-nav > li > a {
            white-space: nowrap;
            padding: 9px 18px;
            font-size: 13.5px;
            font-weight: 500;
            color: #334155;
        }
        .left-panel .navbar .navbar-nav > li > a i {
            width: 22px;
            text-align: center;
            margin-right: 8px;
        }
        .left-panel .navbar .navbar-nav > li.active > a,
        .left-panel .navbar .navbar-nav > li > a:hover {
            color: #0f172a;
            background-color: #e2e8f0;
            font-weight: 600;
        }
        .header {
            background: #ffffff;
            border-bottom: 1px solid #cbd5e1;
            height: 55px;
        }
        .navbar-header {
            display: flex;
            align-items: center;
            height: 55px;
            width: 100%;
            padding-right: 10px;
        }
        .navbar-brand {
            display: inline-flex !important;
            align-items: center;
            padding: 0;
            margin-right: auto;
            white-space: nowrap;
        }
        .cms-brand-logo {
            height: 28px;
            width: auto;
            max-width: 95px;
            object-fit: contain;
            margin-right: 6px;
        }
        .menutoggle {
            float: none !important;
            margin-left: 8px;
            flex-shrink: 0;
        }
        .user-area .user-avatar {
            width: 34px;
            height: 34px;
            object-fit: cover;
        }
        .user-area .dropdown-toggle::after {
            display: none;
        }
        .ela-clean-bar {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 7px 12px;
            margin-bottom: 14px;
            font-size: 12.5px;
        }
        .ela-clean-bar .badge {
            font-weight: 600;
            padding: 4px 8px;
            background-color: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
        }
        .card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
            margin-bottom: 14px;
        }
        .card-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 14px;
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
        }
        .site-footer {
            background: #e9eff6;
            padding: 0 20px 16px 20px;
        }
        .site-footer .footer-inner {
            background: #ffffff !important;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 12.5px;
        }
    
        /* CoreDesk UI Polish */
        .left-panel .navbar .navbar-nav li > a {
            border-radius: 7px;
            margin: 2px 10px;
            padding: 8px 12px;
            transition: background-color .15s ease, color .15s ease, transform .15s ease;
        }
        .left-panel .navbar .navbar-nav li > a:hover,
        .left-panel .navbar .navbar-nav li.active > a {
            background-color: #eff6ff;
            color: #1d4ed8 !important;
            font-weight: 600;
        }
        .header-menu .user-area .dropdown-toggle {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 4px 10px 4px 4px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }
        .header-menu .user-area .dropdown-toggle:hover {
            border-color: #93c5fd;
            box-shadow: 0 3px 10px rgba(37, 99, 235, .12);
        }
        .card {
            border-radius: 10px !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .04) !important;
        }
        .card-header {
            background-color: #f8fafc !important;
            border-bottom: 1px solid #e5e7eb !important;
            border-radius: 10px 10px 0 0 !important;
        }
    </style>
<style id="coredesk-rich-saas-theme">
    :root {
        --bg-base: #eef2f7;
        --bg-card: #ffffff;
        --ink-main: #0b1324;
        --ink-sub: #475569;
        --line-subtle: #dbe3ee;
        --line-mid: #cbd5e1;
        --accent-blue: #1d4ed8;
        --accent-indigo: #4338ca;
        --accent-emerald: #047857;
    }

    body {
        background-color: #dce4f2 !important;
        background-image:
            radial-gradient(at 12% 8%, rgba(29, 78, 216, 0.09) 0px, transparent 45%),
            radial-gradient(at 88% 12%, rgba(67, 56, 202, 0.08) 0px, transparent 42%),
            radial-gradient(at 50% 100%, rgba(15, 118, 110, 0.06) 0px, transparent 50%),
            linear-gradient(to right, rgba(15, 23, 42, 0.025) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(15, 23, 42, 0.025) 1px, transparent 1px) !important;
        background-size: 100% 100%, 100% 100%, 100% 100%, 28px 28px, 28px 28px !important;
        color: var(--ink-main) !important;
        font-family: "Plus Jakarta Sans", "Inter", "Segoe UI", system-ui, sans-serif;
    }

    /* Sidebar with clean contrast & single active highlight */
    aside.left-panel, .left-sidebar, .sidebar, #left-panel {
        background: rgba(255, 255, 255, 0.96) !important;
        backdrop-filter: blur(12px);
        border-right: 1px solid var(--line-subtle) !important;
        box-shadow: 6px 0 28px rgba(15, 23, 42, 0.05);
    }

    aside.left-panel a, .left-sidebar a, .sidebar a, #left-panel a {
        color: #334155 !important;
        background: transparent !important;
        border-radius: 9px;
        font-weight: 500;
        transition: all 0.16s ease;
    }

    aside.left-panel a:hover, .left-sidebar a:hover, .sidebar a:hover, #left-panel a:hover {
        background: #eff6ff !important;
        color: #0f172a !important;
    }

    aside.left-panel a.cd-single-active,
    .left-sidebar a.cd-single-active,
    .sidebar a.cd-single-active,
    #left-panel a.cd-single-active {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.18);
    }

    /* Cards & Surfaces */
    .card {
        background: var(--bg-card) !important;
        border: 1px solid var(--line-subtle) !important;
        border-radius: 14px !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04), 0 12px 28px rgba(15, 23, 42, 0.05) !important;
    }

    .card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
        border-bottom: 1px solid var(--line-subtle) !important;
        border-top-left-radius: 14px !important;
        border-top-right-radius: 14px !important;
        color: var(--ink-main) !important;
        font-weight: 700;
        padding: 15px 20px !important;
    }

    /* Tables */
    .table thead th, .table .thead-light th {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-top: 1px solid var(--line-subtle) !important;
        border-bottom: 1px solid var(--line-mid) !important;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .table tbody td {
        color: #1e293b;
        border-color: #edf2f7 !important;
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background: #f4f8ff !important;
    }

    .btn {
        border-radius: 9px;
        font-weight: 600;
    }

    .form-control {
        border-radius: 9px;
        border: 1px solid var(--line-mid);
        color: var(--ink-main);
        background: #ffffff;
    }

    .form-control:focus {
        border-color: var(--accent-blue);
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.14);
    }
</style>
<style>
  body, .right-panel, #right-panel, .content {
    background: radial-gradient(circle at 12% 10%, rgba(99, 102, 241, 0.14), transparent 36%),
                radial-gradient(circle at 88% 15%, rgba(14, 165, 233, 0.14), transparent 38%),
                linear-gradient(180deg, #f1f5f9 0%, #eef2ff 55%, #f8fafc 100%) !important;
    min-height: 100vh;
  }
  .card {
    border: 1px solid rgba(15, 23, 42, 0.07) !important;
    border-radius: 14px !important;
    box-shadow: 0 10px 25px -12px rgba(15, 23, 42, 0.14) !important;
    background: rgba(255, 255, 255, 0.96) !important;
  }
</style>

<style>
  html, body {
    min-height: 100vh !important;
  }
  body, .right-panel, #right-panel, .content {
    background: radial-gradient(circle at 10% 8%, rgba(59, 130, 246, 0.18), transparent 36%),
                radial-gradient(circle at 90% 12%, rgba(16, 185, 129, 0.14), transparent 38%),
                radial-gradient(circle at 50% 95%, rgba(139, 92, 246, 0.14), transparent 45%),
                linear-gradient(160deg, #eef2ff 0%, #f8fafc 48%, #e0f2fe 100%) !important;
    min-height: 100vh !important;
  }
  aside.left-panel, .left-panel, #left-panel {
    min-height: 100vh !important;
    height: 100% !important;
    background: linear-gradient(180deg, #0b1120 0%, #111827 65%, #0f172a 100%) !important;
  }
  .card {
    border: 1px solid rgba(15, 23, 42, 0.08) !important;
    border-radius: 15px !important;
    box-shadow: 0 12px 28px -14px rgba(15, 23, 42, 0.2) !important;
    background: rgba(255, 255, 255, 0.97) !important;
  }
</style>










































<style id="coredesc-signature-light">
    :root {
        --sl-bg: #f5f7fb;
        --sl-card: #ffffff;
        --sl-ink: #0f172a;
        --sl-sub: #475569;
        --sl-muted: #64748b;
        --sl-line: #e2e8f0;
        --sl-line-soft: #eef2f6;
        --sl-primary: #4f46e5;
        --sl-primary-soft: #eef2ff;
        --sl-nav-bg: #0b1120;
    }

    html, body,
    #right-panel, .right-panel,
    .content, .breadcrumbs {
        background:
            radial-gradient(900px 380px at 12% 0%, rgba(79, 70, 229, 0.06), transparent 60%),
            radial-gradient(800px 360px at 92% 8%, rgba(14, 165, 233, 0.06), transparent 60%),
            var(--sl-bg) !important;
        color: var(--sl-ink) !important;
        font-family: "Inter", "Segoe UI", Roboto, sans-serif !important;
        -webkit-font-smoothing: antialiased;
    }

    header#header.header,
    .header {
        background: rgba(255, 255, 255, 0.88) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--sl-line) !important;
    }

    /* Sleek Sidebar + Clean Icons (No Colored Boxes) */
    aside#left-panel.left-panel,
    #left-panel, .left-panel,
    aside.left-panel .navbar,
    .left-panel .navbar-collapse {
        background: linear-gradient(180deg, #090e1a 0%, #0f172a 100%) !important;
        border-right: 1px solid rgba(148, 163, 184, 0.12) !important;
    }

    .left-panel .navbar .navbar-nav li.menu-title {
        color: #64748b !important;
        font-size: 10px !important;
        font-weight: 700 !important;
        letter-spacing: 0.11em !important;
        text-transform: uppercase !important;
        padding: 18px 18px 6px 18px !important;
        margin: 0 !important;
        border: none !important;
    }

    .left-panel .navbar .navbar-nav > li > a {
        color: #cbd5e1 !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        padding: 9px 14px !important;
        margin: 2px 10px !important;
        border-radius: 9px !important;
        background: transparent !important;
        transition: all 0.16s ease !important;
    }

    .left-panel .navbar .navbar-nav > li > a:hover {
        background: rgba(255, 255, 255, 0.06) !important;
        color: #ffffff !important;
        transform: translateX(2px);
    }

    .left-panel .navbar .navbar-nav > li.active > a,
    .left-panel .navbar .navbar-nav > li > a.active {
        background: linear-gradient(90deg, rgba(79, 70, 229, 0.28), rgba(79, 70, 229, 0.12)) !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        box-shadow: inset 2px 0 0 #818cf8 !important;
    }

    .left-panel .navbar .navbar-nav > li > a *,
    .left-panel .navbar .navbar-nav > li > a i,
    .left-panel .navbar .navbar-nav > li > a .menu-icon {
        background: transparent !important;
        background-color: transparent !important;
        background-image: none !important;
        color: #94a3b8 !important;
        box-shadow: none !important;
        border: none !important;
    }

    .left-panel .navbar .navbar-nav > li > a:hover i,
    .left-panel .navbar .navbar-nav > li > a:hover .menu-icon,
    .left-panel .navbar .navbar-nav > li.active > a i,
    .left-panel .navbar .navbar-nav > li.active > a .menu-icon {
        color: #a5b4fc !important;
    }

    /* Elevated Crisp Light Cards & Tables */
    .card {
        background: var(--sl-card) !important;
        border: 1px solid var(--sl-line) !important;
        border-radius: 14px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03), 0 10px 24px -18px rgba(15, 23, 42, 0.12) !important;
    }

    .card-header {
        background: transparent !important;
        border-bottom: 1px solid var(--sl-line-soft) !important;
        color: var(--sl-ink) !important;
        font-weight: 600 !important;
        padding: 14px 18px !important;
    }

    .table thead th,
    .table .thead-light th {
        background: #f8fafc !important;
        color: var(--sl-sub) !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.06em !important;
        text-transform: uppercase !important;
        border-top: none !important;
        border-bottom: 1px solid var(--sl-line) !important;
    }

    .table td {
        border-color: var(--sl-line-soft) !important;
        padding: 12px 14px !important;
    }

    .table-hover tbody tr:hover {
        background-color: #f8fafc !important;
    }

    /* Refined Pill Badges & Buttons */
    .badge {
        border-radius: 999px !important;
        padding: 4px 10px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        letter-spacing: 0.02em !important;
    }

    .btn {
        border-radius: 8px !important;
        font-weight: 600 !important;
        transition: all 0.15s ease !important;
    }
</style>
<style id="cd-clean-topbar-v1">
  .ela-clean-bar,
  .cd-top-strip,
  .top-announcement-bar {
    display: none !important;
  }
</style>
<style id="cd-shared-dashboard-canvas">
    body,
    .right-panel,
    #right-panel,
    .content,
    .content-wrapper,
    .main-content,
    .page-content {
        background-color: #dde4f0 !important;
    }
    .card,
    .cd-card,
    .cd-sa-card,
    .cd-sa-metric,
    .saas-metric,
    .table-responsive {
        background-color: #ffffff;
    }
</style>
<style id="cd-global-dashboard-tint-v2">
    :root { --bg-base: #dce4f2; }
    body,
    #right-panel,
    .right-panel,
    .content,
    .content-wrapper,
    .main-content,
    .page-content,
    .cd-sa-canvas {
        background-color: #dce4f2 !important;
    }
    .card,
    .cd-card,
    .cd-sa-card,
    .cd-sa-kpi,
    .cd-sa-metric,
    .saas-metric,
    .table-responsive {
        background-color: #ffffff;
    }
</style>
</head>

<body>
    @php
        $role = auth()->check() ? auth()->user()->role : null;
        $homeRoute = match($role) {
            'super_admin' => \Illuminate\Support\Facades\Route::has('super-admin.dashboard') ? route('super-admin.dashboard') : '#',
            'company_admin' => \Illuminate\Support\Facades\Route::has('company-admin.dashboard') ? route('company-admin.dashboard') : '#',
            'staff' => \Illuminate\Support\Facades\Route::has('staff.dashboard') ? route('staff.dashboard') : '#',
            'user' => \Illuminate\Support\Facades\Route::has('user.dashboard') ? route('user.dashboard') : '#',
            default => \Illuminate\Support\Facades\Route::has('login') ? route('login') : './',
        };

        $cmsLogoUrl = null;
        foreach (['png', 'jpg', 'jpeg', 'webp', 'svg'] as $ext) {
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists("platform/cms-logo.$ext")) {
                $cmsLogoUrl = asset("storage/platform/cms-logo.$ext");
                break;
            }
        }

        $hasCompanies = \Illuminate\Support\Facades\Schema::hasTable('companies');
        $companyCount = $hasCompanies ? \App\Models\Company::count() : 0;
        $activeCompanies = ($hasCompanies && \Illuminate\Support\Facades\Schema::hasColumn('companies', 'status'))
            ? \App\Models\Company::where('status', 'active')->count()
            : 0;
        $userCompanyId = auth()->check() ? auth()->user()->company_id : null;

        $servicesCount = \Illuminate\Support\Facades\Schema::hasTable('services')
            ? (($role === 'company_admin' && $userCompanyId && \Illuminate\Support\Facades\Schema::hasColumn('services', 'company_id'))
                ? \App\Models\Service::where('company_id', $userCompanyId)->count()
                : \App\Models\Service::count())
            : 0;

        $employeesCount = \Illuminate\Support\Facades\Schema::hasTable('users')
            ? (($role === 'company_admin' && $userCompanyId && \Illuminate\Support\Facades\Schema::hasColumn('users', 'company_id'))
                ? \App\Models\User::where('company_id', $userCompanyId)->whereIn('role', ['staff', 'technician'])->count()
                : \App\Models\User::whereIn('role', ['staff', 'technician'])->count())
            : 0;

        $customersCount = \Illuminate\Support\Facades\Schema::hasTable('users')
            ? (($role === 'company_admin' && $userCompanyId && \Illuminate\Support\Facades\Schema::hasColumn('users', 'company_id'))
                ? \App\Models\User::where('company_id', $userCompanyId)->where('role', 'user')->count()
                : \App\Models\User::where('role', 'user')->count())
            : 0;

        $complaintsCount = \Illuminate\Support\Facades\Schema::hasTable('complaints')
            ? (($role === 'company_admin' && $userCompanyId && \Illuminate\Support\Facades\Schema::hasColumn('complaints', 'company_id'))
                ? \App\Models\Complaint::where('company_id', $userCompanyId)->count()
                : \App\Models\Complaint::count())
            : 0;
        $activeCompany = ($hasCompanies && $userCompanyId) ? \App\Models\Company::find($userCompanyId) : null;
        $companyLogoUrl = null;
        if ($activeCompany) {
            $compLogoPath = $activeCompany->logo ?? ($activeCompany->logo_path ?? null);
            if (!empty($compLogoPath)) {
                $companyLogoUrl = \Illuminate\Support\Str::startsWith($compLogoPath, ["http://", "https://"])
                    ? $compLogoPath
                    : asset("storage/" . ltrim($compLogoPath, "/"));
            }
        }
        $headerBrandName = ($role === "company_admin" && $activeCompany && !empty($activeCompany->name))
            ? $activeCompany->name
            : ($role === "super_admin" ? "Super Admin" : "CoreDesk");
        $headerBrandLogo = ($role === "company_admin" && $companyLogoUrl) ? $companyLogoUrl : $cmsLogoUrl;
    @endphp

    <!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    @if(auth()->check() && auth()->user()->role === 'super_admin')
                        @if(auth()->check() && auth()->user()->role === 'super_admin')<li class="menu-title">Super Admin</li>@endif
                        <li class="{{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('super-admin.dashboard') }}"><i class="menu-icon fa fa-laptop"></i>Dashboard</a>
                        </li>
                        <li class="menu-title">Company Management</li>
                        <li class="{{ request()->routeIs('super-admin.companies.index', 'super-admin.companies.show') ? 'active' : '' }}">
                            <a href="{{ route('super-admin.companies.index') }}"><i class="menu-icon fa fa-building"></i>Companies</a>
                        </li>
                        <li class="{{ request()->routeIs('super-admin.companies.create') ? 'active' : '' }}">
                            <a href="{{ route('super-admin.companies.create') }}"><i class="menu-icon fa fa-plus-circle"></i>Create Company</a>
                        </li>
                        @if(\Illuminate\Support\Facades\Route::has('super-admin.users.index'))
                            <li class="{{ request()->routeIs('super-admin.users.*') ? 'active' : '' }}">
                                <a href="{{ route('super-admin.users.index') }}"><i class="menu-icon fa fa-users"></i>Users (On-Demand)</a>
                            </li>
                        @endif
                        <li class="menu-title">Business Operations</li>
                        <li class="{{ request()->routeIs('super-admin.companies.index') ? 'active' : '' }}">
                            <a href="{{ route('super-admin.services.index') }}"><i class="menu-icon fa fa-cogs"></i>Services</a>
                        </li>
                        @if(\Illuminate\Support\Facades\Route::has('super-admin.users.index'))
                            <li class="{{ request()->routeIs('super-admin.users.*') ? 'active' : '' }}">
                                <a href="{{ route('super-admin.users.index', ['role' => 'employee']) }}"><i class="menu-icon fa fa-wrench"></i>Employees</a>
                            </li>
                            <li class="{{ request()->routeIs('super-admin.users.*') ? 'active' : '' }}">
                                <a href="{{ route('super-admin.users.index', ['role' => 'customer']) }}"><i class="menu-icon fa fa-user-plus"></i>Customers</a>
                            </li>
                        @endif
                        <li class="{{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ route('super-admin.complaints.index') }}"><i class="menu-icon fa fa-exclamation-circle"></i>Complaints</a>
                        </li>

                        <li class="menu-title">Account</li>
                        @if(\Illuminate\Support\Facades\Route::has('super-admin.profile.edit'))
                            <li class="{{ request()->routeIs('super-admin.profile.*') ? 'active' : '' }}">
                                <a href="{{ route('super-admin.profile.edit') }}"><i class="menu-icon fa fa-id-card"></i>Profile</a>
                            </li>
                        @endif
                        <li>
                            <a href="" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"><i class="menu-icon fa fa-power-off"></i>Logout</a>
                            <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                        </li>
                                                <li class="mt-auto px-3 pt-3 pb-4">
                            <div class="p-3 rounded" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.09);">
                                <div class="text-uppercase font-weight-bold text-info" style="font-size: 10px; letter-spacing: .08em;">Workspace</div>
                                <div class="text-white font-weight-bold small mt-1">Company Admin</div>
                                <div class="text-light small" style="opacity: .65; font-size: 11px;">Operations & SLA</div>
                            </div>
                        </li>
                    @elseif($role === 'company_admin')
                        @if(auth()->check() && auth()->user()->role === 'super_admin')<li class="menu-title">Super Admin</li>@endif
                        <li class="{{ request()->routeIs('company-admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ $homeRoute }}"><i class="menu-icon fa fa-laptop"></i>Dashboard</a>
                        </li>

                        <li class="menu-title">Operations</li>
                        <li class="{{ request()->routeIs('company-admin.services.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.services.index') ? route('company-admin.services.index') : '#' }}"><i class="menu-icon fa fa-cogs"></i>Services</a>
                        </li>
                        <li class="{{ request()->routeIs('company-admin.employees.*', 'company-admin.technicians.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.employees.index') ? route('company-admin.employees.index') : '#' }}"><i class="menu-icon fa fa-wrench"></i>Employees</a>
                        </li>
                        <li class="{{ request()->routeIs('company-admin.customers.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.customers.index') ? route('company-admin.customers.index') : '#' }}"><i class="menu-icon fa fa-user-plus"></i>Customers</a>
                        </li>
                        <li class="{{ request()->routeIs('company-admin.complaints.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.complaints.index') ? route('company-admin.complaints.index') : '#' }}"><i class="menu-icon fa fa-exclamation-circle"></i>Complaints</a>
                        </li>

                        <li class="menu-title">Account</li>
                        @if(\Illuminate\Support\Facades\Route::has('company-admin.profile.edit'))
                            <li class="{{ request()->routeIs('company-admin.profile.*') ? 'active' : '' }}">
                                <a href="{{ route('company-admin.profile.edit') }}"><i class="menu-icon fa fa-id-card"></i>Company & My Profile</a>
                            </li>
                        @endif
                        <li>
                            <a href="" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"><i class="menu-icon fa fa-power-off"></i>Logout</a>
                            <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                        </li>
                        
                    @elseif(in_array($role, ['staff', 'user']))
                        @if(auth()->check() && auth()->user()->role === 'super_admin')<li class="menu-title">Super Admin</li>@endif
                        <li class="{{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                            <a href="{{ $homeRoute }}"><i class="menu-icon fa fa-laptop"></i>Dashboard</a>
                        </li>

                        <li class="menu-title">Account</li>
                        <li>
                            <a href="" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"><i class="menu-icon fa fa-power-off"></i>Logout</a>
                            <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                        </li>
                        {{-- CD_QUICK_TABS_START --}}
                        
                        {{-- CD_QUICK_TABS_END --}}
                    @else
                        <li class="active">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('login') ? route('login') : './' }}"><i class="menu-icon fa fa-sign-in"></i>Login</a>
                        </li>
                    @endif
                </ul>
            </div>
        </nav>
    </aside>

    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        <!-- Header-->
        <header id="header" class="header">
            <div class="top-left">
                <div class="navbar-header">
                    <a class="navbar-brand" href="{{ $homeRoute }}">
                        @if($headerBrandLogo)
                            <img src="{{ $headerBrandLogo }}" alt="{{ $headerBrandName }}" class="cms-brand-logo">
                        @endif
                        <span class="font-weight-bold text-dark">{{ $headerBrandName }}</span>
                    </a>
                    <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
                </div>
            </div>
            <div class="top-right">
                <div class="header-menu">
                    <div class="user-area dropdown float-right">
                        <a href="" class="dropdown-toggle active d-flex align-items-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="badge badge-primary rounded-circle mr-2 d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:12px;">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                            @auth
                                <span class="d-none d-md-inline text-dark small font-weight-bold">{{ auth()->user()->name }}</span>
                            @endauth
                        </a>
                        <div class="user-menu dropdown-menu dropdown-menu-right">
                            @auth
                                <span class="nav-link disabled"><strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</span>
                            @endauth
                    @auth
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="nav-link btn btn-link text-left w-100"><i class="fa fa-power-off"></i> Logout</button>
                                </form>
                            @else
                                <a class="nav-link" href="{{ route('login') }}"><i class="fa fa-sign-in"></i> Login</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- /Header-->

        <!-- .content -->
        <div class="content">
            <div class="animated fadeIn">
                @auth
                    @endauth

                @if(session('success') && stripos((string) session('success'), 'logged in successfully') === false)<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(trim($__env->yieldContent('content')) !== '')
                    @yield('content')
                @else
                    <div class="card">
                        <div class="card-body">
                            <strong>Welcome, {{ auth()->user()->name ?? 'Guest' }}</strong>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <!-- /.content -->

        <div class="clearfix"></div>
        <!-- Footer -->
        
        <!-- /.site-footer -->
    </div>
    <!-- /#right-panel -->

    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
<script id="coredesk-single-active-tab">
document.addEventListener('DOMContentLoaded', function () {
    const navLinks = Array.from(document.querySelectorAll('aside a[href], .left-sidebar a[href], .sidebar a[href], #left-panel a[href]'))
        .filter(a => {
            const h = (a.getAttribute('href') || '').trim();
            return h && h !== '#' && !h.startsWith('javascript:');
        });

    // Clear pre-existing active classes so multiple items don't stay lit together
    navLinks.forEach(a => {
        a.classList.remove('active', 'cd-nav-active', 'cd-single-active');
        if (a.parentElement && a.parentElement.tagName === 'LI') {
            a.parentElement.classList.remove('active');
        }
    });

    const currentUrl = new URL(window.location.href);
    const currentPath = currentUrl.pathname.replace(/\/+$/, '') || '/';
    const currentRole = currentUrl.searchParams.get('role');

    let bestMatch = null;
    let bestScore = -1;

    navLinks.forEach(a => {
        let linkUrl;
        try {
            linkUrl = new URL(a.href, window.location.origin);
        } catch (e) {
            return;
        }
        const linkPath = linkUrl.pathname.replace(/\/+$/, '') || '/';
        const linkRole = linkUrl.searchParams.get('role');

        let score = -1;
        if (linkPath === currentPath) {
            if (currentRole) {
                if (linkRole === currentRole) {
                    score = 100;
                } else if (!linkRole) {
                    score = 40;
                }
            } else {
                score = !linkRole ? 100 : 20;
            }
        }

        if (score > bestScore) {
            bestScore = score;
            bestMatch = a;
        }
    });

    if (bestMatch && bestScore >= 40) {
        bestMatch.classList.add('cd-single-active');
        if (bestMatch.parentElement && bestMatch.parentElement.tagName === 'LI') {
            bestMatch.parentElement.classList.add('active');
        }
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.alert, .alert-success, .toast, div, p, span').forEach(function (el) {
    if (el.children.length === 0 && (el.textContent || '').trim().toLowerCase() === 'logged in successfully.') {
      el.classList.add('cd-hidden-login-toast');
      if (el.parentElement && el.parentElement.classList.contains('alert')) {
        el.parentElement.classList.add('cd-hidden-login-toast');
      }
    }
  });
});
</script>
@if(auth()->check() && auth()->user()->role === 'user')
<style id="cd-user-hide-header-v1">
  header#header.header { display: none !important; }
  aside.left-panel, .left-panel, #left-panel {
    top: 0 !important;
    height: 100vh !important;
  }
  .right-panel, #right-panel {
    margin-top: 0 !important;
    padding-top: 18px !important;
  }
</style>
@endif
<style id="cd-gold-sidebar-v4">
  :root {
    --cd-sidebar-w: 380px;
    --cd-gold: #f59e0b;
    --cd-gold-soft: #fde68a;
    --cd-navy-top: #0b132b;
    --cd-navy-bot: #132242;
    --cd-tab-light: #fef3c7;
    --cd-tab-light-hover: #fde68a;
    --cd-tab-dark-text: #0f172a;
  }

  aside.left-panel,
  .left-panel,
  #left-panel {
    position: fixed !important;
    top: 55px !important;
    left: 0 !important;
    bottom: 0 !important;
    width: var(--cd-sidebar-w) !important;
    min-width: var(--cd-sidebar-w) !important;
    max-width: var(--cd-sidebar-w) !important;
    height: calc(100vh - 55px) !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    background: linear-gradient(180deg, var(--cd-navy-top) 0%, var(--cd-navy-bot) 100%) !important;
    border-right: 1.5px solid rgba(245, 158, 11, 0.55) !important;
    box-shadow: 6px 0 24px rgba(11, 19, 43, 0.16) !important;
    z-index: 900 !important;
  }

  .right-panel,
  #right-panel {
    margin-left: var(--cd-sidebar-w) !important;
    width: calc(100% - var(--cd-sidebar-w)) !important;
    min-height: 100vh !important;
    background: #f3f6fb !important;
  }

  aside.left-panel .navbar,
  aside.left-panel .navbar-collapse,
  aside.left-panel #main-menu,
  aside.left-panel ul.navbar-nav {
    width: 100% !important;
    background: transparent !important;
    padding: 8px 0 18px 0 !important;
  }

  aside.left-panel .menu-title {
    color: var(--cd-gold-soft) !important;
    font-size: 11px !important;
    font-weight: 800 !important;
    letter-spacing: 0.08em !important;
    text-transform: uppercase !important;
    padding: 14px 16px 5px 16px !important;
    margin: 0 !important;
    white-space: nowrap !important;
  }

  aside.left-panel .navbar .navbar-nav > li {
    width: 100% !important;
    display: block !important;
  }

  /* Opposite light-gold box with crisp dark text across all menu items */
  aside.left-panel .navbar .navbar-nav > li > a,
  aside.left-panel .navbar .navbar-nav > li > a:link,
  aside.left-panel .navbar .navbar-nav > li > a:visited {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    color: var(--cd-tab-dark-text) !important;
    background: var(--cd-tab-light) !important;
    border: 1.5px solid #f59e0b !important;
    border-left: 4px solid #b45309 !important;
    border-radius: 10px !important;
    margin: 5px 12px !important;
    padding: 10px 14px !important;
    font-size: 13.5px !important;
    font-weight: 700 !important;
    line-height: 1.25 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    transition: all 0.16s ease !important;
  }

  aside.left-panel .navbar .navbar-nav > li > a i.menu-icon {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 26px !important;
    height: 26px !important;
    border-radius: 7px !important;
    background: #0f172a !important;
    color: #fde047 !important;
    font-size: 12.5px !important;
    flex-shrink: 0 !important;
  }

  aside.left-panel .navbar .navbar-nav > li > a:hover {
    background: var(--cd-tab-light-hover) !important;
    border-color: #d97706 !important;
    color: #020617 !important;
    transform: translateX(2px);
  }

  /* Active tab: deep navy box with bright gold text */
  aside.left-panel .navbar .navbar-nav > li.active > a,
  aside.left-panel .navbar .navbar-nav > li > a.active {
    background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%) !important;
    border: 1.5px solid #fde047 !important;
    border-left: 4px solid #f59e0b !important;
    color: #fde047 !important;
    font-weight: 800 !important;
    box-shadow: 0 0 16px rgba(245, 158, 11, 0.35) !important;
  }

  aside.left-panel .navbar .navbar-nav > li.active > a i.menu-icon,
  aside.left-panel .navbar .navbar-nav > li > a.active i.menu-icon {
    background: #fde047 !important;
    color: #0f172a !important;
  }

  @media (max-width: 991px) {
    aside.left-panel,
    .left-panel,
    #left-panel {
      position: static !important;
      width: 100% !important;
      min-width: 100% !important;
      max-width: 100% !important;
      height: auto !important;
    }
    .right-panel,
    #right-panel {
      margin-left: 0 !important;
      width: 100% !important;
    }
  }
</style>
<style id="cd-active-tab-fix">
  aside.left-panel .navbar .navbar-nav > li.active > a,
  aside.left-panel .navbar .navbar-nav > li.active > a *,
  aside.left-panel .navbar .navbar-nav > li > a.active,
  aside.left-panel .navbar .navbar-nav > li > a.active * {
    color: #fde047 !important;
    opacity: 1 !important;
  }
</style>
<style id="cd-sidebar-width-380">
  :root {
    --cd-sidebar-w: 380px;
  }

  @media (min-width: 992px) {
    aside.left-panel,
    .left-panel,
    #left-panel {
      width: 380px !important;
      min-width: 380px !important;
      max-width: 380px !important;
    }

    .right-panel,
    #right-panel {
      margin-left: 380px !important;
      width: calc(100% - 380px) !important;
    }
  }
</style>
<style id="cd-tab-polished-v1">
  aside.left-panel .navbar .navbar-nav > li > a,
  aside.left-panel .navbar .navbar-nav > li > a:link,
  aside.left-panel .navbar .navbar-nav > li > a:visited,
  aside.left-panel .navbar .navbar-nav > li > a > span,
  aside.left-panel #main-menu > ul > li > a,
  aside.left-panel #main-menu > ul > li > a > span {
    background: transparent !important;
    background-image: none !important;
    -webkit-background-clip: border-box !important;
    background-clip: border-box !important;
    -webkit-text-fill-color: #f1f5f9 !important;
    color: #f1f5f9 !important;
    text-shadow: none !important;
    font-size: 14.5px !important;
    font-weight: 600 !important;
    letter-spacing: 0.01em !important;
    opacity: 1 !important;
  }

  aside.left-panel .navbar .navbar-nav > li > a,
  aside.left-panel #main-menu > ul > li > a {
    background-color: rgba(255, 255, 255, 0.06) !important;
    border-color: rgba(186, 230, 253, 0.28) !important;
  }

  aside.left-panel .navbar .navbar-nav > li > a:hover,
  aside.left-panel #main-menu > ul > li > a:hover {
    background-color: rgba(186, 230, 253, 0.16) !important;
    border-color: #7dd3fc !important;
    -webkit-text-fill-color: #e0f2fe !important;
    color: #e0f2fe !important;
  }

  aside.left-panel .navbar .navbar-nav > li.active > a,
  aside.left-panel .navbar .navbar-nav > li.active > a > span,
  aside.left-panel .navbar .navbar-nav > li > a.active,
  aside.left-panel .navbar .navbar-nav > li > a.active > span,
  aside.left-panel #main-menu > ul > li.active > a,
  aside.left-panel #main-menu > ul > li > a.active {
    background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%) !important;
    border: 1.5px solid #fbbf24 !important;
    border-left: 4px solid #f59e0b !important;
    -webkit-text-fill-color: #fbbf24 !important;
    color: #fbbf24 !important;
    font-weight: 700 !important;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.28) !important;
  }
</style>
<style id="cd-gold-borders-headings">
  /* Section headings: bigger, bolder, high-contrast gold */
  aside.left-panel .menu-title,
  aside.left-panel li.menu-title,
  aside.left-panel .navbar .navbar-nav > li.menu-title,
  #left-panel .menu-title {
    color: #fbbf24 !important;
    -webkit-text-fill-color: #fbbf24 !important;
    font-size: 13.5px !important;
    font-weight: 800 !important;
    letter-spacing: 0.1em !important;
    text-transform: uppercase !important;
    padding: 16px 16px 6px 16px !important;
    margin: 6px 0 2px 0 !important;
    border-bottom: 1px solid rgba(251, 191, 36, 0.28) !important;
    opacity: 1 !important;
  }

  /* All sidebar tabs: golden border all around + crisp left accent */
  aside.left-panel .navbar .navbar-nav > li > a,
  aside.left-panel .navbar .navbar-nav > li > a:link,
  aside.left-panel .navbar .navbar-nav > li > a:visited,
  aside.left-panel #main-menu > ul > li > a {
    border: 1.5px solid #eab308 !important;
    border-left: 4px solid #fbbf24 !important;
    border-radius: 10px !important;
    box-shadow: inset 0 0 0 1px rgba(254, 240, 138, 0.14) !important;
  }

  aside.left-panel .navbar .navbar-nav > li > a:hover,
  aside.left-panel #main-menu > ul > li > a:hover {
    border-color: #fde047 !important;
    border-left-color: #fef08a !important;
    box-shadow: 0 0 12px rgba(250, 204, 21, 0.22) !important;
  }

  aside.left-panel .navbar .navbar-nav > li.active > a,
  aside.left-panel .navbar .navbar-nav > li > a.active,
  aside.left-panel #main-menu > ul > li.active > a,
  aside.left-panel #main-menu > ul > li > a.active {
    border: 1.8px solid #fde047 !important;
    border-left: 5px solid #facc15 !important;
    box-shadow: 0 0 16px rgba(250, 204, 21, 0.35) !important;
  }
</style>
</body>
</html>
