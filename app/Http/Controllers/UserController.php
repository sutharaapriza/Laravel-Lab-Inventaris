<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $role = $request->input('role', '');
        $status = $request->input('status', '');

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, [User::ROLE_ADMIN, User::ROLE_LABORAN], true), fn ($q) => $q->where('role', $role))
            ->when($status !== '', function ($q) use ($status) {
                if ($status === 'active') {
                    $q->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $q->where('is_active', false);
                }
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::count();
        $activeAdmins = User::where('role', User::ROLE_ADMIN)->where('is_active', true)->count();
        $activeLaborans = User::where('role', User::ROLE_LABORAN)->where('is_active', true)->count();

        return view('users.index', compact(
            'users',
            'search',
            'role',
            'status',
            'totalUsers',
            'activeAdmins',
            'activeLaborans'
        ));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $newIsActive = $request->boolean('is_active');
        $newRole = $validated['role'];

        if ($this->wouldRemoveLastActiveAdmin($user, $newRole, $newIsActive)) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Sistem harus memiliki minimal satu akun Admin aktif. Admin aktif terakhir tidak dapat dinonaktifkan atau diubah rolenya.',
                ]);
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $newRole,
            'is_active' => $newIsActive,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        $targetStatus = ! $user->is_active;

        if (! $targetStatus && $this->wouldRemoveLastActiveAdmin($user, $user->role, false)) {
            return back()->with('error', 'Admin aktif terakhir tidak dapat dinonaktifkan.');
        }

        $user->update(['is_active' => $targetStatus]);

        $label = $targetStatus ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$user->name} berhasil {$label}.");
    }

    private function wouldRemoveLastActiveAdmin(User $user, string $newRole, bool $newIsActive): bool
    {
        $wasActiveAdmin = $user->isAdmin() && $user->is_active;
        $remainsActiveAdmin = $newRole === User::ROLE_ADMIN && $newIsActive;

        if (! $wasActiveAdmin || $remainsActiveAdmin) {
            return false;
        }

        $otherActiveAdmins = User::where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->where('id', '!=', $user->id)
            ->count();

        return $otherActiveAdmins === 0;
    }
}
