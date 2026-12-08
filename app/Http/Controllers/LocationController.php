<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status', '');

        $locations = Location::query()
            ->withCount('items')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('building', 'like', "%{$search}%")
                        ->orWhere('room', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                if ($status === 'active') {
                    $query->where('is_active', true);
                } elseif ($status === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalLocations = Location::count();
        $activeLocations = Location::active()->count();
        $inactiveLocations = $totalLocations - $activeLocations;

        return view('locations.index', compact(
            'locations',
            'search',
            'status',
            'totalLocations',
            'activeLocations',
            'inactiveLocations'
        ));
    }

    public function create(): View
    {
        return view('locations.create');
    }

    public function store(StoreLocationRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Location::create([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'building' => $validated['building'] ?? null,
            'room' => $validated['room'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi/ruangan berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        return view('locations.edit', compact('location'));
    }

    public function update(UpdateLocationRequest $request, Location $location): RedirectResponse
    {
        $validated = $request->validated();

        $location->update([
            'code' => $validated['code'],
            'name' => $validated['name'],
            'building' => $validated['building'] ?? null,
            'room' => $validated['room'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('locations.index')
            ->with('success', 'Data lokasi/ruangan berhasil diperbarui.');
    }

    public function toggleStatus(Location $location): RedirectResponse
    {
        $targetStatus = ! $location->is_active;
        $location->update(['is_active' => $targetStatus]);

        $label = $targetStatus ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Lokasi {$location->name} berhasil {$label}.");
    }
}
