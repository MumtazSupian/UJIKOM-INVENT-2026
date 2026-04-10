<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9; 
            margin: 0;
            padding: 0;
        }
        #wrapper {
            display: flex;
            min-height: 100vh;
        }
        #sidebar {
            width: 250px;
            background-color: #2643a0;
            color: #fff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-heading {
            font-size: 0.8rem;
            padding: 1rem 1.5rem 0.5rem;
            color: #e0e0e0;
            font-weight: 400;
        }
        .sidebar-item {
            padding: 0.8rem 1.5rem;
            display: flex;
            align-items: center;
            color: #fff;
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.2s;
            font-weight: 500;
        }
        .sidebar-item:hover, .sidebar-item.active {
            background-color: #1f3680;
            color: #fff;
        }
        .sidebar-item i.menu-icon {
            width: 30px;
            font-size: 1.1rem;
            text-align: left;
        }
        #content-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            position: relative;
            height: 250px;
            background: url("{{ asset('images/dashboard.jpg') }}") no-repeat center center;
            background-size: cover;
            display: flex;
            flex-direction: column;
        }
        .topbar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }
        .topbar-header {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 1.5rem 2rem;
            color: #fff;
        }
        .topbar-branding {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .topbar-title {
            margin: 0;
            font-weight: 600;
            font-size: 1.5rem;
        }
        .menu-toggle {
            color: #fff;
            font-size: 1.5rem;
            margin-top: 3px;
        }
        .topbar-date {
            font-weight: 600;
            font-size: 1.25rem;
            margin-top: 10px;
        }
        
        .main-content {
            position: relative;
            z-index: 3;
            padding: 0 2rem;
            margin-top: -80px;
        }
        .content-card {
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 1.25rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-dropdown {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #333;
            font-weight: 500;
        }
        
        .user-dropdown i.fa-circle-user {
            font-size: 2rem;
        }
        .user-dropdown i.fa-chevron-down {
            font-size: 0.8rem;
            margin-left: 5px;
        }
        .dropdown-menu {
            border-radius: 4px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #eee;
            padding: 0.5rem 0;
        }
        .dropdown-item {
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            color: #2643a0;
        }
        .dropdown-item:hover {
            background-color: #f8f9fc;
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <div id="sidebar">
            <div style="height: 30px;"></div> 
            
            <div class="sidebar-heading">Menu</div>
            <ul class="sidebar-menu">
                <li><a href="{{ request()->is('admin*') ? url('/admin') : url('/operator') }}" class="sidebar-item {{ request()->is('admin') || request()->is('operator') ? 'active' : '' }}"><i class="fas fa-th-large menu-icon"></i> Dashboard</a></li>
            </ul>

            <div class="sidebar-heading mt-2">Items Data</div>
            <ul class="sidebar-menu">
                @if(request()->is('admin*'))
                <li><a href="{{ url('/admin/categories') }}" class="sidebar-item {{ request()->is('admin/categories*') ? 'active' : '' }}"><i class="fas fa-bars menu-icon"></i> Categories</a></li>
                @endif
                <li><a href="{{ request()->is('admin*') ? url('/admin/items') : url('/operator/items') }}" class="sidebar-item {{ request()->is('*/items*') ? 'active' : '' }}"><i class="fas fa-cube menu-icon" style="transform: rotate(45deg);"></i> Items</a></li>
                
                @if(request()->is('operator*'))
                <li><a href="{{ url('/operator/lendings') }}" class="sidebar-item {{ request()->is('operator/lendings*') ? 'active' : '' }}"><i class="fas fa-sync-alt menu-icon"></i> Lending</a></li>
                @endif
            </ul>

            <div class="sidebar-heading mt-2">Accounts</div>
            <ul class="sidebar-menu pb-4">
                <li>
                    <a href="#usersMenu" data-bs-toggle="collapse" class="sidebar-item {{ request()->is('*/users*') ? 'active' : '' }}" aria-expanded="true">
                        <i class="fas fa-user menu-icon"></i> Users <i class="fas fa-chevron-down ms-auto" style="font-size: 0.70rem;"></i>
                    </a>
                    
                    <div class="collapse {{ request()->is('*/users*') ? 'show' : '' }}" id="usersMenu">
                        <ul class="list-unstyled ps-4 ms-3 mt-3 mb-2" style="font-size: 0.95rem;">
                            @if(request()->is('admin*'))
                            <li class="mb-3">
                                <a href="{{ url('/admin/users') }}" class="text-white text-decoration-none {{ request()->is('admin/users') || request()->is('admin/users/create') || request()->is('admin/users/edit*') ? 'fw-medium' : '' }}" style="position: relative; opacity: {{ request()->is('admin/users') || request()->is('admin/users/create') || request()->is('admin/users/edit*') ? '1' : '0.8' }};">
                                    <span style="display: inline-block; width: 6px; height: 6px; background-color: #fff; border-radius: 50%; margin-right: 12px; margin-bottom: 2px;"></span>
                                    Admin
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/admin/users/operator') }}" class="text-white text-decoration-none {{ request()->is('admin/users/operator') ? 'fw-medium' : '' }}" style="position: relative; opacity: {{ request()->is('admin/users/operator') ? '1' : '0.8' }};">
                                    <span style="display: inline-block; width: 6px; height: 6px; background-color: #fff; border-radius: 50%; margin-right: 12px; margin-bottom: 2px;"></span>
                                    Operator
                                </a>
                            </li>
                            @elseif(request()->is('operator*'))
                            <li>
                                <a href="{{ url('/operator/users/edit') }}" class="text-white text-decoration-none {{ request()->is('operator/users/edit') ? 'fw-medium' : '' }}" style="position: relative; opacity: {{ request()->is('operator/users/edit') ? '1' : '0.8' }};">
                                    <span style="display: inline-block; width: 6px; height: 6px; background-color: #fff; border-radius: 50%; margin-right: 12px; margin-bottom: 2px;"></span>
                                    Edit
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
        
        <div id="content-wrapper">
            <div class="topbar">
                <div class="topbar-overlay"></div>
                <div class="topbar-header">
                    <div class="topbar-branding">
                        <i class="fas fa-bars menu-toggle"></i>
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" height="50">
                        <h4 class="topbar-title">
                            {{ request()->is('operator*') ? 'Welcome Back, Operator Wikrama' : 'Welcome Back, Admin Wikrama' }}
                        </h4>
                    </div>
                    <div class="topbar-date">
                        {{ date('d F, Y') }}
                    </div>
                </div>
            </div>
            
            <div class="main-content">
                <div class="content-card">
                    <div class="text-dark" style="font-weight: 600; color: #111;">
                        @yield('main_text', 'Check menu in sidebar')
                    </div>
                    
                    <div class="dropdown">
                        <div class="user-dropdown dropdown-toggle-custom" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-regular fa-circle-user"></i>
                            <span>
                                {{ request()->is('operator*') ? 'Operator Wikrama' : 'Admin Wikrama' }} <i class="fas fa-chevron-down"></i>
                            </span>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end mt-3">
                            <li><a class="dropdown-item" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
