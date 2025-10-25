<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Laundry Management System - @yield('title')</title>

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            color: #2d3748;
            line-height: 1.6;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #1a202c 0%, #2d3748 100%);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-header img {
            max-width: 160px;
            height: auto;
            transition: all 0.3s ease;
            filter: brightness(1.1);
        }

        .sidebar.collapsed .sidebar-header img {
            max-width: 40px;
        }

        

        .sidebar-meta {
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            margin: 16px 20px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar.collapsed .sidebar-meta {
            display: none;
        }

        .meta-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .meta-body {
            flex: 1;
            color: white;
        }

        .meta-body .day {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .clock-row {
            display: flex;
            align-items: baseline;
            gap: 4px;
            margin-bottom: 4px;
        }

        .clock {
            font-size: 18px;
            font-weight: 600;
            font-family: 'Courier New', monospace;
        }

        .ampm {
            font-size: 12px;
            opacity: 0.8;
        }

        .holiday {
            font-size: 12px;
            color: #fbb6ce;
            background: rgba(251, 182, 206, 0.1);
            padding: 4px 8px;
            border-radius: 6px;
            margin-top: 4px;
        }

        .nav {
            padding: 20px 0;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 24px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-radius: 0;
            position: relative;
            font-weight: 500;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .nav-link.active {
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: white;
            border-radius: 0 2px 2px 0;
        }

        .nav-link i {
            font-size: 18px;
            width: 24px;
            margin-right: 16px;
            text-align: center;
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 14px;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        /* Header Styles */
        .header {
            position: fixed;
            top: 0;
            right: 0;
            left: 280px;
            height: 70px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            padding: 0 24px;
            z-index: 999;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .header.sidebar-hidden {
            left: 80px;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        /* Animated hamburger button */
        .hamburger {
            display: none;
            background: none;
            border: none;
            width: 44px;
            height: 44px;
            padding: 8px;
            border-radius: 10px;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .hamburger:focus {
            outline: 3px solid rgba(102,126,234,0.18);
            outline-offset: 2px;
        }

        .hamburger .bars {
            position: relative;
            width: 24px;
            height: 16px;
            display: inline-block;
        }

        .hamburger .bar {
            position: absolute;
            left: 0;
            right: 0;
            height: 2px;
            background: #4a5568;
            border-radius: 2px;
            transition: transform 260ms cubic-bezier(.4,0,.2,1), opacity 180ms ease, top 260ms cubic-bezier(.4,0,.2,1);
        }

        .hamburger .bar--top {
            top: 0;
        }

        .hamburger .bar--mid {
            top: 7px;
        }

        .hamburger .bar--bot {
            top: 14px;
        }

        /* Active state transforms to X */
        .hamburger.is-active .bar--top {
            transform: translateY(7px) rotate(45deg);
        }

        .hamburger.is-active .bar--mid {
            opacity: 0;
            transform: scaleX(0.8);
        }

        .hamburger.is-active .bar--bot {
            transform: translateY(-7px) rotate(-45deg);
        }

        .hamburger:hover .bar {
            background: #2d3748;
        }

        .user-info .name {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
        }

        .user-info .role {
            font-size: 14px;
            color: #718096;
            background: #f7fafc;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        .profile-container {
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
        }

        .notification-bell {
            position: relative;
            width: 40px;
            height: 40px;
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #4a5568;
        }

        .notification-bell:hover {
            background: #edf2f7;
            border-color: #cbd5e0;
            transform: scale(1.05);
        }

        .notification-count {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #e53e3e;
            color: white;
            font-size: 10px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
        }

        .notification-dropdown {
            position: absolute;
            top: 50px;
            right: 0;
            width: 320px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid #e2e8f0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1001;
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .notification-item {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            border-bottom: 1px solid #f7fafc;
            text-decoration: none;
            color: #2d3748;
            transition: all 0.3s ease;
        }

        .notification-item:hover {
            background: #f7fafc;
            color: #2d3748;
        }

        .notification-item i {
            margin-right: 12px;
            font-size: 16px;
            color: #667eea;
        }

        .notification-priority {
            background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
            border-left: 4px solid #e53e3e;
        }

        .notification-empty {
            padding: 20px;
            text-align: center;
            color: #718096;
            font-style: italic;
        }

        .header-profile-pic,
        .header-profile-default {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #e2e8f0;
        }

        .header-profile-pic:hover,
        .header-profile-default:hover {
            transform: scale(1.05);
            border-color: #667eea;
        }

        .header-profile-default {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .logout-dropdown {
            position: absolute;
            top: 50px;
            right: 0;
            width: 200px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid #e2e8f0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1001;
        }

        .logout-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .logout-btn {
            width: 100%;
            padding: 12px 16px;
            background: none;
            border: none;
            color: #e53e3e;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin: 4px;
        }

        .logout-btn:hover {
            background: #fed7d7;
        }

        /* Main Content */
        main {
            margin-left: 280px;
            margin-top: 70px;
            padding: 24px;
            min-height: calc(100vh - 70px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        main.sidebar-hidden {
            margin-left: 80px;
        }

        /* Mobile Styles */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .sidebar.collapsed {
                width: 280px;
            }

            .header {
                left: 0;
            }

            .header.sidebar-hidden {
                left: 0;
            }

            .hamburger {
                display: block;
            }

            .user-info .name,
            .user-info .role {
                display: none;
            }

            main {
                margin-left: 0;
                padding: 16px;
            }

            main.sidebar-hidden {
                margin-left: 0;
            }

            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }

            .sidebar-backdrop.active {
                opacity: 1;
                visibility: visible;
            }
        }

        /* Scrollbar Styling */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Animation for smooth transitions */
        .nav-link,
        .sidebar-toggle,
        .notification-bell,
        .header-profile-pic,
        .header-profile-default {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Flash popup styles */
        .flash-popup {
            position: fixed;
            right: 24px;
            top: 90px;
            z-index: 1100;
            min-width: 260px;
            max-width: 420px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            color: #fff; /* white text */
            overflow: hidden;
            transform: translateY(-8px);
            opacity: 0;
            pointer-events: none;
            transition: transform 260ms cubic-bezier(.4,0,.2,1), opacity 240ms ease;
        }

        .flash-popup.flash-success { background: linear-gradient(90deg, #16a34a, #059669); }
        .flash-popup.flash-error { background: linear-gradient(90deg, #dc2626, #b91c1c); }
        .flash-popup.flash-info { background: linear-gradient(90deg, #2563eb, #1e40af); }

        .flash-popup.show {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .flash-body { display: flex; align-items: center; gap: 12px; padding: 12px 14px; }
        .flash-content { flex: 1; font-weight: 600; font-size: 14px; line-height: 1.3; }
        .flash-close { background: transparent; border: none; color: rgba(255,255,255,0.95); font-size: 20px; cursor: pointer; padding: 4px 8px; border-radius: 6px; }
        .flash-close:focus { outline: 2px solid rgba(255,255,255,0.18); }
    </style>
</head>
<body>
    {{-- Flash messages (popup) --}}
    @includeIf('partials.flash')
    <div class="sidebar active" id="sidebar" role="navigation" aria-label="Main navigation" aria-hidden="false">
        <div class="sidebar-header">
            <img src="{{ asset('images/labamaxlogo.png') }}" alt="Laundry Management System Logo" class="img-fluid" />
            <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Toggle sidebar" aria-expanded="true">
            </button>
        </div>
            @php
                use Carbon\Carbon;
                $today = Carbon::now();
                $year = $today->year;
                $holidays = [
                    ['name' => "New Year's Day", 'date' => "$year-01-01"],
                    ['name' => 'Chinese New Year', 'date' => "$year-01-29"],
                    ['name' => 'EDSA People Power Revolution Anniversary', 'date' => "$year-02-25"],
                    ['name' => 'Araw ng Kagitingan', 'date' => "$year-04-09"],
                    ['name' => 'Maundy Thursday', 'date' => "$year-04-17"],
                    ['name' => 'Good Friday', 'date' => "$year-04-18"],
                    ['name' => 'Labor Day', 'date' => "$year-05-01"],
                    ['name' => 'Independence Day', 'date' => "$year-06-12"],
                    ['name' => 'Eid al-Fitr', 'date' => "$year-03-31"],
                    ['name' => 'Eid al-Adha', 'date' => "$year-06-06"],
                    ['name' => 'Ninoy Aquino Day', 'date' => "$year-08-21"],
                    ['name' => 'National Heroes Day', 'date' => "$year-08-25"],
                    ['name' => "All Saints' Day", 'date' => "$year-11-01"],
                    ['name' => 'Bonifacio Day', 'date' => "$year-11-30"],
                    ['name' => 'Christmas Day', 'date' => "$year-12-25"],
                    ['name' => 'Rizal Day', 'date' => "$year-12-30"],
                    ['name' => "All Souls' Day", 'date' => "$year-11-02"],
                    ['name' => 'Christmas Eve', 'date' => "$year-12-24"],
                    ['name' => "New Year's Eve", 'date' => "$year-12-31"],
                ];
                $holidays = collect($holidays)->map(function($h){
                    return ['name' => $h['name'], 'date' => Carbon::parse($h['date'])->format('Y-m-d')];
                });
                $todayStr = $today->format('Y-m-d');
                $todayHoliday = $holidays->firstWhere('date', $todayStr);
                // Default working hours - adjust if you have branch-specific settings
                $workingHours = '8:00 AM - 6:00 PM';
            @endphp

            <div class="sidebar-meta" aria-hidden="false" role="region" aria-label="Date and time">
                <div class="meta-icon" aria-hidden="true"><i class="bi bi-calendar2-week-fill"></i></div>
                <div class="meta-body">
                    <div class="day">{{ $today->format('l, F j, Y') }}</div>
                    <div class="clock-row">
                        <div class="clock" id="sidebarClockTime">{{ now()->format('g:i:s') }}</div>
                        <div class="ampm" id="sidebarClockAmPm">{{ now()->format('A') }}</div>
                    </div>
                    @if($todayHoliday)
                        <div class="holiday" title="Holiday">{{ $todayHoliday['name'] }}</div>
                    @endif
                </div>
            </div>

            <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" aria-current="{{ Request::routeIs('dashboard') ? 'page' : '' }}">
                    <i class="bi bi-house-fill" aria-hidden="true"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::routeIs('transactions.index') ? 'active' : '' }}" href="{{ route('transactions.index') }}" aria-current="{{ Request::routeIs('transactions.index') ? 'page' : '' }}">
                    <i class="bi bi-currency-exchange" aria-hidden="true"></i>
                    <span>Transactions</span>
                </a>
            </li>
            @auth
            <li class="nav-item">
                @if (auth()->user()->role === 'staff')
                    <a class="nav-link {{ Request::routeIs('daily-submissions.create') ? 'active' : '' }}" href="{{ route('daily-submissions.create') }}" aria-current="{{ Request::routeIs('daily-submissions.create') ? 'page' : '' }}">
                        <i class="bi bi-journal-plus" aria-hidden="true"></i>
                        <span>Daily Submission</span>
                    </a>
                @elseif (auth()->user()->role === 'admin')
                    <a class="nav-link {{ Request::routeIs('daily-submissions.index') ? 'active' : '' }}" href="{{ route('daily-submissions.index') }}" aria-current="{{ Request::routeIs('daily-submissions.index') ? 'page' : '' }}">
                        <i class="bi bi-journals" aria-hidden="true"></i>
                        <span>Daily Submissions</span>
                    </a>
                @endif
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::routeIs('inventory.index') ? 'active' : '' }}" href="{{ route('inventory.index') }}" aria-current="{{ Request::routeIs('inventory.index') ? 'page' : '' }}">
                    <i class="bi bi-boxes" aria-hidden="true"></i>
                    <span>Inventory</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::routeIs('customers.index') ? 'active' : '' }}" href="{{ route('customers.index') }}" aria-current="{{ Request::routeIs('customers.index') ? 'page' : '' }}">
                    <i class="bi bi-person-lines-fill" aria-hidden="true"></i>
                    <span>Customers</span>
                </a>
            </li>
            @if (auth()->user()->role === 'admin' || auth()->user()->role === 'admin_assistant')
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('services.index') ? 'active' : '' }}" href="{{ route('services.index') }}" aria-current="{{ Request::routeIs('services.index') ? 'page' : '' }}">
                        <i class="bi bi-tools" aria-hidden="true"></i>
                        <span>Services</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('admin.register_staff.create') ? 'active' : '' }}" href="{{ route('admin.register_staff.create') }}" aria-current="{{ Request::routeIs('admin.register_staff.create') ? 'page' : '' }}">
                        <i class="bi bi-person-plus-fill" aria-hidden="true"></i>
                        <span>Register Staff</span>
                    </a>
                </li>
            @endif
            @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('branches.index') ? 'active' : '' }}" href="{{ route('branches.index') }}" aria-current="{{ Request::routeIs('branches.index') ? 'page' : '' }}">
                        <i class="bi bi-building" aria-hidden="true"></i>
                        <span>Branches</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::routeIs('analytics') ? 'active' : '' }}" href="{{ route('analytics') }}" aria-current="{{ Request::routeIs('analytics') ? 'page' : '' }}">
                        <i class="bi bi-bar-chart-line-fill" aria-hidden="true"></i>
                        <span>Analytics</span>
                    </a>
                </li>
            @endif
            @endauth
        </ul>
    </div>

    <!-- Mobile backdrop for off-canvas sidebar -->
    <div id="sidebarBackdrop" class="sidebar-backdrop" tabindex="-1" aria-hidden="true"></div>

    @auth
    <header class="header" aria-label="User information">
        <div class="header-content">
            <div class="user-info">
                <!-- Hamburger (hidden on desktop, visible on mobile) -->
                <button class="hamburger" id="hamburger-btn" aria-label="Toggle sidebar" aria-controls="sidebar" aria-expanded="false" type="button">
                    <span class="bars" aria-hidden="true">
                        <span class="bar bar--top"></span>
                        <span class="bar bar--mid"></span>
                        <span class="bar bar--bot"></span>
                    </span>
                </button>

                <!-- User info (visible on desktop, hidden on mobile) -->
                <span class="name">{{ auth()->user()->name ?? 'Admin' }}</span>
                <span class="role">{{ auth()->user()->role === 'admin_assistant' ? 'Admin Assistant' : ucfirst(auth()->user()->role ?? 'Admin') }}</span>
            </div>

            <div class="profile-container">
                <div class="notification-bell" id="notificationBell" aria-label="Notifications" role="button" aria-expanded="false" tabindex="0">
                    <i class="bi bi-bell-fill" aria-hidden="true"></i>
                </div>
                <div class="notification-dropdown" id="notificationDropdown" role="list" aria-label="Notifications">
                    <div id="notif-upcoming" class="notification-section" aria-label="Upcoming transactions"></div>
                    <div id="notif-db" class="notification-section" aria-label="System notifications"></div>
                    @php
                        $userRole = auth()->check() ? auth()->user()->role : null;
                        $combinedEmptyText = 'No upcoming transactions or notifications';
                        if ($userRole === 'staff') {
                            $combinedEmptyText = 'No upcoming transactions';
                        } elseif (in_array($userRole, ['admin', 'admin_assistant'])) {
                            $combinedEmptyText = 'No notifications';
                        }
                    @endphp
                    <div id="notif-empty-single" class="notification-empty" style="display:none">{{ $combinedEmptyText }}</div>
                </div>
                @if (file_exists(public_path('images/profile.png')))
                    <img src="{{ asset('images/profile.png') }}" alt="User Profile" class="header-profile-pic" id="profileToggle" aria-label="Toggle logout menu" />
                @else
                    <div class="header-profile-default" id="profileToggle" aria-label="Toggle logout menu">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
                <div class="logout-dropdown" id="logoutDropdown">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="_token" id="csrf-token" />
                        <button type="button" class="logout-btn" onclick="showLogoutConfirm()" aria-label="Logout">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>
    @endauth

    <main aria-label="Main content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Logout confirmation modal -->
    <style>
        .logout-confirm-backdrop { position: fixed; inset: 0; background: rgba(2,6,23,0.45); display: none; align-items: center; justify-content: center; z-index: 2000; }
        .logout-confirm-backdrop.active { display: flex; }
        .logout-confirm { background: #fff; padding: 18px; border-radius: 10px; max-width: 420px; width: 92%; box-shadow: 0 8px 30px rgba(2,6,23,0.12); }
        .logout-confirm h4 { margin:0 0 8px 0; font-size:1.05rem; }
        .logout-confirm .buttons { display:flex; gap:10px; justify-content:flex-end; margin-top:12px; }
        .logout-confirm .btn-cancel { background:transparent; border:1px solid #d1d5db; padding:8px 12px; border-radius:6px; cursor:pointer; }
        .logout-confirm .btn-confirm { background:linear-gradient(90deg,#ef4444,#dc2626); color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; }
    </style>

    <div id="logoutConfirmBackdrop" class="logout-confirm-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="logout-confirm" role="document" aria-labelledby="logoutConfirmTitle">
            <h4 id="logoutConfirmTitle">Confirm logout</h4>
            <p class="mb-0">Are you sure you want to log out? You can cancel to stay signed in.</p>
            <div class="buttons">
                <button type="button" class="btn-cancel" onclick="closeLogoutConfirm()">Cancel</button>
                <button type="button" class="btn-confirm" onclick="confirmLogout()">Log out</button>
            </div>
        </div>
    </div>
    <!-- Generic delete confirmation modal -->
    <style>
        .delete-confirm-backdrop { position: fixed; inset: 0; background: rgba(2,6,23,0.45); display: none; align-items: center; justify-content: center; z-index: 2000; }
        .delete-confirm-backdrop.active { display: flex; }
        .delete-confirm { background: #fff; padding: 18px; border-radius: 10px; max-width: 520px; width: 94%; box-shadow: 0 8px 30px rgba(2,6,23,0.12); }
        .delete-confirm h4 { margin:0 0 8px 0; font-size:1.05rem; }
        .delete-confirm .buttons { display:flex; gap:10px; justify-content:flex-end; margin-top:12px; }
        .delete-confirm .btn-cancel { background:transparent; border:1px solid #d1d5db; padding:8px 12px; border-radius:6px; cursor:pointer; }
        .delete-confirm .btn-confirm { background:linear-gradient(90deg,#ef4444,#dc2626); color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; }
    </style>

    <div id="deleteConfirmBackdrop" class="delete-confirm-backdrop" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="delete-confirm" role="document" aria-labelledby="deleteConfirmTitle">
            <h4 id="deleteConfirmTitle">Confirm deletion</h4>
            <p class="mb-0">This action permanently deletes the item. Are you sure you want to proceed?</p>
            <div class="buttons">
                <button type="button" class="btn-cancel" onclick="closeDeleteConfirm()">Cancel</button>
                <button type="button" class="btn-confirm" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>
    <script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const mainContent = document.querySelector('main');
    const header = document.querySelector('.header');
    const profileToggle = document.getElementById('profileToggle');
    const logoutDropdown = document.getElementById('logoutDropdown');
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const notificationBell = document.getElementById('notificationBell');
    const notificationDropdown = document.getElementById('notificationDropdown');

    // Debounce function
    const debounce = (func, wait) => {
        let timeout;
        return (...args) => {
            clearTimeout(timeout);
            timeout = setTimeout(() => func(...args), wait);
        };
    };

    // Load sidebar state
    function loadSidebarState() {
        try {
            if (window.innerWidth > 768) {
                if (localStorage.getItem('sidebarState') === 'closed') {
                    sidebar.classList.remove('active');
                    sidebar.classList.add('collapsed');
                    mainContent?.classList.add('sidebar-hidden');
                    header?.classList.add('sidebar-hidden');
                    toggleBtn?.setAttribute('aria-expanded', 'false');
                } else {
                    sidebar.classList.add('active');
                }
            } else {
                sidebar.classList.remove('active');
                sidebar.classList.remove('collapsed');
                mainContent?.classList.remove('sidebar-hidden');
                header?.classList.remove('sidebar-hidden');
            }
        } catch (error) {
            console.error('Error loading sidebar state:', error);
        }
    }

    loadSidebarState();

    // Sidebar backdrop (mobile) element
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    // Open mobile sidebar (off-canvas)
    function openMobileSidebar() {
        sidebar.classList.add('active');
        sidebar.setAttribute('aria-hidden', 'false');
        sidebarBackdrop?.classList.add('active');
        sidebarBackdrop?.setAttribute('aria-hidden', 'false');
        // prevent body scroll behind the sidebar
        document.body.style.overflow = 'hidden';
        toggleBtn?.setAttribute('aria-expanded', 'true');

        // focus the first focusable element inside the sidebar for accessibility
        const focusable = sidebar.querySelector('a, button, [tabindex]:not([tabindex="-1"])');
        try { focusable && focusable.focus(); } catch (e) { /* ignore */ }
    }

    // Close mobile sidebar
    function closeMobileSidebar() {
        sidebar.classList.remove('active');
        sidebar.setAttribute('aria-hidden', 'true');
        sidebarBackdrop?.classList.remove('active');
        sidebarBackdrop?.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        toggleBtn?.setAttribute('aria-expanded', 'false');
    }

    // Toggle sidebar (desktop collapse / mobile off-canvas)
    function toggleSidebar() {
        try {
            if (window.innerWidth > 768) {
                // Desktop: collapse/expand and persist state
                const isCollapsed = sidebar.classList.contains('collapsed');
                sidebar.classList.toggle('collapsed', !isCollapsed);
                sidebar.classList.toggle('active', true); // ensure sidebar visible on desktop
                mainContent?.classList.toggle('sidebar-hidden', !isCollapsed);
                header?.classList.toggle('sidebar-hidden', !isCollapsed);
                localStorage.setItem('sidebarState', !isCollapsed ? 'closed' : 'open');
                toggleBtn?.setAttribute('aria-expanded', (!isCollapsed).toString());
            } else {
                // Mobile: open/close off-canvas
                if (sidebarBackdrop && sidebarBackdrop.classList.contains('active')) {
                    closeMobileSidebar();
                } else if (sidebar.classList.contains('active')) {
                    // if active (visible) and no backdrop, close
                    closeMobileSidebar();
                } else {
                    openMobileSidebar();
                }
            }
        } catch (error) {
            console.error('Error toggling sidebar:', error);
        }
    }

    toggleBtn?.addEventListener('click', debounce(toggleSidebar, 100));
    hamburgerBtn?.addEventListener('click', debounce(toggleSidebar, 100));

    // Backdrop click closes the sidebar on mobile
    sidebarBackdrop?.addEventListener('click', (e) => {
        e.preventDefault();
        closeMobileSidebar();
    });

    // Close sidebar when pressing Escape on mobile
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && window.innerWidth <= 768 && sidebar.classList.contains('active')) {
            closeMobileSidebar();
        }
    });

    // Close mobile sidebar when a nav link is clicked (improves UX)
    document.querySelectorAll('#sidebar .nav-link').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) closeMobileSidebar();
        });
    });

    // Animated hamburger button: toggle visual state and keep aria-expanded in sync
    (function() {
        const ham = document.getElementById('hamburger-btn');
        if (!ham) return;

        // Update aria-expanded whenever sidebar state changes
        function syncHamburger() {
            const isOpen = sidebar.classList.contains('active') && window.innerWidth <= 768 ? true : sidebar.classList.contains('collapsed') ? false : window.innerWidth > 768 ? !sidebar.classList.contains('collapsed') : false;
            ham.classList.toggle('is-active', sidebar.classList.contains('active') && window.innerWidth <= 768);
            ham.setAttribute('aria-expanded', String(sidebar.classList.contains('active')));
        }

        // When hamburger is clicked, toggleSidebar will run and we then sync visuals a short time later
        ham.addEventListener('click', function (e) {
            // Let existing handler run first; then sync visuals
            setTimeout(syncHamburger, 160);
        });

        // Keep in sync on resize and initial load
        window.addEventListener('resize', debounce(syncHamburger, 120));
        document.addEventListener('DOMContentLoaded', syncHamburger);
        // initial sync
        syncHamburger();
    })();

    // Toggle logout dropdown
    profileToggle?.addEventListener('click', (e) => {
        e.stopPropagation();
        logoutDropdown?.classList.toggle('active');
        notificationDropdown?.classList.remove('active');
    });

    // Toggle notification dropdown (click + keyboard)
    function toggleNotificationDropdown() {
        if (!notificationBell || !notificationDropdown) return;
        const isActive = notificationDropdown.classList.toggle('active');
        notificationBell.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        logoutDropdown?.classList.remove('active');
    }
    notificationBell?.addEventListener('click', (e) => { e.stopPropagation(); toggleNotificationDropdown(); });
    notificationBell?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault(); e.stopPropagation(); toggleNotificationDropdown();
        }
    });

    // Close dropdowns on outside click
    document.addEventListener('click', (e) => {
        if (profileToggle && logoutDropdown && !profileToggle.contains(e.target) && !logoutDropdown.contains(e.target)) {
            logoutDropdown.classList.remove('active');
        }
        if (notificationBell && notificationDropdown && !notificationBell.contains(e.target) && !notificationDropdown.contains(e.target)) {
            notificationDropdown.classList.remove('active');
        }
    });

    // Logout function
    async function logout() {
        try {
            const response = await fetch('/csrf-token', {
                method: 'GET',
                headers: { 'Accept': 'application/json' },
            });
            if (!response.ok) throw new Error('Failed to fetch CSRF token');
            const { token } = await response.json();
            document.getElementById('csrf-token').value = token;
        } catch {
            document.getElementById('csrf-token').value = document.querySelector('meta[name="csrf-token"]').content;
        }
        document.getElementById('logout-form').submit();
    }

    // Logout confirmation helpers
    function showLogoutConfirm() {
        const backdrop = document.getElementById('logoutConfirmBackdrop');
        if (!backdrop) return;
        backdrop.classList.add('active');
        backdrop.setAttribute('aria-hidden', 'false');
        // trap focus inside modal
        const confirmBtn = backdrop.querySelector('.btn-confirm');
        try { confirmBtn && confirmBtn.focus(); } catch (e) {}
    }

    function closeLogoutConfirm() {
        const backdrop = document.getElementById('logoutConfirmBackdrop');
        if (!backdrop) return;
        backdrop.classList.remove('active');
        backdrop.setAttribute('aria-hidden', 'true');
        try { profileToggle && profileToggle.focus(); } catch (e) {}
    }

    function confirmLogout() {
        // close modal then call logout (which will submit the form)
        closeLogoutConfirm();
        logout();
    }

    // Generic delete confirmation handling
    let _pendingDeleteForm = null;
    function showDeleteConfirmForForm(form) {
        _pendingDeleteForm = form;
        const backdrop = document.getElementById('deleteConfirmBackdrop');
        if (!backdrop) return;
        backdrop.classList.add('active');
        backdrop.setAttribute('aria-hidden', 'false');
        const confirmBtn = backdrop.querySelector('.btn-confirm');
        try { confirmBtn && confirmBtn.focus(); } catch (e) {}
    }

    function closeDeleteConfirm() {
        _pendingDeleteForm = null;
        const backdrop = document.getElementById('deleteConfirmBackdrop');
        if (!backdrop) return;
        backdrop.classList.remove('active');
        backdrop.setAttribute('aria-hidden', 'true');
    }

    function confirmDelete() {
        if (!_pendingDeleteForm) return closeDeleteConfirm();
        // submit the stored form
        try { _pendingDeleteForm.submit(); } catch (e) { console.error('Failed to submit delete form', e); }
        closeDeleteConfirm();
    }

    // Intercept forms with class 'confirm-delete-form'
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('form.confirm-delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                showDeleteConfirmForForm(this);
            });
        });
        // allow Escape to cancel delete modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteConfirm();
                closeLogoutConfirm();
            }
        });
        // backdrop click closes delete modal
        const deleteBackdrop = document.getElementById('deleteConfirmBackdrop');
        if (deleteBackdrop) deleteBackdrop.addEventListener('click', function(e) { if (e.target === deleteBackdrop) closeDeleteConfirm(); });
        const logoutBackdrop = document.getElementById('logoutConfirmBackdrop');
        if (logoutBackdrop) logoutBackdrop.addEventListener('click', function(e) { if (e.target === logoutBackdrop) closeLogoutConfirm(); });
    });

    // Initialize Bootstrap tooltips (only for elements that explicitly require it)
    // Note: Notification bell tooltips are intentionally not initialized to avoid Bootstrap styling.
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        // keep existing tooltip initialization for other elements
        if (!el.classList.contains('no-bootstrap-tooltip')) {
            try { new bootstrap.Tooltip(el); } catch (e) { /* ignore */ }
        }
    });


    // Poll for updated upcoming transactions every 60 seconds
    function pollUpcomingTransactions() {
    fetch('{{ route("transactions.upcoming-notifications") }}', {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        })
        .then(response => response.json())
        .then(data => {
            const bell = document.querySelector('.notification-bell');
            const dropdown = document.querySelector('.notification-dropdown');
                if (Array.isArray(data) && data.length > 0) {
                // Update upcoming count (separate badge)
                let upBadge = bell.querySelector('.upcoming-count');
                if (!upBadge) {
                    upBadge = document.createElement('span');
                    upBadge.className = 'notification-count upcoming-count';
                    bell.appendChild(upBadge);
                }
                upBadge.textContent = data.length;
                bell.setAttribute('title', `${data.length} upcoming transactions`);

                // Find the most priority (earliest date)
                let priorityIndex = 0;
                let earliestDate = null;
                data.forEach((tran, idx) => {
                    const dateObj = tran.date ? new Date(tran.date) : null;
                    if (dateObj && (!earliestDate || dateObj < earliestDate)) {
                        earliestDate = dateObj;
                        priorityIndex = idx;
                    }
                });

                // Render all notifications, highlight priority, and show order
                let html = '';
                const ordinal = n => {
                    const s = ["th", "st", "nd", "rd"], v = n % 100;
                    return n + (s[(v-20)%10] || s[v] || s[0]);
                };
                // route template: transactions index fallback with openModal parameter
                const indexOpenTemplate = '{{ route("transactions.index") }}?openModal=__ID__';
                data.forEach((tran, idx) => {
                    let priorityClass = '';
                    let orderLabel = `<span class='notif-order'>${ordinal(idx+1)}</span>`;
                    let priorityLabel = '';
                    if (idx === priorityIndex) {
                        priorityLabel = `<span class='notif-priority'>PRIORITY</span>`;
                        priorityClass = 'notification-priority';
                    }
                    // Use role=option for screen readers and include minimal timestamp if provided
                    const timeText = tran.time ? `<small>${tran.time}</small>` : '';
                    // build index-open URL (fallback navigation) and append customer_id when available
                    let url = indexOpenTemplate.replace('__ID__', encodeURIComponent(tran.id));
                    if (tran.customer_id) url += `&customer_id=${encodeURIComponent(tran.customer_id)}`;
                    // we'll also attach data-id so we can open the modal in-place when possible
                    if (tran.washing_status === 'Finished') {
                        html += `<a href='${url}' data-id='${tran.id}' role='option' class='notification-item ${priorityClass}'>
                            <i class='bi ${tran.type === 'pickup' ? 'bi-box-arrow-up' : 'bi-truck'}' aria-hidden="true"></i>
                            <span>Ready for ${tran.type.charAt(0).toUpperCase() + tran.type.slice(1)} — ${tran.customer_name} on ${tran.formatted}</span>
                            ${timeText}
                            ${orderLabel}
                            ${priorityLabel}
                        </a>`;
                    } else {
                        html += `<a href='${url}' data-id='${tran.id}' role='option' class='notification-item ${priorityClass}'>
                            <i class='bi bi-exclamation-circle' aria-hidden="true"></i>
                            <span>Not Finished Washing — ${tran.customer_name}</span>
                            ${timeText}
                            ${orderLabel}
                            ${priorityLabel}
                        </a>`;
                    }
                });
                const upContainer = document.getElementById('notif-upcoming');
                if (upContainer) upContainer.innerHTML = html;
                document.getElementById('notif-empty-single').style.display = 'none';
                } else {
                // remove only the upcoming badge (leave DB notification badge intact)
                const up = bell.querySelector('.upcoming-count');
                if (up) up.remove();
                bell.setAttribute('title', 'No upcoming transactions');
                const upContainer = document.getElementById('notif-upcoming');
                if (upContainer) upContainer.innerHTML = '';
                // Show single combined empty if db section also empty
                const dbSection = document.getElementById('notif-db');
                const dbHas = dbSection && dbSection.querySelector('.notification-item');
                document.getElementById('notif-empty-single').style.display = dbHas ? 'none' : '';
            }
        })
        .catch(error => console.error('Error fetching upcoming transactions:', error));
    }

    // Start polling
    setInterval(pollUpcomingTransactions, 60000);
    pollUpcomingTransactions();

    // Poll DB notifications for the header bell (unread)
    async function pollHeaderNotifications() {
        try {
            const res = await fetch('{{ route('notifications.unread') }}', {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });
            if (!res.ok) throw new Error('Failed to fetch notifications');
            const data = await res.json();
            const bell = document.querySelector('.notification-bell');
            const dbContainer = document.getElementById('notif-db');
            console.debug('pollHeaderNotifications: fetched', data);
                if (!Array.isArray(data) || data.length === 0) {
                const dbBadge = bell.querySelector('.db-count');
                if (dbBadge) dbBadge.remove();
                bell.setAttribute('title', 'No notifications');
                // Clear DB section (do not overwrite upcoming transactions section)
                if (dbContainer) {
                    dbContainer.innerHTML = '';
                }
                // Show single combined empty only if upcoming also empty
                const upSection = document.getElementById('notif-upcoming');
                const upHas = upSection && upSection.querySelector('.notification-item');
                document.getElementById('notif-empty-single').style.display = upHas ? 'none' : '';
                return;
            }

            // Render notifications
            let html = '';
            data.forEach((n, idx) => {
                const items = (n.data && n.data.items) ? n.data.items : [];
                const text = items.length ? `${items[0].name} — Qty: ${items[0].quantity}` : (n.data.message || 'Notification');
                const url = n.url || '{{ route('inventory.low') }}';
                html += `<a href='${url}' class='notification-item' data-notif-id='${n.id}'>
                    <i class='bi bi-exclamation-circle' aria-hidden="true"></i>
                    <span>${text}</span>
                    <small class='notif-ts'>${n.created_at}</small>
                </a>`;
            });

            // Add DB badge count
            let dbBadge = bell.querySelector('.db-count');
            if (!dbBadge) {
                dbBadge = document.createElement('span');
                dbBadge.className = 'notification-count db-count';
                bell.appendChild(dbBadge);
            }
            dbBadge.textContent = data.length;
            bell.setAttribute('title', `${data.length} notifications`);
            // Ensure container visible and populated
            if (dbContainer) {
                dbContainer.style.display = '';
                dbContainer.innerHTML = html;
                document.getElementById('notif-empty-single').style.display = 'none';
            } else {
                console.warn('DB notifications container not found');
            }
            console.debug('pollHeaderNotifications: rendered HTML', html);
        } catch (err) {
            console.error('Failed to poll header notifications:', err);
        }
    }

    // Start polling header notifications
    setInterval(pollHeaderNotifications, 60000);
    pollHeaderNotifications();

    // Open notification item in-place on the transactions page (like the View button)
    document.addEventListener('click', function (e) {
        const item = e.target.closest && e.target.closest('a.notification-item');
        if (!item) return;
        // only intercept if the transactions modal loader is available on the page
        if (typeof loadTransactionDetails === 'function' && document.getElementById('transactionModal')) {
            e.preventDefault();
            const tid = item.getAttribute('data-id');
            // close dropdown
            notificationDropdown?.classList.remove('active');
            notificationBell?.setAttribute('aria-expanded', 'false');
            try { loadTransactionDetails(tid); } catch (err) { console.error('Failed to open transaction modal from notification', err); window.location.href = item.href; }
        }
    });

    // Ensure pollPendingTransactions exists (some deployments don't implement it)
    if (typeof pollPendingTransactions !== 'function') {
        // No-op stub to prevent ReferenceError and stop JS from halting
        function pollPendingTransactions() {
            // intentionally empty; implement API polling here if needed
            return Promise.resolve([]);
        }
    }

    // Start polling pending transactions if available
    try {
        setInterval(pollPendingTransactions, 60000);
        pollPendingTransactions();
    } catch (err) {
        console.warn('pollPendingTransactions failed to start:', err);
    }
    </script>
    <script>
    // Sidebar live clock (updates clock and AM/PM spans; accessible)
    (function(){
        const timeEl = document.getElementById('sidebarClockTime');
        const amEl = document.getElementById('sidebarClockAmPm');
        if (!timeEl || !amEl) return;
        // hidden live region for screen readers
        let live = document.getElementById('sidebarClockLive');
        if (!live) {
            live = document.createElement('div');
            live.id = 'sidebarClockLive';
            live.setAttribute('aria-live','polite');
            live.setAttribute('aria-atomic','true');
            live.style.position = 'absolute';
            live.style.left = '-9999px';
            document.body.appendChild(live);
        }
        function pad(n){return n<10? '0'+n : n}
        function update(){
            const d = new Date();
            let hours = d.getHours();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            const hours12 = (hours % 12) || 12;
            const timeStr = hours12 + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
            timeEl.textContent = timeStr;
            amEl.textContent = ampm;
            live.textContent = `Current time ${timeStr} ${ampm}`;
        }
        update();
        setInterval(update, 1000);
    })();
    </script>
    @yield('scripts')
    <script>
    // Flash popup show/hide behavior
    (function(){
        const flash = document.getElementById('flash-message');
        if (!flash) return;
        // show popup
        requestAnimationFrame(()=> flash.classList.add('show'));
        // auto-hide after 4.5s
        const hideAfter = 4500;
        let hideTimer = setTimeout(()=> { flash.classList.remove('show'); }, hideAfter);
        // close button
        const btn = flash.querySelector('.flash-close');
        if (btn) btn.addEventListener('click', ()=> { flash.classList.remove('show'); clearTimeout(hideTimer); });
        // hide on Escape
        document.addEventListener('keydown', (e)=> { if (e.key === 'Escape') { flash.classList.remove('show'); clearTimeout(hideTimer); } });
    })();
    </script>
</body>
</html>