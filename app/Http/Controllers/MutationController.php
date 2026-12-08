<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMutationRequest;
use App\Models\Item;
use App\Models\ItemMutation;
use App\Models\Location;
use App\Services\MutationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MutationController extends Controller
{
    public function __construct(
        private readonly MutationService $mutationService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $itemId = $request->input('item_id', '');
        $fromLocationId = $request->input('from_location_id', '');
        $toLocationId = $request->input('to_location_id', '');
        $dateFrom = $request->input('date_from', '');
        $dateTo = $request->input('date_to', '');

        $mutations = ItemMutation::query()
            ->with(['item', 'fromLocation', 'toLocation', 'creator'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('mutation_code', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhereHas('item', function ($iq) use ($search) {
                            $iq->where('item_code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($itemId !== '', fn ($q) => $q->where('item_id', $itemId))
            ->when($fromLocationId !== '', fn ($q) => $q->where('from_location_id', $fromLocationId))
            ->when($toLocationId !== '', fn ($q) => $q->where('to_location_id', $toLocationId))
            ->when($dateFrom !== '', fn ($q) => $q->whereDate('mutation_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($q) => $q->whereDate('mutation_date', '<=', $dateTo))
            ->latest('mutation_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $items = Item::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('mutations.index', compact(
            'mutations',
            'items',
            'locations',
            'search',
            'itemId',
            'fromLocationId',
            'toLocationId',
            'dateFrom',
            'dateTo'
        ));
    }

    public function create(Request $request): View
    {
        $items = Item::query()
            ->with('currentLocation')
            ->whereNotIn('operational_status', [Item::STATUS_LOST, Item::STATUS_DISPOSED])
            ->whereDoesntHave('loanItems', fn ($q) => $q->whereNull('returned_at'))
            ->orderBy('name')
            ->get();

        $locations = Location::active()->orderBy('name')->get();
        $selectedItemId = $request->input('item_id', '');

        return view('mutations.create', compact('items', 'locations', 'selectedItemId'));
    }

    public function store(StoreMutationRequest $request): RedirectResponse
    {
        $mutation = $this->mutationService->mutate($request->validated(), $request->user());

        return redirect()
            ->route('mutations.show', $mutation)
            ->with('success', "Mutasi barang {$mutation->mutation_code} berhasil dicatat dan lokasi barang telah diperbarui.");
    }

    public function show(ItemMutation $mutation): View
    {
        $mutation->load(['item.category', 'fromLocation', 'toLocation', 'creator']);

        return view('mutations.show', compact('mutation'));
    }
}
