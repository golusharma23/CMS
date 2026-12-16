<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@if(auth()->check() && auth()->user()->role === 'super_admin')Super Admin - CoreDesk @else CoreDesk - CMS @endif</title>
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
                    @if($role === 'super_admin')
                        <li class="menu-title">Dashboard</li>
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
                            <a href="{{ route('super-admin.companies.index') }}"><i class="menu-icon fa fa-cogs"></i>Services</a>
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
                            <a href="{{ route('super-admin.dashboard') }}#recent-complaints"><i class="menu-icon fa fa-exclamation-circle"></i>Complaints</a>
                        </li>

                        <li class="menu-title">Account</li>
                        @if(\Illuminate\Support\Facades\Route::has('super-admin.profile.edit'))
                            <li class="{{ request()->routeIs('super-admin.profile.*') ? 'active' : '' }}">
                                <a href="{{ route('super-admin.profile.edit') }}"><i class="menu-icon fa fa-id-card"></i>Profile</a>
                            </li>
                        @endif
                        <li>
                            <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"><i class="menu-icon fa fa-power-off"></i>Logout</a>
                            <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                        </li>
                    @elseif($role === 'company_admin')
                        <li class="menu-title">Dashboard</li>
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
                            <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"><i class="menu-icon fa fa-power-off"></i>Logout</a>
                            <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                        </li>
                    @elseif(in_array($role, ['staff', 'user']))
                        <li class="menu-title">Dashboard</li>
                        <li class="{{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                            <a href="{{ $homeRoute }}"><i class="menu-icon fa fa-laptop"></i>Dashboard</a>
                        </li>

                        <li class="menu-title">Account</li>
                        <li>
                            <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();"><i class="menu-icon fa fa-power-off"></i>Logout</a>
                            <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                        </li>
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
                        <a href="#" class="dropdown-toggle active d-flex align-items-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                    <div class="ela-clean-bar d-flex flex-wrap justify-content-between align-items-center">
                        <div class="d-flex flex-wrap align-items-center">
                            <a href="{{ $homeRoute }}" class="btn btn-sm btn-primary mr-2 py-0 px-2" style="font-size: 12px;">
                                <i class="fa fa-laptop"></i> Dashboard
                            </a>
                    <span class="badge mr-1">Services: {{ $servicesCount }}</span>
                            <span class="badge mr-1">Employees: {{ $employeesCount }}</span>
                            <span class="badge mr-1">Customers: {{ $customersCount }}</span>
                            <span class="badge">Complaints: {{ $complaintsCount }}</span>
                        </div>
                        <div class="small text-muted">
                            CoreDesk  <strong>{{ $role }}</strong>
                        </div>
                    </div>
                @endauth

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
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
</body>
</html>
