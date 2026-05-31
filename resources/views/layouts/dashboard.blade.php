<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Task Manager') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="tm-body">
    @php
        $statusFilter = request('status');
        $hasPanel = View::hasSection('panel');
    @endphp
    <div class="tm-shell {{ $hasPanel ? '' : 'tm-shell--no-panel' }}">
        <aside class="tm-sidebar">
            <div class="tm-brand">
                <span class="tm-brand-dot"></span>
                <span>{{ config('app.name', 'MyTask') }}</span>
            </div>

            <div class="tm-profile">
                <div class="tm-avatar">TM</div>
                <div>
                    <div class="tm-profile-name">Task Manager</div>
                    <div class="tm-profile-email">Plan your day</div>
                </div>
            </div>

            <nav class="tm-nav">
                <a class="tm-nav-item {{ request()->routeIs('tasks.index') && !$statusFilter ? 'is-active' : '' }}" href="{{ route('tasks.index') }}">
                    <span class="tm-nav-dot"></span>
                    Dashboard
                </a>
                <a class="tm-nav-item {{ $statusFilter === 'pending' ? 'is-active' : '' }}" href="{{ route('tasks.index', ['status' => 'pending']) }}">
                    <span class="tm-nav-dot"></span>
                    Pending
                </a>
                <a class="tm-nav-item {{ $statusFilter === 'completed' ? 'is-active' : '' }}" href="{{ route('tasks.index', ['status' => 'completed']) }}">
                    <span class="tm-nav-dot"></span>
                    Completed
                </a>
                <a class="tm-nav-item {{ request()->routeIs('tasks.create') ? 'is-active' : '' }}" href="{{ route('tasks.create') }}">
                    <span class="tm-nav-dot"></span>
                    New Task
                </a>
            </nav>

            <div class="tm-sidebar-footer">
                {{ now()->format('l, F j') }}
            </div>
        </aside>

        <main class="tm-main">
            @yield('main')
        </main>

        @if($hasPanel)
            <aside class="tm-panel">
                @yield('panel')
            </aside>
        @endif
    </div>
</body>
</html>
