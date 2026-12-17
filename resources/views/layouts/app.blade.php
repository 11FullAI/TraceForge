<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TraceForge')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">T</div>
                <span>TraceForge</span>
            </div>

            <div class="nav-label">WORKSPACE</div>

            <a href="/" class="nav-item active">
                <span>◫</span> Dashboard
            </a>

            <a href="/pipelines" class="nav-item">
                <span>⌘</span> Pipelines
            </a>

            <div class="sidebar-footer">
                TraceForge v1.0<br>
                Local Environment
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <span>Workspace / @yield('page-name', 'Dashboard')</span>
                <div class="user-avatar">G</div>
            </header>

            <section class="content">
                @yield('content')
            </section>
        </main>
    </div>

    @yield('scripts')
</body>
</html>
