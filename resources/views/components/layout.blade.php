<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Link Tree')</title>
    <link rel="stylesheet" href="{{asset('assets/style.css')}}?v={{time()}}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
            --header-height: 60px;
            --primary-color: #4361ee;
            --sidebar-bg: #1e2a3a;
            --sidebar-color: #e9ecef;
            --header-bg: #ffffff;
            --body-bg: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--body-bg);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: var(--sidebar-color);
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
        }

        .sidebar-logo i {
            font-size: 24px;
        }

        .sidebar-logo-text {
            transition: opacity 0.3s ease;
        }

        .collapsed .sidebar-logo-text {
            opacity: 0;
            width: 0;
            display: none;
        }

        .sidebar-content {
            padding: 15px 0;
        }

        .nav-section {
            margin-bottom: 15px;
        }

        .nav-section-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.5);
            padding: 10px 20px;
            margin-bottom: 5px;
        }

        .collapsed .nav-section-title {
            text-align: center;
            padding: 10px 5px;
            font-size: 8px;
        }

        .nav-item {
            position: relative;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--primary-color);
        }

        .nav-link i {
            font-size: 18px;
            min-width: 25px;
            margin-right: 10px;
        }

        .collapsed .nav-link {
            padding: 12px;
            justify-content: center;
        }

        .collapsed .nav-link i {
            margin-right: 0;
            font-size: 20px;
        }

        .nav-text {
            transition: opacity 0.3s ease;
        }

        .collapsed .nav-text {
            opacity: 0;
            width: 0;
            display: none;
        }

        .badge-nav {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background-color: var(--primary-color);
            color: white;
            font-size: 10px;
            padding: 3px 6px;
            border-radius: 10px;
        }

        .collapsed .badge-nav {
            position: absolute;
            right: 5px;
            top: 5px;
            transform: none;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 15px 20px;
            position: absolute;
            bottom: 0;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.2);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
        }

        .user-details {
            transition: opacity 0.3s ease;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
            margin: 0;
        }

        .user-role {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.5);
            margin: 0;
        }

        .collapsed .user-details {
            opacity: 0;
            width: 0;
            display: none;
        }

        .collapsed .user-info {
            justify-content: center;
        }

        /* Header Styles */
        .main-header {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            height: var(--header-height);
            background-color: var(--header-bg);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            z-index: 900;
            display: flex;
            align-items: center;
            padding: 0 20px;
        }

        .sidebar.collapsed ~ .main-header {
            left: var(--sidebar-collapsed-width);
        }

        .toggle-sidebar {
            background: none;
            border: none;
            color: #555;
            font-size: 20px;
            cursor: pointer;
            padding: 5px;
            margin-right: 15px;
        }

        .header-search {
            position: relative;
            margin-right: 20px;
        }

        .header-search input {
            width: 200px;
            padding: 8px 15px 8px 35px;
            border-radius: 20px;
            border: 1px solid #e0e0e0;
            background-color: #f5f5f5;
            transition: all 0.3s ease;
        }

        .header-search input:focus {
            background-color: white;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            border-color: var(--primary-color);
            outline: none;
            width: 250px;
        }

        .header-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        /* Header Tabs */
        .header-tabs {
            display: flex;
            margin-left: auto;
            height: 100%;
        }

        .header-tab {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding: 0 20px;
            color: #555;
            text-decoration: none;
            font-weight: 500;
            border-bottom: 3px solid transparent;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .header-tab:hover {
            color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.05);
        }

        .header-tab.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
        }

        .header-tab i {
            font-size: 18px;
            margin-right: 8px;
        }

        .header-tab-toggle {
            background: none;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding: 0 20px;
            color: #555;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        /*.header-tab-toggle:hover,*/
        /*.header-tab-toggle:focus {*/
        /*    color: var(--primary-color);*/
        /*    background-color: rgba(67, 97, 238, 0.05);*/
        /*}*/

        .header-tab-toggle i {
            font-size: 18px;
            margin-right: 8px;
        }

        .header-dropdown-menu {
            margin-top: 0;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 8px 0;
        }

        .header-dropdown-item {
            display: flex;
            align-items: center;
            padding: 8px 16px;
            color: #555;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .header-dropdown-item:hover {
            background-color: rgba(67, 97, 238, 0.05);
            color: var(--primary-color);
        }

        .header-dropdown-item i {
            margin-right: 10px;
            font-size: 16px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            margin-left: 20px;
            gap: 15px;
        }

        .header-icon {
            position: relative;
            color: #555;
            font-size: 20px;
            padding: 5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .header-icon:hover {
            color: var(--primary-color);
        }

        .badge-header {
            position: absolute;
            top: 0;
            right: 0;
            background-color: #dc3545;
            color: white;
            font-size: 10px;
            width: 15px;
            height: 15px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: var(--header-height);
            min-height: 100vh;
            transition: all 0.3s ease;
            padding: calc(var(--header-height) + 20px) 20px 20px;
        }

        .sidebar.collapsed ~ .main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        .page-title {
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }

        .breadcrumb-container {
            margin-bottom: 20px;
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: #6c757d;
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: #333;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #f0f0f0;
            padding: 15px 20px;
            font-weight: 600;
        }

        .stats-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            height: 100%;
        }

        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stats-details h4 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .stats-details p {
            color: #6c757d;
            margin: 0;
        }

        .bg-primary-soft {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
        }

        .bg-success-soft {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .bg-warning-soft {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .bg-danger-soft {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: none;
            }

            .sidebar.collapsed {
                transform: translateX(0);
                width: var(--sidebar-width);
            }

            .collapsed .sidebar-logo-text,
            .collapsed .nav-text,
            .collapsed .user-details,
            .collapsed .nav-section-title {
                opacity: 1;
                width: auto;
                display: block;
            }

            .collapsed .nav-link {
                padding: 12px 20px;
                justify-content: flex-start;
            }

            .collapsed .nav-link i {
                margin-right: 10px;
            }

            .collapsed .user-info {
                justify-content: flex-start;
            }

            .main-header,
            .sidebar.collapsed ~ .main-header {
                left: 0;
            }

            .main-content,
            .sidebar.collapsed ~ .main-content {
                margin-left: 0;
            }

            .header-search {
                display: none;
            }

            .header-tab span {
                display: none;
            }

            .header-tab {
                padding: 0 15px;
            }

            .header-tab i {
                margin-right: 0;
                font-size: 20px;
            }

            .header-tab-toggle span {
                display: none;
            }

            .header-tab-toggle {
                padding: 0 15px;
            }

            .header-tab-toggle i {
                margin-right: 0;
                font-size: 20px;
            }
        }

        @media (max-width: 576px) {
            .header-tabs {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                top: auto;
                background-color: white;
                box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
                z-index: 900;
            }

            .header-tab {
                flex: 1;
                flex-direction: column;
                padding: 10px 0;
                gap: 5px;
            }

            .header-tab span {
                display: block;
                font-size: 12px;
            }

            .header-tab i {
                margin-right: 0;
            }

            .header-tab-toggle {
                flex: 1;
                flex-direction: column;
                padding: 10px 0;
                gap: 5px;
            }

            .header-tab-toggle span {
                display: block;
                font-size: 12px;
            }

            .header-tab-toggle i {
                margin-right: 0;
            }

            .main-content {
                padding-bottom: 70px;
            }

            .header-actions {
                margin-left: auto;
            }

            .dropdown-menu {
                position: fixed !important;
                width: 100%;
                bottom: 60px !important;
                top: auto !important;
                left: 0 !important;
                right: 0 !important;
                transform: none !important;
                border-radius: 15px 15px 0 0;
                max-height: 50vh;
                overflow-y: auto;
            }
        }
    </style>
</head>
<body>
<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-logo">
            <i class="bi bi-grid-fill"></i>
            <span class="sidebar-logo-text">AdminPanel</span>
        </a>
    </div>

    <div class="sidebar-content">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{route('dashboard')}}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }} nav-link">
                        <i class="bi bi-speedometer2"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('links') }}" class="{{ request()->routeIs('links') ? 'active' : '' }} nav-link">
                        <i class="bi bi-link-45deg"></i>
                        <span class="nav-text">Add Links</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('profile.admin.view') }}" class="{{ request()->routeIs('profile.admin.view') ? 'active' : '' }} nav-link">
                        <i class="bi bi-person-square"></i>
                        <span class="nav-text">Profile</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('templates') }}" class="{{ request()->routeIs('templates') ? 'active' : '' }} nav-link">
                        <i class="bi bi-palette"></i>
                        <span class="nav-text">Templates</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-receipt-cutoff"></i>
                        <span class="nav-text">Billing</span>
                    </a>
                </li>
            </ul>
        </div>
        </div>
    </div>

<!-- Header -->
<header class="main-header">
    <button class="toggle-sidebar" id="toggle-sidebar">
        <i class="bi bi-list"></i>
    </button>


    <!-- Header Tabs with Dropdowns -->
    <div class="header-tabs">



        <!-- Profile Dropdown -->
        <div class="header-tab dropdown">
            <button class="header-tab-toggle dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person"></i>
                <span>{{auth()->user()->name}}</span>
            </button>
            <div class="dropdown-menu header-dropdown-menu" aria-labelledby="profileDropdown">
                <a class="header-dropdown-item" href="{{route('profile.admin.view')}}">
                    <i class="bi bi-person-circle"></i> View Profile
                </a>
                <a class="header-dropdown-item" href="{{route('profile.edit')}}">
                    <i class="bi bi-pencil-square"></i> Edit Profile
                </a>
            </div>
        </div>

            <a href=" {{ route('logout') }}" class="header-tab-toggle "  >
                <i class="bi bi-box-arrow-right text-danger"></i>
                <span>Logout</span>
            </a>

    </div>
</header>

<!-- Main Content -->
<main class="main-content">
    {{$slot}}
</main>

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script>
    // Toggle sidebar
    document.getElementById('toggle-sidebar').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('collapsed');
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggle-sidebar');

        if (window.innerWidth < 992) {
            if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target) && sidebar.classList.contains('collapsed')) {
                sidebar.classList.remove('collapsed');
            }
        }
    });

    // Add active class to header tabs
    const headerTabs = document.querySelectorAll('.header-tab');
    headerTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            headerTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>
</body>
</html>
