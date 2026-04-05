<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KantinKu')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=space-grotesk:400,500,600,700" rel="stylesheet" />
    <style>
        :root {
            --bg: #e8e8e8;
            --surface: #ffffff;
            --surface-soft: #f4f4f4;
            --text: #121212;
            --muted: #5b5b5b;
            --primary: #111111;
            --primary-dark: #000000;
            --danger: #1d1d1d;
            --warning: #3f3f3f;
            --shadow: 0 18px 42px rgba(0, 0, 0, 0.08);
            --radius: 18px;
            --radius-sm: 12px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: "Space Grotesk", "Segoe UI", Arial, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 6% 0%, #ffffff 0%, transparent 34%),
                radial-gradient(circle at 90% 8%, #d9d9d9 0%, transparent 30%),
                linear-gradient(130deg, #efefef 0%, #dfdfdf 52%, #f8f8f8 100%),
                var(--bg);
            min-height: 100vh;
            letter-spacing: 0.01em;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: linear-gradient(95deg, #000000 0%, #232323 45%, #3a3a3a 100%);
            color: #fff;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24);
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
        }

        .navbar-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 12px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .navbar-brand {
            color: #fff;
            text-decoration: none;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .navbar-menu {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .navbar-menu a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 8px;
            transition: 0.2s ease;
            display: inline-block;
        }

        .navbar-menu a:hover,
        .navbar-menu a.active {
            background: rgba(255, 255, 255, 0.24);
            color: #fff;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 12px;
        }

        .user-pill .role {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            padding: 4px 8px;
            border-radius: 999px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-size: 11px;
        }

        .logout-btn,
        .btn {
            border: none;
            border-radius: 10px;
            padding: 10px 14px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 700;
            transition: 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-muted { background: #e2e2e2; color: #171717; }
        .btn-muted:hover { background: #cecece; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #090909; }

        .logout-btn {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .logout-btn:hover { background: rgba(255, 255, 255, 0.24); }

        .container {
            max-width: 1200px;
            margin: 28px auto;
            padding: 0 20px 30px;
        }

        .page-header {
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-size: 32px;
            line-height: 1.2;
            margin-bottom: 8px;
            letter-spacing: -0.01em;
        }

        .page-header p {
            color: var(--muted);
            font-size: 15px;
        }

        .card {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 22px;
            border: 1px solid #d9d9d9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid #dfdfdf;
            border-radius: var(--radius-sm);
            padding: 16px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.06);
        }

        .stat-label { color: var(--muted); font-size: 13px; margin-bottom: 8px; }
        .stat-value { font-size: 24px; font-weight: 800; }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .action-card {
            background: linear-gradient(140deg, #0c0c0c 0%, #2f2f2f 50%, #595959 100%);
            color: #fff;
            border-radius: var(--radius-sm);
            padding: 18px;
            text-decoration: none;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.22);
            transition: transform 0.2s ease;
        }

        .action-card:hover { transform: translateY(-2px); }
        .action-card h3 { margin-bottom: 6px; font-size: 16px; }
        .action-card p { font-size: 13px; opacity: 0.9; }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
            border: 1px solid;
        }

        .alert-success { background: #f1f1f1; color: #1a1a1a; border-color: #c8c8c8; }
        .alert-error { background: #eeeeee; color: #191919; border-color: #bdbdbd; }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .badge-success { background: #e8e8e8; color: #101010; }
        .badge-warning { background: #d7d7d7; color: #111111; }
        .badge-danger { background: #c6c6c6; color: #111111; }
        .badge-info { background: #efefef; color: #0f0f0f; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dedede;
            vertical-align: top;
        }

        th {
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
        }

        .form-group { margin-bottom: 14px; }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #222222;
            font-weight: 700;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid #c7c7c7;
            font: inherit;
            color: var(--text);
            background: #fff;
        }

        input:focus, select:focus, textarea:focus {
            outline: 2px solid #b9b9b9;
            border-color: #444444;
        }

        .text-muted { color: var(--muted); }
        .error-text { color: var(--danger); font-size: 13px; margin-top: 4px; display: block; }

        .stack { display: grid; gap: 16px; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .inline-form { display: inline; }

        @media (max-width: 768px) {
            .container { margin-top: 16px; padding: 0 14px 20px; }
            .page-header h1 { font-size: 24px; }
            .navbar-content { padding: 10px 14px; }
        }
    </style>
    @yield('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $role = $user?->role?->name;
    @endphp

    <nav class="navbar">
        <div class="navbar-content">
            <a href="{{ route('dashboard') }}" class="navbar-brand">KantinKu</a>

            @if($user)
                <ul class="navbar-menu">
                    @if($role === 'siswa')
                        <li><a href="{{ route('siswa.dashboard') }}" class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('siswa.menus') }}" class="{{ request()->routeIs('siswa.menus') ? 'active' : '' }}">Menu</a></li>
                        <li><a href="{{ route('siswa.orders') }}" class="{{ request()->routeIs('siswa.orders') ? 'active' : '' }}">Pesanan</a></li>
                        <li><a href="{{ route('siswa.balance') }}" class="{{ request()->routeIs('siswa.balance') ? 'active' : '' }}">E-Wallet</a></li>
                    @elseif($role === 'admin_kantin')
                        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('admin.menus.index') }}" class="{{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">Menu</a></li>
                        <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Pesanan</a></li>
                        <li><a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">Laporan</a></li>
                    @elseif($role === 'super_admin')
                        <li><a href="{{ route('superadmin.dashboard') }}" class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('superadmin.users.index') }}" class="{{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}">Pengguna</a></li>
                        <li><a href="{{ route('superadmin.canteens.index') }}" class="{{ request()->routeIs('superadmin.canteens.*') ? 'active' : '' }}">Kantin</a></li>
                        <li><a href="{{ route('superadmin.reports') }}" class="{{ request()->routeIs('superadmin.reports') ? 'active' : '' }}">Laporan</a></li>
                    @endif
                </ul>

                <div class="navbar-right">
                    <div class="user-pill">
                        <span>{{ $user->name }}</span>
                        <span class="role">{{ str_replace('_', ' ', $role) }}</span>
                    </div>
                    <a href="{{ route('profile.show') }}" class="logout-btn">Profil</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </div>
            @endif
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>


