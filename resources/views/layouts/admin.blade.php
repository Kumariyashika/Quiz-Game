<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel - QuizVibe')</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS and JS Resources compiled by Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Admin Styling Customizations -->
    <style>
        .admin-layout {
            display: grid;
            grid-template-columns: 1fr;
            min-height: 100vh;
            background: var(--bg-gradient);
            background-attachment: fixed;
            color: var(--text-primary);
        }

        @media (min-width: 992px) {
            .admin-layout {
                grid-template-columns: 280px 1fr;
            }
        }

        /* Sidebar Styling */
        .admin-sidebar {
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            border-radius: 0;
            border-top: none;
            border-left: none;
            border-bottom: none;
            height: auto;
        }

        @media (min-width: 992px) {
            .admin-sidebar {
                position: sticky;
                top: 0;
                height: 100vh;
                border-radius: 0 24px 24px 0;
                border-right: 1px solid var(--panel-border);
            }
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 2.5rem;
            padding-left: 0.5rem;
        }

        .sidebar-brand span {
            background: linear-gradient(90deg, var(--primary), #d946ef);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        @media (min-width: 992px) {
            .sidebar-menu {
                flex-direction: column;
                flex-wrap: nowrap;
            }
        }

        .menu-item {
            flex: 1 1 auto;
        }

        @media (min-width: 992px) {
            .menu-item {
                flex: none;
            }
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem 1.25rem;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.95rem;
            border: 1px solid transparent;
        }

        .menu-link:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(4px);
        }

        .menu-link.active {
            color: #fff;
            background: var(--primary);
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 4px 14px var(--primary-glow);
        }

        .menu-link svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* Topbar Controls */
        .admin-main {
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .admin-topbar {
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--panel-border);
            background: rgba(15, 23, 42, 0.2);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar-title {
            font-size: 1.4rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--text-primary) 30%, var(--primary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .topbar-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Container Area */
        .admin-container {
            padding: 2rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        /* Tables & Lists */
        .admin-card {
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--panel-border);
            background: rgba(0, 0, 0, 0.2);
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.95rem;
        }

        .admin-table th {
            padding: 1rem 1.25rem;
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid var(--panel-border);
            font-weight: 700;
            color: var(--text-primary);
        }

        .admin-table td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--panel-border);
            color: var(--text-secondary);
            vertical-align: middle;
        }

        .admin-table tr:last-child td {
            border-bottom: none;
        }

        .admin-table tr:hover td {
            background: rgba(255, 255, 255, 0.01);
            color: var(--text-primary);
        }

        /* Badges */
        .role-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .role-badge.admin {
            background: rgba(129, 140, 248, 0.15);
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .role-badge.user {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-secondary);
            border: 1px solid var(--panel-border);
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 0.5rem;
        }

        .icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 1px solid var(--panel-border);
            background: rgba(255,255,255,0.02);
            color: var(--text-secondary);
            transition: all 0.2s ease;
        }

        .icon-btn:hover {
            transform: scale(1.05);
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.1);
        }

        .icon-btn.edit:hover {
            border-color: var(--warning);
            color: var(--warning);
            background: rgba(251, 191, 36, 0.05);
        }

        .icon-btn.delete:hover {
            border-color: var(--danger);
            color: var(--danger);
            background: rgba(248, 113, 113, 0.05);
        }

        /* Alert notifications */
        .alert-toast {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            animation: slideUp 0.3s ease-out;
        }

        .alert-toast.success {
            background: rgba(52, 211, 153, 0.1);
            border: 1px solid var(--success);
            color: var(--success);
        }

        /* Stats Dashboard Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-details h3 {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            margin-bottom: 0.25rem;
        }

        .stat-details p {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.1;
        }

        .stat-icon-wrapper {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .stat-icon-wrapper.indigo { background: linear-gradient(135deg, #6366f1, #4f46e5); box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4); }
        .stat-icon-wrapper.emerald { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4); }
        .stat-icon-wrapper.rose { background: linear-gradient(135deg, #f43f5e, #e11d48); box-shadow: 0 4px 14px rgba(244, 63, 94, 0.4); }
        .stat-icon-wrapper.amber { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 14px rgba(245, 158, 11, 0.4); }

        /* Form Layouts */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>
<body>

    <div class="admin-layout">
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar glass-panel">
            <a href="{{ route('home') }}" class="sidebar-brand">
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" style="color:var(--primary);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21l8.904-4.43m-8.904-.666L8.5 21M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>QuizVibe Admin</span>
            </a>

            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="menu-link {{ Route::is('admin.dashboard') ? 'active' : '' }}" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"/></svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.categories.index') }}" class="menu-link {{ Route::is('admin.categories.*') ? 'active' : '' }}" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <span>Categories</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.questions.index') }}" class="menu-link {{ Route::is('admin.questions.*') ? 'active' : '' }}" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Questions</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.users.index') }}" class="menu-link {{ Route::is('admin.users.*') ? 'active' : '' }}" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span>Users</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.sessions.index') }}" class="menu-link {{ Route::is('admin.sessions.*') ? 'active' : '' }}" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span>Play History</span>
                    </a>
                </li>
            </ul>

            <div style="margin-top: auto; padding-top: 1.5rem; border-top: 1px solid var(--panel-border);">
                <a href="{{ route('home') }}" class="secondary-btn" style="width: 100%; text-decoration: none;" onclick="if(window.QuizSound) window.QuizSound.playClick();">
                    &larr; Exit Admin
                </a>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-main">
            <!-- Topbar Control Bar -->
            <header class="admin-topbar">
                <h1 class="topbar-title">@yield('page-title', 'Admin Dashboard')</h1>

                <div class="topbar-controls">
                    <!-- Theme Toggle -->
                    <button id="theme-toggle-btn" class="theme-btn" title="Toggle Theme" aria-label="Toggle Theme">
                        <!-- Dynamic SVG inserted via Javascript -->
                    </button>

                    <!-- Audio Toggle -->
                    <button id="audio-toggle-btn" class="audio-btn" title="Toggle Sound" aria-label="Toggle Sound">
                        <!-- Dynamic SVG inserted via Javascript -->
                    </button>

                    <!-- Admin Profile Badge -->
                    <div class="nav-user glass-panel" style="padding: 0.4rem 0.8rem;">
                        <div class="avatar" style="width:28px; height:28px; font-size:0.8rem;">AD</div>
                        <span style="font-weight:600; font-size:0.85rem;">Admin</span>
                    </div>
                </div>
            </header>

            <!-- Dynamic View Body -->
            <main class="admin-container">
                @if(session('success'))
                    <div class="alert-toast success">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-toast success" style="background: rgba(248, 113, 113, 0.1); border-color: var(--danger); color: var(--danger);">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('admin-content')
            </main>
        </div>
    </div>

</body>
</html>
