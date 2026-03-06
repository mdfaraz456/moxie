<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRM Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        :root {
            --primary: #FF5A00;
            --primary-light: #e65100;
            --secondary: #0f172a;
            --background: #f8fafc;
            --card-shadow: 0 4px 20px -5px rgba(0, 0, 0, 0.05);
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--background);
            color: #334155;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--secondary);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            color: white;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-box {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .nav-link {
            padding: 0.8rem 1.5rem;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.05);
            border-left-color: var(--primary);
        }

        .nav-link .material-symbols-outlined {
            font-size: 22px;
        }

        /* Topbar Styles */
        .topbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            margin-left: var(--sidebar-width);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: calc(100vh - 70px);
        }

        /* Premium Components */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #f1f5f9;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-weight: 600;
            color: var(--secondary);
            margin: 0;
        }

        .stats-card {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-light);
            border-color: var(--primary-light);
        }

        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            border-color: var(--primary);
        }

        .input-group-text {
            background: white;
            border-color: #e2e8f0;
            border-radius: 10px 0 0 10px;
            color: #64748b;
        }

        .badge {
            padding: 0.5em 0.8em;
            border-radius: 6px;
            font-weight: 500;
        }

        /* Status Colors */
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-active { background: #dcfce7; color: #166534; }
        .status-danger { background: #fee2e2; color: #991b1b; }

        @media (max-width: 992px) {
            .sidebar { left: -var(--sidebar-width); }
            .topbar, .main-wrapper { margin-left: 0; }
            body.sidebar-open .sidebar { left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo-box" style="background: var(--primary);">C</div>
            <h3 class="mb-0 fw-bold" style="font-size: 21px; color: var(--primary);">CRM DASHBOARD</h3>
        </div>
        <nav class="mt-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <span class="material-symbols-outlined">dashboard</span> Admin View
            </a>
            <a href="{{ route('sales.dashboard') }}" class="nav-link {{ request()->is('sales/*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">person_pin</span> Sales View
            </a>
            <a href="{{ route('designer.dashboard') }}" class="nav-link {{ request()->is('designer/*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">palette</span> Designer View
            </a>
            <a href="{{ route('accounts.dashboard') }}" class="nav-link {{ request()->is('accounts/*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">account_balance</span> Accounts View
            </a>
            <a href="{{ route('operations.dashboard') }}" class="nav-link {{ request()->is('operations/*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">construction</span> Operations View
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">groups</span> Team Members
            </a>
            <hr class="mx-3 border-secondary op-20">
            <a href="{{ route('admin.vendors.index') }}" class="nav-link {{ request()->is('admin/vendors*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">storefront</span> Master Vendors
            </a>
            <hr class="mx-3 border-secondary op-20">
            <a href="#" class="nav-link">
                <span class="material-symbols-outlined">settings</span> Settings
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                    <span class="material-symbols-outlined">logout</span> Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="topbar">
        <div class="d-flex align-items-center">
            <button class="btn d-lg-none" id="sidebarToggle">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <div class="search-box position-relative d-none d-md-block">
                <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-secondary op-50">search</span>
                <input type="text" class="form-control ps-5 border-0 bg-light" placeholder="Search leads, projects..." style="width: 300px;">
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-none d-xl-flex gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Admin</a>
                <a href="{{ route('sales.dashboard') }}" class="btn btn-sm btn-outline-secondary">Sales</a>
                <a href="{{ route('designer.dashboard') }}" class="btn btn-sm btn-outline-secondary">Designer</a>
                <a href="{{ route('accounts.dashboard') }}" class="btn btn-sm btn-outline-secondary">Accounts</a>
                <a href="{{ route('operations.dashboard') }}" class="btn btn-sm btn-outline-secondary">Ops</a>
            </div>
            <div class="dropdown">
                <button class="btn btn-light rounded-circle p-2 position-relative" data-bs-toggle="dropdown">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">3</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="width: 300px;">
                    <li class="dropdown-header">Recent Notifications</li>
                    <li><a class="dropdown-item rounded py-2" href="#">New Lead Assigned: FMCG Expo</a></li>
                    <li><a class="dropdown-item rounded py-2" href="#">Design Approved: TechCon 2026</a></li>
                    <li><a class="dropdown-item rounded py-2" href="#">Missed Follow-up: Client Alex</a></li>
                </ul>
            </div>
            <div class="user-profile d-flex align-items-center gap-2 ps-3 border-start">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 fw-bold" style="font-size: 14px;">{{ Auth::user()->name }}</p>
                    <span class="text-muted" style="font-size: 12px;">Administrator</span>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=FF5A00&color=fff" class="rounded-circle" width="40" height="40">
            </div>
        </div>
    </div>

    <div class="main-wrapper">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.body.classList.toggle('sidebar-open');
        });
    </script>
    @stack('scripts')
</body>
</html>
