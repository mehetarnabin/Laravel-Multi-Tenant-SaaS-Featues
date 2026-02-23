<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — MultiTenant SaaS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg: #0a0f1e;
            --surface: #111827;
            --surface2: #1a2235;
            --border: rgba(255, 255, 255, 0.07);
            --accent: #6366f1;
            --accent2: #8b5cf6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --text: #f9fafb;
            --muted: #9ca3af;
            --card-radius: 16px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .logo-text {
            font-size: 16px;
            font-weight: 700;
        }

        .logo-sub {
            font-size: 11px;
            color: var(--accent);
            font-weight: 600;
            letter-spacing: .05em;
        }

        .nav-section {
            font-size: 11px;
            color: var(--muted);
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 2px;
            transition: all .2s;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(99, 102, 241, .15);
            color: var(--text);
        }

        .nav-item.active {
            color: var(--accent);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 12px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            color: var(--muted);
        }

        /* Main */
        .main {
            margin-left: 240px;
            padding: 32px 40px;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 800;
        }

        .page-subtitle {
            font-size: 14px;
            color: var(--muted);
            margin-top: 4px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: rgba(99, 102, 241, .2);
            color: var(--accent);
            border: 1px solid rgba(99, 102, 241, .3);
        }

        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--card-radius);
            padding: 24px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, .4);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
        }

        .stat-card.indigo::before {
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
        }

        .stat-card.emerald::before {
            background: linear-gradient(90deg, #10b981, #059669);
        }

        .stat-card.amber::before {
            background: linear-gradient(90deg, #f59e0b, #d97706);
        }

        .stat-card.rose::before {
            background: linear-gradient(90deg, #f43f5e, #e11d48);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }

        .stat-card.indigo .stat-icon {
            background: rgba(99, 102, 241, .15);
        }

        .stat-card.emerald .stat-icon {
            background: rgba(16, 185, 129, .15);
        }

        .stat-card.amber .stat-icon {
            background: rgba(245, 158, 11, .15);
        }

        .stat-card.rose .stat-icon {
            background: rgba(244, 63, 94, .15);
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        /* Cards grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--card-radius);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            text-align: left;
            padding: 12px 24px;
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: .06em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px 24px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: rgba(255, 255, 255, .02);
        }

        .tag {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .tag-admin {
            background: rgba(99, 102, 241, .2);
            color: #a5b4fc;
        }

        .tag-user {
            background: rgba(156, 163, 175, .1);
            color: var(--muted);
        }

        .tag-company {
            background: rgba(16, 185, 129, .15);
            color: #6ee7b7;
        }

        .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-name {
            font-weight: 600;
        }

        .user-email {
            font-size: 11px;
            color: var(--muted);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: opacity .2s, transform .15s;
        }

        .btn:hover {
            opacity: .85;
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-danger {
            background: rgba(239, 68, 68, .2);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, .3);
        }

        .flash {
            padding: 14px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 500;
            background: rgba(16, 185, 129, .15);
            color: #6ee7b7;
            border: 1px solid rgba(16, 185, 129, .3);
        }

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">🏢</div>
            <div>
                <div class="logo-text">TenantSaaS</div>
                <div class="logo-sub">Admin Panel</div>
            </div>
        </div>

        <div class="nav-section" style="margin-bottom:8px;">Menu</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item active">📊 Dashboard</a>
        <a href="{{ route('projects.index') }}" class="nav-item">📁 Projects</a>

        <div class="sidebar-footer">
            Logged in as<br>
            <strong>{{ auth()->user()?->name ?? 'Guest' }}</strong>
        </div>
    </aside>

    <main class="main">
        <div class="page-header">
            <div>
                <div class="page-title">Admin Dashboard</div>
                <div class="page-subtitle">Platform-wide overview — all tenants visible</div>
            </div>
            <div class="badge">🔐 Super Admin</div>
        </div>

        @if(session('success'))
        <div class="flash">✅ {{ session('success') }}</div>
        @endif

        {{-- Stats --}}
        <div class="stats-grid">
            <div class="stat-card indigo">
                <div class="stat-icon">👥</div>
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card emerald">
                <div class="stat-icon">🏢</div>
                <div class="stat-value">{{ $totalCompanies }}</div>
                <div class="stat-label">Companies / Tenants</div>
            </div>
            <div class="stat-card amber">
                <div class="stat-icon">📂</div>
                <div class="stat-value">{{ $totalProjects }}</div>
                <div class="stat-label">Total Projects</div>
            </div>
            <div class="stat-card rose">
                <div class="stat-icon">🛡️</div>
                <div class="stat-value">{{ $adminUsers }}</div>
                <div class="stat-label">Admin Users</div>
            </div>
        </div>

        <div class="content-grid">

            {{-- Companies table --}}
            <div class="card">
                <div class="card-header">
                    <div class="card-title">🏢 Tenants / Companies</div>
                    <span class="tag tag-company">{{ $totalCompanies }} total</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company</th>
                            <th>Users</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($companies as $company)
                        <tr>
                            <td style="color:var(--muted)">{{ $company->id }}</td>
                            <td><strong>{{ $company->name }}</strong></td>
                            <td>
                                <span class="tag tag-company">{{ $company->users_count }}</span>
                            </td>
                            <td style="color:var(--muted)">{{ $company->created_at?->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="color:var(--muted);text-align:center;padding:32px">No companies found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Recent users --}}
            <div class="card">
                <div class="card-header">
                    <div class="card-title">👤 Recent Users</div>
                    <span class="tag tag-user">{{ $totalUsers }} total</span>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentUsers as $user)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="user-name">{{ $user->name }}</div>
                                        <div class="user-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($user->is_admin)
                                <span class="tag tag-admin">🛡️ Admin</span>
                                @else
                                <span class="tag tag-user">User</span>
                                @endif
                            </td>
                            <td>
                                @if($user->is_admin)
                                <form method="POST" action="{{ route('admin.revokeAdmin', $user) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-danger">Revoke</button>
                                </form>
                                @else
                                <form method="POST" action="{{ route('admin.makeAdmin', $user) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-primary">Make Admin</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="color:var(--muted);text-align:center;padding:32px">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </main>

</body>

</html>