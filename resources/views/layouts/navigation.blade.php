<nav class="navbar navbar-expand-lg navbar-dark admin-topbar shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">{{ __('ui.board_vault_admin') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">{{ __('ui.dashboard') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('boards.*') ? 'active' : '' }}" href="{{ route('boards.index') }}">{{ __('ui.boards') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('boards.scan') ? 'active' : '' }}" href="{{ route('boards.scan') }}">{{ __('ui.qr_scan') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('inventory-transactions.*') ? 'active' : '' }}" href="{{ route('inventory-transactions.index') }}">{{ __('ui.transactions') }}</a>
                </li>
                @can('create', App\Models\materials::class)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('materials.*') ? 'active' : '' }}" href="{{ route('materials.index') }}">{{ __('ui.materials') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}" href="{{ route('locations.index') }}">{{ __('ui.locations') }}</a>
                    </li>
                @endcan
                @can('manage-users')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">{{ __('ui.users') }}</a>
                    </li>
                @endcan
            </ul>

            <div class="d-flex align-items-center gap-3 text-white">
                <div class="small text-end d-none d-md-block">
                    <div class="fw-semibold">{{ Auth::user()->name }}</div>
                    <div class="opacity-75">{{ Auth::user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">{{ __('ui.log_out') }}</button>
                </form>
            </div>
        </div>
    </div>
</nav>
