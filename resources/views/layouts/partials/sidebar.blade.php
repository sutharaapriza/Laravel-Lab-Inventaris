@php
    $user = auth()->user();
@endphp

<aside id="appSidebar" class="app-sidebar no-print">
    <div class="sidebar-brand d-flex align-items-center gap-3">
        <span class="sidebar-brand-icon">
            <i class="bi bi-box-seam-fill"></i>
        </span>
        <div>
            <div class="sidebar-brand-title">Inventaris Lab</div>
            <div class="sidebar-brand-subtitle">Universitas Pamulang</div>
        </div>
    </div>

    <nav class="sidebar-nav nav flex-column">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill"></i>
            <span>Dashboard</span>
        </a>

        @if (Route::has('items.index'))
            <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Barang</span>
            </a>
        @endif

        @if (Route::has('categories.index'))
            <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-collection"></i>
                <span>Kategori</span>
            </a>
        @endif

        @if (Route::has('locations.index'))
            <a href="{{ route('locations.index') }}" class="nav-link {{ request()->routeIs('locations.*') ? 'active' : '' }}">
                <i class="bi bi-geo-alt"></i>
                <span>Lokasi</span>
            </a>
        @endif

        @if (Route::has('mutations.index'))
            <a href="{{ route('mutations.index') }}" class="nav-link {{ request()->routeIs('mutations.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i>
                <span>Mutasi</span>
            </a>
        @endif

        @if (Route::has('loans.index'))
            <a href="{{ route('loans.index') }}" class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check"></i>
                <span>Peminjaman</span>
            </a>
        @endif

        @if (Route::has('returns.index'))
            <a href="{{ route('returns.index') }}" class="nav-link {{ request()->routeIs('returns.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-return-left"></i>
                <span>Pengembalian</span>
            </a>
        @endif

        @if (Route::has('reports.index'))
            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan</span>
            </a>
        @endif

        <div class="sidebar-divider"></div>

        @if ($user?->isAdmin() && Route::has('users.index'))
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Pengguna</span>
            </a>
        @endif

        <a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Profil</span>
        </a>

        <form action="{{ route('logout') }}" method="POST" class="mt-1">
            @csrf
            <button type="submit" class="nav-link nav-link-logout w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>
        </form>
    </nav>
</aside>
