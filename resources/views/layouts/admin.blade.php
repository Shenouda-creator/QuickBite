<html lang="en" data-theme="{{ auth()->user() && auth()->user()->dark_mode ? 'dark' : 'light' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | QuickBite</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        // Apply theme immediately to prevent flashing
        (function() {
            const savedTheme = localStorage.getItem('quickbite_theme');
            const userPref = {{ (auth()->user() && auth()->user()->dark_mode) ? 'true' : 'false' }};
            const theme = savedTheme || (userPref ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    
    <style>
        :root {
            --primary-color: #ff6b35;
            --primary-dark: #e85d2a;
            --secondary-color: #2b2d42;
            --sidebar-width: 260px;
            --text-color: #6c757d;
            --heading-color: #2b2d42;
            --bg-light: #f8f9fa;
            
            /* Fluid Typography Variables */
            --font-size-base: 1rem;
            --font-size-h1: clamp(1.8rem, 5vw, 2.5rem);
            --font-size-h2: clamp(1.5rem, 4vw, 2rem);
            --font-size-h3: clamp(1.2rem, 3vw, 1.5rem);
            --font-size-sm: 0.875rem;
            --font-size-xs: 0.75rem;
        }

        /* Responsive base font size */
        @media (max-width: 768px) {
            :root {
                --font-size-base: 0.9375rem;
            }
        }

        body {
            font-family: 'Public Sans', sans-serif;
            font-size: var(--font-size-base);
            background-color: var(--bg-light);
            color: var(--text-color);
            overflow-x: hidden;
            line-height: 1.6;
        }

        h1, .h1 { font-size: var(--font-size-h1); font-weight: 700; color: var(--heading-color); }
        h2, .h2 { font-size: var(--font-size-h2); font-weight: 700; color: var(--heading-color); }
        h3, .h3 { font-size: var(--font-size-h3); font-weight: 600; color: var(--heading-color); }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: #fff;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            font-size: clamp(1.2rem, 2vw, 1.5rem);
            font-weight: 700;
            color: var(--heading-color);
            text-decoration: none;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.5rem;
            color: var(--text-color);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover, .menu-item.active {
            color: var(--primary-color);
            background: rgba(255, 107, 53, 0.05);
            border-left-color: var(--primary-color);
        }

        .menu-item i {
            margin-right: 12px;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: clamp(1rem, 3vw, 2rem);
            transition: all 0.3s ease;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            transition: transform 0.2s;
            border: none;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .bg-orange-soft { background: rgba(255, 107, 53, 0.1); color: var(--primary-color); }
        .bg-blue-soft { background: rgba(13, 110, 253, 0.1); color: #0d6efd; }
        .bg-green-soft { background: rgba(25, 135, 84, 0.1); color: #198754; }
        .bg-purple-soft { background: rgba(111, 66, 193, 0.1); color: #6f42c1; }

        .stat-value {
            font-size: clamp(1.4rem, 4vw, 1.8rem);
            font-weight: 700;
            color: var(--heading-color);
            margin-bottom: 0.2rem;
        }

        .stat-label {
            color: var(--text-color);
            font-size: var(--font-size-sm);
        }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }

        /* Notifications */
        .notification-dropdown {
            width: clamp(280px, 90vw, 320px);
            max-height: 400px;
            overflow-y: auto;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 0;
        }
        .notification-header {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .notification-item {
            padding: 1rem;
            border-bottom: 1px solid #f8f9fa;
            transition: background 0.2s;
            display: flex;
            gap: 1rem;
            text-decoration: none;
            color: inherit;
        }
        .notification-item:hover {
            background: #f8f9fa;
            color: inherit;
        }
        .notification-item.unread {
            background: rgba(255, 107, 53, 0.05);
        }
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .badge-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.65rem;
            padding: 0.25em 0.6em;
            border: 2px solid #fff;
        }

        /* Dark Mode Admin Overrides */
        [data-theme="dark"] {
            --bg-light: #0a0a1a;
            --heading-color: #ffffff;
            --text-color: #cbd5e0;
            --secondary-color: #a0aec0;
        }

        [data-theme="dark"] body {
            background-color: var(--bg-light);
            color: var(--text-color);
        }

        [data-theme="dark"] .sidebar {
            background: #15152b;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            border-right: 1px solid rgba(255,255,255,0.05);
        }

        [data-theme="dark"] .sidebar-brand {
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        [data-theme="dark"] .menu-item {
            color: var(--text-color);
        }

        [data-theme="dark"] .stat-card,
        [data-theme="dark"] .card {
            background: #1f1f3a;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            color: var(--text-color);
        }

        [data-theme="dark"] h1, [data-theme="dark"] h2, [data-theme="dark"] h3, 
        [data-theme="dark"] .h1, [data-theme="dark"] .h2, [data-theme="dark"] .h3,
        [data-theme="dark"] .stat-value {
            color: white;
        }

        [data-theme="dark"] .text-muted {
            color: var(--secondary-color) !important;
        }

        [data-theme="dark"] .btn-light {
            background: #2d2d5a;
            border-color: #2d2d5a;
            color: white;
        }

        [data-theme="dark"] .btn-light:hover {
            background: #3e3e7a;
            border-color: #3e3e7a;
        }

        [data-theme="dark"] .notification-dropdown {
            background: #1f1f3a;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        [data-theme="dark"] .notification-header {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .notification-item {
            border-bottom: 1px solid rgba(255,255,255,0.05);
            color: var(--text-color);
        }

        [data-theme="dark"] .notification-item:hover {
            background: rgba(255,255,255,0.05);
        }

        [data-theme="dark"] .notification-item.unread {
            background: rgba(255, 107, 53, 0.1);
        }

        [data-theme="dark"] .notification-header h6 {
            color: white;
        }

        [data-theme="dark"] .table {
            color: var(--text-color);
        }

        [data-theme="dark"] .table thead th {
            color: white;
            border-bottom-color: rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .table tbody td {
            border-bottom-color: rgba(255,255,255,0.05);
        }

        /* Professional Admin Data Views */
        .admin-card {
            background: #fff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 2rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .admin-table {
            width: 100%;
            margin-bottom: 0;
            color: var(--text-color);
            vertical-align: middle;
        }

        .admin-table thead th {
            background-color: #f8f9fa;
            color: var(--secondary-color);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.025em;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #edf2f7;
        }

        .admin-table tbody td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #edf2f7;
            font-size: 0.95rem;
        }

        .admin-table tbody tr:last-child td { border-bottom: none; }
        .admin-table tbody tr:hover { background-color: rgba(255, 107, 53, 0.02); }

        /* Soft Badges */
        .badge-soft {
            padding: 0.35em 0.8em;
            font-weight: 600;
            border-radius: 8px;
            font-size: 0.75rem;
        }
        .badge-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; }
        .badge-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #997404; }
        .badge-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .badge-soft-primary { background-color: rgba(255, 107, 53, 0.1); color: var(--primary-color); }
        .badge-soft-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }

        /* Action Buttons */
        .action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
            border: 1px solid transparent;
            font-size: 0.9rem;
        }
        .action-btn-primary { background: rgba(255, 107, 53, 0.1); color: var(--primary-color); }
        .action-btn-primary:hover { background: var(--primary-color); color: white; }
        .action-btn-danger { background: rgba(220, 53, 69, 0.1); color: #dc3545; }
        .action-btn-danger:hover { background: #dc3545; color: white; }
        .action-btn-info { background: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
        .action-btn-info:hover { background: #0dcaf0; color: white; }

        /* Dark Mode Admin Overrides */
        [data-theme="dark"] {
            --bg-light: #0a0a1a;
            --heading-color: #ffffff;
            --text-color: #cbd5e0;
            --secondary-color: #94a3b8;
        }

        [data-theme="dark"] .admin-card {
            background: #1f1f3a;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        [data-theme="dark"] .admin-table thead th {
            background-color: #1a1a2e;
            color: #94a3b8;
            border-bottom-color: rgba(255,255,255,0.05);
        }

        [data-theme="dark"] .admin-table tbody td {
            border-bottom-color: rgba(255,255,255,0.05);
        }

        [data-theme="dark"] .admin-table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        [data-theme="dark"] .badge-soft-success { background-color: rgba(25, 135, 84, 0.2); color: #2ecc71; }
        [data-theme="dark"] .badge-soft-warning { background-color: rgba(255, 193, 7, 0.2); color: #f1c40f; }
        [data-theme="dark"] .badge-soft-danger { background-color: rgba(220, 53, 69, 0.2); color: #e74c3c; }
        [data-theme="dark"] .badge-soft-primary { background-color: rgba(255, 107, 53, 0.2); color: #ff8c5a; }

        .theme-text-bold { font-weight: 700; color: #1a202c; }
        [data-theme="dark"] .theme-text-bold { color: #ffffff !important; }

        /* Theme Toggle Icon Sync */
        #themeToggle .sun-icon { display: none; }
        #themeToggle .moon-icon { display: inline-block; }

        [data-theme="dark"] #themeToggle .sun-icon { display: inline-block; color: #ffc107; }
        [data-theme="dark"] #themeToggle .moon-icon { display: none; }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="bi bi-lightning-charge-fill text-warning me-2"></i> QuickBite
        </a>
        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
            <a href="{{ route('admin.categories.index') }}" class="menu-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Categories
            </a>
            <a href="{{ route('admin.orders.index') }}" class="menu-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-bag"></i> Orders
            </a>
            <a href="{{ route('admin.menu.index') }}" class="menu-item {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Menu Items
            </a>
            <a href="{{ route('admin.restaurants.index') }}" class="menu-item {{ request()->routeIs('admin.restaurants.*') ? 'active' : '' }}">
                <i class="bi bi-shop"></i> Restaurants
            </a>
            <a href="{{ route('admin.users.index') }}" class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Customers
            </a>
            <a href="{{ route('admin.settings') }}" class="menu-item mt-4 {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>
            <a href="{{ route('admin.roles.index') }}" class="menu-item">
                <i class="bi bi-shield-lock"></i> Roles & Permissions
            </a>
            <a href="{{ route('home') }}" class="menu-item">
                <i class="bi bi-box-arrow-left"></i> Back to Site
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="header">
            <div>
                <h2 class="fw-bold mb-1">@yield('title', 'Dashboard')</h2>
                <p class="text-muted mb-0">Welcome back, {{ auth()->user()->name ?? 'Admin' }}</p>
            </div>
            <div class="admin-profile">
                <!-- Theme Toggle -->
                <button class="btn btn-light rounded-circle p-2 me-2" id="themeToggle" title="Toggle Theme">
                    <i class="bi bi-moon-fill moon-icon"></i>
                    <i class="bi bi-sun-fill sun-icon"></i>
                </button>
                <!-- Notifications -->
                <div class="dropdown me-3">
                    <button class="btn btn-light position-relative rounded-circle p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notificationBell">
                        <i class="bi bi-bell fs-5"></i>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="position-absolute badge rounded-pill bg-danger badge-notification">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notification-dropdown">
                        <div class="notification-header">
                            <h6 class="mb-0 fw-bold">Notifications</h6>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <button class="btn btn-sm text-primary p-0" onclick="markAllAsRead()">Mark all as read</button>
                            @endif
                        </div>
                        <div class="notification-list">
                            @forelse(auth()->user()->notifications->take(5) as $notification)
                                <a href="{{ $notification->data['url'] ?? '#' }}" class="notification-item {{ $notification->read_at ? '' : 'unread' }}" onclick="markAsRead('{{ $notification->id }}')">
                                    <div class="notification-icon bg-orange-soft">
                                        <i class="bi bi-bag-check"></i>
                                    </div>
                                    <div>
                                        <p class="mb-0 small fw-bold">{{ $notification->data['message'] ?? 'New Notification' }}</p>
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-muted">
                                    <i class="bi bi-bell-slash fs-2 d-block mb-2"></i>
                                    <p class="mb-0 small">No notifications yet</p>
                                </div>
                            @endforelse
                        </div>
                        @if(auth()->user()->notifications->count() > 5)
                            <div class="p-2 border-top text-center">
                                <a href="#" class="small text-primary text-decoration-none">View all notifications</a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="text-end d-none d-sm-block">
                    <span class="d-block fw-bold">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <small class="text-muted">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</small>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=random" alt="Admin" class="admin-avatar">
            </div>
        </div>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
        
        function switchTheme(newTheme, persist = true) {
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('quickbite_theme', newTheme);
            
            if (persist && window.isAuthenticated) {
                fetch('/profile', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        dark_mode: newTheme === 'dark' ? 1 : 0,
                        _only_theme: true
                    })
                }).catch(err => console.error('Error persisting theme:', err));
            }
        }

        document.getElementById('themeToggle')?.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            switchTheme(newTheme);
        });
    </script>
    <script>
        function markAsRead(id) {
            fetch(`/admin/notifications/${id}/mark-as-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            }).catch(error => console.error('Error:', error));
        }

        function markAllAsRead() {
            fetch('/admin/notifications/mark-all-as-read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            }).then(() => location.reload()).catch(error => console.error('Error:', error));
        }
    </script>
    @stack('scripts')
</body>

</html>
