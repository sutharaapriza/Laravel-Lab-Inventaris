<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Services\ItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct(
        private readonly ItemService $itemService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $categoryId = $request->input('category_id', '');
        $locationId = $request->input('location_id', '');
        $condition = $request->input('condition', '');
        $status = $request->input('status', '');

        $items = Item::query()
            ->with(['category', 'currentLocation', 'activeLoanItem.loan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('item_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== '', fn ($q) => $q->where('category_id', $categoryId))
            ->when($locationId !== '', fn ($q) => $q->where('current_location_id', $locationId))
            ->when(in_array($condition, array_keys(Item::conditionOptions()), true), fn ($q) => $q->where('condition', $condition))
            ->when($status !== '', function ($q) use ($status) {
                if ($status === 'borrowed') {
                    $q->whereHas('activeLoanItem');
                } elseif ($status === Item::STATUS_AVAILABLE) {
                    $q->where('operational_status', Item::STATUS_AVAILABLE)
                        ->whereDoesntHave('activeLoanItem');
                } elseif (in_array($status, [Item::STATUS_MAINTENANCE, Item::STATUS_LOST, Item::STATUS_DISPOSED], true)) {
                    $q->where('operational_status', $status);
                }
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalItems = Item::count();
        $availableItems = Item::borrowable()->count();
        $maintenanceItems = Item::where('operational_status', Item::STATUS_MAINTENANCE)->count();
        $damagedItems = Item::whereIn('condition', [Item::CONDITION_MINOR_DAMAGE, Item::CONDITION_MAJOR_DAMAGE])->count();

        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('items.index', compact(
            'items',
            'search',
            'categoryId',
            'locationId',
            'condition',
            'status',
            'totalItems',
            'availableItems',
            'maintenanceItems',
            'damagedItems',
            'categories',
            'locations'
        ));
    }

    public function create(): View
    {
        $categories = Category::active()->orderBy('name')->get();
        $locations = Location::active()->orderBy('name')->get();
        $suggestedCode = $this->itemService->generateCode();

        return view('items.create', compact('categories', 'locations', 'suggestedCode'));
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $item = $this->itemService->create(
            $request->validated(),
            $request->file('image'),
            $request->user()
        );

        return redirect()
            ->route('items.show', $item)
            ->with('success', "Barang {$item->name} ({$item->item_code}) berhasil ditambahkan.");
    }

    public function show(Item $item): View
    {
        $item->load([
            'category',
            'currentLocation',
            'creator',
            'updater',
            'activeLoanItem.loan',
            'mutations' => fn ($q) => $q->with(['fromLocation', 'toLocation', 'creator'])->latest('mutation_date')->latest('id'),
            'loanItems' => fn ($q) => $q->with(['loan', 'returnedByUser'])->latest('id'),
        ]);

        return view('items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        $item->load(['category', 'currentLocation', 'activeLoanItem']);

        $categories = Category::query()
            ->where('is_active', true)
            ->orWhere('id', $item->category_id)
            ->orderBy('name')
            ->get();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $updatedItem = $this->itemService->update(
            $item,
            $request->validated(),
            $request->file('image'),
            $request->boolean('remove_image'),
            $request->user()
        );

        return redirect()
            ->route('items.show', $updatedItem)
            ->with('success', "Data barang {$updatedItem->name} berhasil diperbarui.");
    }

    public function dispose(Request $request, Item $item): RedirectResponse
    {
        $this->itemService->dispose($item, $request->user());

        return redirect()
            ->route('items.index')
            ->with('success', "Barang {$item->name} ({$item->item_code}) telah ditandai sebagai Dihapuskan.");
    }
}
