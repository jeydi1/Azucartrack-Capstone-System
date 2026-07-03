<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Azucartrack')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-page">
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="brand-lockup" href="{{ route('dashboard') }}" aria-label="Azucartrack dashboard">
                <span class="brand-mark" aria-hidden="true"></span>
                <span>
                    <strong>AZUCARTRACK</strong>
                    <small>Crop Management System</small>
                </span>
            </a>

            <nav class="side-nav" aria-label="Admin navigation">
                <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><path d="M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z"></path></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('users.index') }}" @class(['active' => request()->routeIs('users.*')])>
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><path d="M16 11a4 4 0 1 0-8 0M3 21a7 7 0 0 1 14 0M19 8v6M22 11h-6"></path></svg>
                    <span>User Management</span>
                </a>
                <a href="{{ route('crop-management.index') }}" @class(['active' => request()->routeIs('crop-management.*')])>
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><path d="M12 21c0-7-4-11-10-13 6 0 10 3 10 9 0-6 4-9 10-9-6 2-10 6-10 13z"></path></svg>
                    <span>Crop Management</span>
                </a>
                <a href="{{ route('task-management.index') }}" @class(['active' => request()->routeIs('task-management.*')])>
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><rect x="4" y="4" width="16" height="16" rx="2"></rect><path d="m8 12 2.5 2.5L16 9"></path></svg>
                    <span>Task Management</span>
                </a>
                <a href="{{ route('monitoring.index') }}" @class(['active' => request()->routeIs('monitoring.*')])>
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><rect x="5" y="5" width="14" height="16" rx="2"></rect><path d="M9 5V3h6v2"></path></svg>
                    <span>Monitoring</span>
                </a>
                <a href="{{ route('fertilizer-computation.index') }}" @class(['active' => request()->routeIs('fertilizer-computation.*')])>
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><rect x="5" y="3" width="14" height="18" rx="2"></rect><path d="M9 8h6M9 12h1M14 12h1M9 16h1M14 16h1"></path></svg>
                    <span>Fertilizer Computation</span>
                </a>
                <a href="{{ route('reports.index') }}" @class(['active' => request()->routeIs('reports.*')])>
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><path d="M4 20h16M7 17V9M12 17V4M17 17v-6"></path></svg>
                    <span>Reports</span>
                </a>
            </nav>

            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><path d="M15 17l5-5-5-5M20 12H9M11 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"></path></svg>
                    <span>Log Out</span>
                </button>
            </form>
        </aside>

        <div class="admin-workspace">
            <header class="topbar">
                <div class="topbar-date">
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><rect x="4" y="5" width="16" height="16" rx="2"></rect><path d="M8 3v4M16 3v4M4 11h16"></path></svg>
                    <span>{{ now()->format('l, d F Y') }}</span>
                </div>
                <button class="notification-button" type="button" aria-label="Notifications">
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path></svg>
                    <span></span>
                </button>
                <div class="admin-profile">
                    <span class="avatar">
                        <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8M4 21a8 8 0 0 1 16 0"></path></svg>
                    </span>
                    <span>
                        <strong>{{ auth()->user()->full_name ?? 'System Admin' }}</strong>
                        <small>{{ auth()->user()->role ?? 'Admin' }}</small>
                    </span>
                    <svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor"><path d="m6 9 6 6 6-6"></path></svg>
                </div>
            </header>

            <main class="app-main">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
