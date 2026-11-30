<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VYNTRA Admin Portal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/vyntra.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="vyntra-body vyntra-bg-admin">
    <div class="vyntra-particles"></div>

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="mb-4 px-2">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
                    <x-vyntra-logo :size="34" :show-tagline="false" :admin-badge="true" />
                </a>
            </div>

            <nav class="flex-grow-1">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.events.index') }}" class="admin-nav-item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event"></i>
                    <span>Manage Events</span>
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="admin-nav-item {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <i class="bi bi-wallet2"></i>
                    <span>All Bookings</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="admin-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Users &amp; Roles</span>
                </a>
                <a href="{{ route('admin.organizers.index') }}" class="admin-nav-item {{ request()->routeIs('admin.organizers.*') ? 'active' : '' }}">
                    <i class="bi bi-building-check"></i>
                    <span>Organizers</span>
                </a>
                <a href="{{ route('admin.rewards.index') }}" class="admin-nav-item {{ request()->routeIs('admin.rewards.*') ? 'active' : '' }}">
                    <i class="bi bi-gift"></i>
                    <span>Users &amp; Rewards</span>
                </a>
                <a href="{{ route('admin.revenue.index') }}" class="admin-nav-item {{ request()->routeIs('admin.revenue.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Revenue Analytics</span>
                </a>
                <a href="{{ route('admin.verify.index') }}" class="admin-nav-item {{ request()->routeIs('admin.verify.*') ? 'active' : '' }}">
                    <i class="bi bi-qr-code-scan"></i>
                    <span>Verify Entry</span>
                </a>
            </nav>

            <div class="pt-3 border-top border-secondary border-opacity-25">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="admin-nav-item w-100 border-0 bg-transparent text-start text-danger-emphasis">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout Admin</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="admin-content">
            <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h2 fw-bold text-white mb-0">@yield('page-title', 'Admin Dashboard')</h1>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center gap-2 text-light small">
                        <span class="rounded-circle d-inline-block" style="width:9px;height:9px;background:#f5b942;box-shadow:0 0 8px #f5b942;"></span>
                        {{ auth()->user()->email }}
                    </span>
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle border border-warning" width="38" height="38">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light rounded-pill px-3" title="View Public Website">
                        <i class="bi bi-bell"></i>
                    </a>
                </div>
            </header>

            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/vyntra.js') }}"></script>
    @stack('scripts')
</body>
</html>
