@php
    $user = auth()->user();
    $initial = strtoupper(substr($user?->name ?? 'U', 0, 1));
@endphp

<header class="app-topbar no-print">
    <div class="d-flex align-items-center gap-3">
        <button id="sidebarToggleBtn" type="button" class="btn btn-light btn-sm d-lg-none" aria-label="Buka menu navigasi">
            <i class="bi bi-list fs-5"></i>
        </button>
        <span class="text-muted small d-none d-sm-inline">
            Sistem Informasi Inventaris Barang Kampus / Lab
        </span>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="dropdown">
            <button class="btn btn-light bg-white border-0 d-flex align-items-center gap-2 dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="avatar-circle">{{ $initial }}</span>
                <span class="text-start d-none sm-inline d-sm-inline">
                    <span class="d-block fw-semibold lh-1" style="font-size: 0.88rem;">{{ $user?->name }}</span>
                    <span class="d-block text-muted" style="font-size: 0.72rem;">{{ $user?->roleLabel() }}</span>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold small">{{ $user?->name }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">{{ $user?->email }}</div>
                </li>
                <li>
                    <a class="dropdown-item py-2" href="{{ route('profile.show') }}">
                        <i class="bi bi-person me-2"></i>Profil Saya
                    </a>
                </li>
                @if ($user?->isAdmin() && Route::has('users.index'))
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('users.index') }}">
                            <i class="bi bi-people me-2"></i>Manajemen Pengguna
                        </a>
                    </li>
                @endif
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
