@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Manajemen Pengguna</h1>
        <p class="text-muted mb-0">Kelola akun Admin dan Laboran sistem inventaris</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-blue d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-blue"><i class="bi bi-people-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $totalUsers }}</div>
                <div class="small text-muted">Total Pengguna</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-purple d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-purple"><i class="bi bi-shield-lock-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $activeAdmins }}</div>
                <div class="small text-muted">Admin Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card stat-card-green d-flex align-items-center gap-3">
            <div class="stat-icon stat-icon-green"><i class="bi bi-person-badge-fill"></i></div>
            <div>
                <div class="fs-4 fw-bold lh-sm">{{ $activeLaborans }}</div>
                <div class="small text-muted">Laboran Aktif</div>
            </div>
        </div>
    </div>
</div>

<div class="card-clean p-4">
    <form method="GET" action="{{ route('users.index') }}" class="row g-2 mb-4">
        <div class="col-12 col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       class="form-control"
                       placeholder="Cari nama atau email pengguna...">
            </div>
        </div>
        <div class="col-6 col-md-2">
            <select name="role" class="form-select">
                <option value="">Semua Role</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="laboran" {{ $role === 'laboran' ? 'selected' : '' }}>Laboran</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-clean align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $user)
                    <tr>
                        <td>{{ $users->firstItem() + $index }}</td>
                        <td class="fw-semibold">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $user->isAdmin() ? 'badge-soft-primary' : 'badge-soft-secondary' }}">
                                {{ $user->roleLabel() }}
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill {{ $user->is_active ? 'badge-soft-success' : 'badge-soft-danger' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('users.edit', $user) }}"
                                   class="btn btn-outline-primary btn-action-icon"
                                   title="Ubah Pengguna">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('users.toggle-status', $user) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin {{ $user->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $user->name }}?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="btn {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} btn-action-icon"
                                            title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                        <i class="bi {{ $user->is_active ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada data pengguna yang sesuai filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
            </div>
            <div>{{ $users->links() }}</div>
        </div>
    @endif
</div>
@endsection
