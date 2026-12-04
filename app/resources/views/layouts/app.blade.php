<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Brix POS') — Brix Computer Trading</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:        #0f172a;
            --surface:   #1e293b;
            --border:    #334155;
            --text:      #f1f5f9;
            --muted:     #64748b;
            --accent:    #38bdf8;
            --accent-dk: #0284c7;
            --success:   #22c55e;
            --warning:   #f59e0b;
            --danger:    #ef4444;
            --sidebar-w: 220px;
        }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 14px;
            display: flex;
            min-height: 100vh;
        }

        /* ── Sidebar ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 20px 16px 16px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-brand h1 { color: var(--accent); font-size: 18px; font-weight: 700; }
        .sidebar-brand p  { color: var(--muted);  font-size: 11px; margin-top: 2px; }

        .sidebar-nav { flex: 1; overflow-y: auto; padding: 12px 0; }
        .nav-section {
            padding: 8px 16px 4px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 13px;
            border-left: 3px solid transparent;
            transition: all .15s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--text);
            background: rgba(56,189,248,.07);
            border-left-color: var(--accent);
        }
        .nav-icon { width: 16px; text-align: center; opacity: .7; }

        .sidebar-user {
            padding: 12px 16px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .avatar {
            width: 32px; height: 32px;
            background: var(--accent-dk);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px; flex-shrink: 0;
        }
        .user-name  { font-size: 13px; font-weight: 500; }
        .user-role  { font-size: 11px; color: var(--muted); text-transform: capitalize; }
        .logout-btn {
            margin-left: auto;
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 16px;
            padding: 4px;
        }
        .logout-btn:hover { color: var(--danger); }

        /* ── Main ── */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar h2 { font-size: 16px; font-weight: 600; }
        .content { padding: 24px; flex: 1; }

        /* ── Cards ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 20px;
        }
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 16px;
        }
        .stat-label { color: var(--muted); font-size: 12px; margin-bottom: 6px; }
        .stat-value { font-size: 24px; font-weight: 700; }
        .stat-value.money::before { content: '₱'; font-size: 14px; vertical-align: top; margin-top: 4px; display: inline-block; color: var(--muted); }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>Brix POS</h1>
        <p>Brix Computer Trading</p>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        @if(auth()->user()->isManager())
        <a href="{{ route('analytics') }}" class="nav-link {{ request()->routeIs('analytics') ? 'active' : '' }}">
            <span class="nav-icon">📊</span> Analytics
        </a>
        @endif

        <div class="nav-section">Sales</div>
        <a href="#" class="nav-link"><span class="nav-icon">🛒</span> POS</a>
        <a href="#" class="nav-link"><span class="nav-icon">📋</span> Sales History</a>
        <a href="#" class="nav-link"><span class="nav-icon">↩️</span> Refunds</a>

        <div class="nav-section">Inventory</div>
        <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <span class="nav-icon">📦</span> Products
        </a>
        <a href="#" class="nav-link"><span class="nav-icon">🏭</span> Stock Levels</a>
        <a href="#" class="nav-link"><span class="nav-icon">🚚</span> Transfers</a>
        <a href="#" class="nav-link"><span class="nav-icon">🛍️</span> Purchase Orders</a>

        <div class="nav-section">Customers</div>
        <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <span class="nav-icon">👥</span> Customers
        </a>
        <a href="{{ route('loans.index') }}" class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
            <span class="nav-icon">💰</span> Loans
        </a>
        <a href="{{ route('subscribers.index') }}" class="nav-link {{ request()->routeIs('subscribers.*') ? 'active' : '' }}">
            <span class="nav-icon">📡</span> Subscribers
        </a>

        <div class="nav-section">Services</div>
        <a href="{{ route('repairs.index') }}" class="nav-link {{ request()->routeIs('repairs.*') ? 'active' : '' }}">
            <span class="nav-icon">🔧</span> Repair Jobs
        </a>

        <div class="nav-section">Admin</div>
        <a href="#" class="nav-link"><span class="nav-icon">📈</span> Reports</a>
        @if(auth()->user()->isManager())
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <span class="nav-icon">👤</span> Users
        </a>
        @endif
        <a href="#" class="nav-link"><span class="nav-icon">⚙️</span> Settings</a>
    </nav>

    <div class="sidebar-user">
        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div>
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ auth()->user()->role?->name }}</div>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-left:auto">
            @csrf
            <button type="submit" class="logout-btn" title="Logout">⏻</button>
        </form>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <h2>@yield('page-title', 'Dashboard')</h2>
        <div style="color:var(--muted);font-size:12px;">
            {{ now()->format('l, F j, Y') }}
            &nbsp;|&nbsp;
            {{ auth()->user()->station?->name ?? 'No Station' }}
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>
</div>

</body>
</html>
