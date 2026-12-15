<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Ela Admin - CMS</title>
    <meta name="description" content="Ela Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('assets/css/cs-skin-elastic.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="apple-touch-icon" href="https://i.imgur.com/QRAUqs9.png">
    <link rel="shortcut icon" href="https://i.imgur.com/QRAUqs9.png">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.0/css/flag-icon.min.css">

    <link href="https://cdn.jsdelivr.net/npm/chartist@0.11.0/dist/chartist.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/jqvmap@1.5.1/dist/jqvmap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/weathericons@2.1.0/css/weather-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.9.0/dist/fullcalendar.min.css" rel="stylesheet" />

    <style>
        #weatherWidget .currentDesc {
            color: #ffffff!important;
        }
        .traffic-chart {
            min-height: 335px;
        }
        #flotPie1 {
            height: 150px;
        }
        #flotPie1 td {
            padding: 3px;
        }
        #flotPie1 table {
            top: 20px!important;
            right: -10px!important;
        }
        .chart-container {
            display: table;
            min-width: 270px;
            text-align: left;
            padding-top: 10px;
            padding-bottom: 10px;
        }
        #flotLine5 {
            height: 105px;
        }
        #flotBarChart {
            height: 150px;
        }
        #cellPaiChart {
            height: 160px;
        }
        .user-area .user-avatar {
            width: 36px;
            height: 36px;
            object-fit: cover;
        }
        .user-area .dropdown-toggle::after {
            display: none;
        }
        .stat-widget-five .stat-text {
            font-size: 24px;
            font-weight: 600;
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
    @endphp

    <!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    @if($role === 'super_admin')
                        <li class="{{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
                            <a href="{{ $homeRoute }}"><i class="menu-icon fa fa-laptop"></i>Dashboard</a>
                        </li>

                        <li class="menu-title">Company Management</li>

                        <li class="{{ request()->routeIs('super-admin.companies.index') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('super-admin.companies.index') ? route('super-admin.companies.index') : '#' }}">
                                <i class="menu-icon fa fa-building"></i>Companies
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('super-admin.companies.create') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('super-admin.companies.create') ? route('super-admin.companies.create') : '#' }}">
                                <i class="menu-icon fa fa-plus-square"></i>Create Company
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('super-admin.users.index') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('super-admin.users.index') ? route('super-admin.users.index') : '#' }}">
                                <i class="menu-icon fa fa-users"></i>Users (On-Demand)
                            </a>
                        </li>

                        <li class="menu-title">Tenant Operations</li>

                        <li class="{{ request()->routeIs('company-admin.services.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.services.index') ? route('company-admin.services.index') : '#' }}">
                                <i class="menu-icon fa fa-cogs"></i>Services
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('company-admin.technicians.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.technicians.index') ? route('company-admin.technicians.index') : '#' }}">
                                <i class="menu-icon fa fa-wrench"></i>Technicians
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('company-admin.complaints.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.complaints.index') ? route('company-admin.complaints.index') : '#' }}">
                                <i class="menu-icon fa fa-exclamation-circle"></i>Complaints
                            </a>
                        </li>

                        <li class="menu-title">Account</li>

                        <li>
                            <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                                <i class="menu-icon fa fa-power-off"></i>Logout
                            </a>
                            <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @elseif(in_array($role, ['company_admin', 'staff', 'user']))
                        <li class="{{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
                            <a href="{{ $homeRoute }}"><i class="menu-icon fa fa-laptop"></i>Dashboard</a>
                        </li>

                        <li class="menu-title">Operations</li>

                        <li class="{{ request()->routeIs('company-admin.services.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.services.index') ? route('company-admin.services.index') : '#' }}">
                                <i class="menu-icon fa fa-cogs"></i>Services
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('company-admin.technicians.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.technicians.index') ? route('company-admin.technicians.index') : '#' }}">
                                <i class="menu-icon fa fa-wrench"></i>Technicians
                            </a>
                        </li>

                        <li class="{{ request()->routeIs('company-admin.complaints.*') ? 'active' : '' }}">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.complaints.index') ? route('company-admin.complaints.index') : '#' }}">
                                <i class="menu-icon fa fa-exclamation-circle"></i>Complaints
                            </a>
                        </li>

                        <li class="menu-title">Account</li>

                        <li>
                            <a href="#" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();">
                                <i class="menu-icon fa fa-power-off"></i>Logout
                            </a>
                            <form id="sidebar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @else
                        <li class="active">
                            <a href="{{ \Illuminate\Support\Facades\Route::has('login') ? route('login') : './' }}">
                                <i class="menu-icon fa fa-sign-in"></i>Login
                            </a>
                        </li>
                    @endif
                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside>
    <!-- /#left-panel -->

    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        <!-- Header-->
        <header id="header" class="header">
            <div class="top-left">
                <div class="navbar-header">
                    <a class="navbar-brand" href="{{ $homeRoute }}">
                        <span class="font-weight-bold text-dark">CMS Admin</span>
                    </a>
                    <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
                </div>
            </div>
            <div class="top-right">
                <div class="header-menu">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle active d-flex align-items-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="user-avatar rounded-circle mr-2" src="{{ asset('images/admin.jpg') }}" alt="Avatar">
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
                    @php
                        $hasCompanies = \Illuminate\Support\Facades\Schema::hasTable('companies');
                        $companyCount = $hasCompanies ? \App\Models\Company::count() : 0;
                        $activeCompanies = ($hasCompanies && \Illuminate\Support\Facades\Schema::hasColumn('companies', 'status'))
                            ? \App\Models\Company::where('status', 'active')->count()
                            : 0;
                        $suspendedCompanies = ($hasCompanies && \Illuminate\Support\Facades\Schema::hasColumn('companies', 'status'))
                            ? \App\Models\Company::where('status', 'suspended')->count()
                            : 0;

                        $userCompanyId = auth()->check() ? auth()->user()->company_id : null;

                        $servicesCount = \Illuminate\Support\Facades\Schema::hasTable('services')
                            ? (($role === 'company_admin' && $userCompanyId && \Illuminate\Support\Facades\Schema::hasColumn('services', 'company_id'))
                                ? \App\Models\Service::where('company_id', $userCompanyId)->count()
                                : \App\Models\Service::count())
                            : 0;

                        $techniciansCount = \Illuminate\Support\Facades\Schema::hasTable('technicians')
                            ? (($role === 'company_admin' && $userCompanyId && \Illuminate\Support\Facades\Schema::hasColumn('technicians', 'company_id'))
                                ? \App\Models\Technician::where('company_id', $userCompanyId)->count()
                                : \App\Models\Technician::count())
                            : 0;

                        $complaintsCount = \Illuminate\Support\Facades\Schema::hasTable('complaints')
                            ? (($role === 'company_admin' && $userCompanyId && \Illuminate\Support\Facades\Schema::hasColumn('complaints', 'company_id'))
                                ? \App\Models\Complaint::where('company_id', $userCompanyId)->count()
                                : \App\Models\Complaint::count())
                            : 0;

                        $recentCompanies = ($hasCompanies && $role === 'super_admin')
                            ? \App\Models\Company::latest()->take(5)->get()
                            : collect();
                    @endphp

                    @if($role === 'super_admin')
                        <div class="row">
                            <div class="col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="stat-widget-five">
                                            <div class="stat-icon dib flat-color-1">
                                                <i class="pe-7f-shopbag"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="text-left dib">
                                                    <div class="stat-text">{{ $companyCount }}</div>
                                                    <div class="stat-heading">Total Businesses</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="stat-widget-five">
                                            <div class="stat-icon dib flat-color-2">
                                                <i class="pe-7f-check"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="text-left dib">
                                                    <div class="stat-text">{{ $activeCompanies }}</div>
                                                    <div class="stat-heading">Active Businesses</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="stat-widget-five">
                                            <div class="stat-icon dib flat-color-4">
                                                <i class="pe-7f-attention"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="text-left dib">
                                                    <div class="stat-text">{{ $servicesCount }} / 10 / 10</div>
                                                    <div class="stat-heading">Service Limit (Max 10)</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="stat-widget-five">
                                            <div class="stat-icon dib flat-color-3">
                                                <i class="pe-7f-tools"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="text-left dib">
                                                    <div class="stat-text">{{ $complaintsCount }}</div>
                                                    <div class="stat-heading">Complaints</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="stat-widget-five">
                                            <div class="stat-icon dib flat-color-1">
                                                <i class="pe-7f-config"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="text-left dib">
                                                    <div class="stat-text">{{ $servicesCount }} / 10</div>
                                                    <div class="stat-heading">Services</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="stat-widget-five">
                                            <div class="stat-icon dib flat-color-2">
                                                <i class="pe-7f-users"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="text-left dib">
                                                    <div class="stat-text">{{ $techniciansCount }}</div>
                                                    <div class="stat-heading">Employees</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="stat-widget-five">
                                            <div class="stat-icon dib flat-color-3">
                                                <i class="pe-7f-tools"></i>
                                            </div>
                                            <div class="stat-content">
                                                <div class="text-left dib">
                                                    <div class="stat-text">{{ $complaintsCount }}</div>
                                                    <div class="stat-heading">Complaints</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-lg-7">
                            <div class="card">
                                <div class="card-header">
                                    <strong>Quick Actions</strong>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted mb-3">
                                        Logged in as <strong>{{ auth()->user()->name ?? 'Guest' }}</strong> ({{ $role ?? 'guest' }}).
                                    </p>

                                    @if($role === 'super_admin')
                                        <a href="{{ \Illuminate\Support\Facades\Route::has('super-admin.companies.create') ? route('super-admin.companies.create') : '#' }}" class="btn btn-primary btn-sm mr-2 mb-2">
                                            <i class="fa fa-plus"></i> Create Company
                                        </a>
                                        <a href="{{ \Illuminate\Support\Facades\Route::has('super-admin.companies.index') ? route('super-admin.companies.index') : '#' }}" class="btn btn-info btn-sm mr-2 mb-2">
                                            <i class="fa fa-building"></i> Manage Companies & Status
                                        </a>
                                        <a href="{{ \Illuminate\Support\Facades\Route::has('super-admin.users.index') ? route('super-admin.users.index') : '#' }}" class="btn btn-secondary btn-sm mb-2">
                                            <i class="fa fa-users"></i> Users (On-Demand)
                                        </a>
                                    @endif

                                    <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.services.index') ? route('company-admin.services.index') : '#' }}" class="btn btn-outline-dark btn-sm mr-2 mb-2">
                                        Services ({{ $servicesCount }} / 10)
                                    </a>
                                    <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.technicians.index') ? route('company-admin.technicians.index') : '#' }}" class="btn btn-outline-dark btn-sm mr-2 mb-2">
                                        Technicians ({{ $techniciansCount }})
                                    </a>
                                    <a href="{{ \Illuminate\Support\Facades\Route::has('company-admin.complaints.index') ? route('company-admin.complaints.index') : '#' }}" class="btn btn-outline-dark btn-sm mb-2">
                                        Complaints ({{ $complaintsCount }})
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            @if($role === 'super_admin')
                                <div class="card">

                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <strong>Recent Companies</strong>
                                        @if(\Illuminate\Support\Facades\Route::has('super-admin.companies.index'))
                                            <a href="{{ route('super-admin.companies.index') }}" class="small">View All</a>
                                        @endif
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Company</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($recentCompanies as $recent)
                                                        <tr>
                                                            <td>
                                                                @if(\Illuminate\Support\Facades\Route::has('super-admin.companies.show'))
                                                                    <a href="{{ route('super-admin.companies.show', $recent->id) }}">{{ $recent->name }}</a>
                                                                @else
                                                                    {{ $recent->name }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $badgeClass = match($recent->status) {
                                                                        'active' => 'badge-success',
                                                                        'suspended' => 'badge-danger',
                                                                        default => 'badge-secondary',
                                                                    };
                                                                @endphp
                                                                <span class="badge {{ $badgeClass }}">{{ ucfirst($recent->status) }}</span>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="2" class="text-center text-muted py-3">No companies yet.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                </div>
        </div>
        <!-- /.content -->

        <div class="clearfix"></div>
        <!-- Footer -->
        <footer class="site-footer">
            <div class="footer-inner bg-white">
                <div class="row">
                    <div class="col-sm-6">
                        Copyright © {{ date('Y') }} Ela Admin
                    </div>
                </div>
            </div>
        </footer>
        <!-- /.site-footer -->
    </div>
    <!-- /#right-panel -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>

    <!-- Chart js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.7.3/dist/Chart.bundle.min.js"></script>

    <!-- Chartist Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chartist@0.11.0/dist/chartist.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartist-plugin-legend@0.6.2/chartist-plugin-legend.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/jquery.flot@0.8.3/jquery.flot.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flot-pie@1.0.0/src/jquery.flot.pie.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flot-spline@0.0.1/js/jquery.flot.spline.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/simpleweather@3.1.0/jquery.simpleWeather.min.js"></script>
    <script src="{{ asset('assets/js/init/weather-init.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/moment@2.22.2/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.9.0/dist/fullcalendar.min.js"></script>
    <script src="{{ asset('assets/js/init/fullcalendar-init.js') }}"></script>

    <!--Local Stuff-->
    <script>
        jQuery(document).ready(function($) {
            "use strict";

            if ($('#flotPie1').length) {
                var piedata = [
                    { label: "Desktop visits", data: [[1,32]], color: '#5c6bc0'},
                    { label: "Tab visits", data: [[1,33]], color: '#ef5350'},
                    { label: "Mobile visits", data: [[1,35]], color: '#66bb6a'}
                ];

                $.plot('#flotPie1', piedata, {
                    series: {
                        pie: {
                            show: true,
                            radius: 1,
                            innerRadius: 0.65,
                            label: {
                                show: true,
                                radius: 2/3,
                                threshold: 1
                            },
                            stroke: {
                                width: 0
                            }
                        }
                    },
                    grid: {
                        hoverable: true,
                        clickable: true
                    }
                });
            }

            if ($('#cellPaiChart').length) {
                var cellPaiChart = [
                    { label: "Direct Sell", data: [[1,65]], color: '#5b83de'},
                    { label: "Channel Sell", data: [[1,35]], color: '#00bfa5'}
                ];
                $.plot('#cellPaiChart', cellPaiChart, {
                    series: {
                        pie: {
                            show: true,
                            stroke: {
                                width: 0
                            }
                        }
                    },
                    legend: {
                        show: false
                    },
                    grid: {
                        hoverable: true,
                        clickable: true
                    }
                });
            }

            if ($('#flotLine5').length) {
                var newCust = [[0, 3], [1, 5], [2,4], [3, 7], [4, 9], [5, 3], [6, 6], [7, 4], [8, 10]];
                $.plot($('#flotLine5'),[{
                    data: newCust,
                    label: 'New Data Flow',
                    color: '#fff'
                }], {
                    series: {
                        lines: {
                            show: true,
                            lineColor: '#fff',
                            lineWidth: 2
                        },
                        points: {
                            show: true,
                            fill: true,
                            fillColor: "#ffffff",
                            symbol: "circle",
                            radius: 3
                        },
                        shadowSize: 0
                    },
                    points: { show: true },
                    legend: { show: false },
                    grid: { show: false }
                });
            }

            if ($('#TrafficChart').length) {
                var ctx = document.getElementById( "TrafficChart" );
                ctx.height = 150;
                var myChart = new Chart( ctx, {
                    type: 'line',
                    data: {
                        labels: [ "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul" ],
                        datasets: [
                        {
                            label: "Visit",
                            borderColor: "rgba(4, 73, 203,.09)",
                            borderWidth: "1",
                            backgroundColor: "rgba(4, 73, 203,.5)",
                            data: [ 0, 2900, 5000, 3300, 6000, 3250, 0 ]
                        },
                        {
                            label: "Bounce",
                            borderColor: "rgba(245, 23, 66, 0.9)",
                            borderWidth: "1",
                            backgroundColor: "rgba(245, 23, 66,.5)",
                            pointHighlightStroke: "rgba(245, 23, 66,.5)",
                            data: [ 0, 4200, 4500, 1600, 4200, 1500, 4000 ]
                        },
                        {
                            label: "Targeted",
                            borderColor: "rgba(40, 169, 46, 0.9)",
                            borderWidth: "1",
                            backgroundColor: "rgba(40, 169, 46, .5)",
                            pointHighlightStroke: "rgba(40, 169, 46,.5)",
                            data: [1000, 5200, 3600, 2600, 4200, 5300, 0 ]
                        }
                        ]
                    },
                    options: {
                        responsive: true,
                        tooltips: { mode: 'index', intersect: false },
                        hover: { mode: 'nearest', intersect: true }
                    }
                });
            }

            if ($('#flotBarChart').length) {
                $.plot("#flotBarChart", [{
                    data: [[0, 18], [2, 8], [4, 5], [6, 13],[8,5], [10,7],[12,4], [14,6],[16,15], [18, 9],[20,17], [22,7],[24,4], [26,9],[28,11]],
                    bars: { show: true, lineWidth: 0, fillColor: '#ffffff8a' }
                }], {
                    grid: { show: false }
                });
            }
        });
    </script>
</body>
</html>
