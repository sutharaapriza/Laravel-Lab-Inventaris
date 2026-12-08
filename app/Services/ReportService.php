<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMutation;
use App\Models\Loan;
use App\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReportService
{
    public function inventoryQuery(array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $categoryId = $filters['category_id'] ?? '';
        $locationId = $filters['location_id'] ?? '';
        $condition = $filters['condition'] ?? '';
        $status = $filters['status'] ?? '';

        return Item::query()
            ->with(['category', 'currentLocation', 'activeLoanItem.loan'])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $q) use ($search) {
                    $q->where('item_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== '', fn (Builder $q) => $q->where('category_id', $categoryId))
            ->when($locationId !== '', fn (Builder $q) => $q->where('current_location_id', $locationId))
            ->when(in_array($condition, array_keys(Item::conditionOptions()), true), fn (Builder $q) => $q->where('condition', $condition))
            ->when($status !== '', function (Builder $q) use ($status) {
                if ($status === 'borrowed') {
                    $q->whereHas('activeLoanItem');
                } elseif ($status === Item::STATUS_AVAILABLE) {
                    $q->where('operational_status', Item::STATUS_AVAILABLE)
                        ->whereDoesntHave('activeLoanItem');
                } elseif (in_array($status, [Item::STATUS_MAINTENANCE, Item::STATUS_LOST, Item::STATUS_DISPOSED], true)) {
                    $q->where('operational_status', $status);
                }
            })
            ->orderBy('item_code');
    }

    public function summarizeInventory(Builder $query): array
    {
        return [
            'total' => (clone $query)->count(),
            'available' => (clone $query)
                ->where('operational_status', Item::STATUS_AVAILABLE)
                ->where('condition', Item::CONDITION_GOOD)
                ->whereDoesntHave('activeLoanItem')
                ->count(),
            'borrowed' => (clone $query)->whereHas('activeLoanItem')->count(),
            'maintenance' => (clone $query)->where('operational_status', Item::STATUS_MAINTENANCE)->count(),
            'total_value' => (float) ((clone $query)->sum('acquisition_cost') ?? 0),
        ];
    }

    public function locationSummary(array $filters): Collection
    {
        $locationId = $filters['location_id'] ?? '';
        $isActive = $filters['is_active'] ?? '';

        return Location::query()
            ->when($locationId !== '', fn (Builder $q) => $q->where('id', $locationId))
            ->when($isActive !== '', fn (Builder $q) => $q->where('is_active', $isActive === '1'))
            ->withCount([
                'items',
                'items as available_items_count' => fn (Builder $q) => $q
                    ->where('operational_status', Item::STATUS_AVAILABLE)
                    ->where('condition', Item::CONDITION_GOOD)
                    ->whereDoesntHave('activeLoanItem'),
                'items as borrowed_items_count' => fn (Builder $q) => $q->whereHas('activeLoanItem'),
                'items as maintenance_items_count' => fn (Builder $q) => $q->where('operational_status', Item::STATUS_MAINTENANCE),
                'items as inactive_items_count' => fn (Builder $q) => $q->whereIn('operational_status', [Item::STATUS_LOST, Item::STATUS_DISPOSED]),
            ])
            ->withSum('items', 'acquisition_cost')
            ->orderBy('name')
            ->get();
    }

    public function categorySummary(array $filters): Collection
    {
        $categoryId = $filters['category_id'] ?? '';
        $isActive = $filters['is_active'] ?? '';

        return Category::query()
            ->when($categoryId !== '', fn (Builder $q) => $q->where('id', $categoryId))
            ->when($isActive !== '', fn (Builder $q) => $q->where('is_active', $isActive === '1'))
            ->withCount([
                'items',
                'items as good_items_count' => fn (Builder $q) => $q->where('condition', Item::CONDITION_GOOD),
                'items as minor_damage_items_count' => fn (Builder $q) => $q->where('condition', Item::CONDITION_MINOR_DAMAGE),
                'items as major_damage_items_count' => fn (Builder $q) => $q->where('condition', Item::CONDITION_MAJOR_DAMAGE),
                'items as borrowed_items_count' => fn (Builder $q) => $q->whereHas('activeLoanItem'),
            ])
            ->withSum('items', 'acquisition_cost')
            ->orderBy('name')
            ->get();
    }

    public function conditionQuery(array $filters): Builder
    {
        $condition = $filters['condition'] ?? '';
        $categoryId = $filters['category_id'] ?? '';
        $locationId = $filters['location_id'] ?? '';

        return Item::query()
            ->with(['category', 'currentLocation', 'activeLoanItem'])
            ->when(in_array($condition, array_keys(Item::conditionOptions()), true), fn (Builder $q) => $q->where('condition', $condition))
            ->when($categoryId !== '', fn (Builder $q) => $q->where('category_id', $categoryId))
            ->when($locationId !== '', fn (Builder $q) => $q->where('current_location_id', $locationId))
            ->orderBy('condition')
            ->orderBy('item_code');
    }

    public function summarizeCondition(Builder $query): array
    {
        return [
            'total' => (clone $query)->count(),
            'good' => (clone $query)->where('condition', Item::CONDITION_GOOD)->count(),
            'minor_damage' => (clone $query)->where('condition', Item::CONDITION_MINOR_DAMAGE)->count(),
            'major_damage' => (clone $query)->where('condition', Item::CONDITION_MAJOR_DAMAGE)->count(),
        ];
    }

    public function mutationsQuery(array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $itemId = $filters['item_id'] ?? '';
        $fromLocationId = $filters['from_location_id'] ?? '';
        $toLocationId = $filters['to_location_id'] ?? '';
        $dateFrom = $filters['date_from'] ?? '';
        $dateTo = $filters['date_to'] ?? '';

        return ItemMutation::query()
            ->with(['item.category', 'fromLocation', 'toLocation', 'creator'])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $q) use ($search) {
                    $q->where('mutation_code', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhereHas('item', function (Builder $iq) use ($search) {
                            $iq->where('item_code', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($itemId !== '', fn (Builder $q) => $q->where('item_id', $itemId))
            ->when($fromLocationId !== '', fn (Builder $q) => $q->where('from_location_id', $fromLocationId))
            ->when($toLocationId !== '', fn (Builder $q) => $q->where('to_location_id', $toLocationId))
            ->when($dateFrom !== '', fn (Builder $q) => $q->whereDate('mutation_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn (Builder $q) => $q->whereDate('mutation_date', '<=', $dateTo))
            ->latest('mutation_date')
            ->latest('id');
    }

    public function loansQuery(array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $status = $filters['status'] ?? '';
        $borrowerType = $filters['borrower_type'] ?? '';
        $dateFrom = $filters['date_from'] ?? '';
        $dateTo = $filters['date_to'] ?? '';
        $today = now()->toDateString();

        return Loan::query()
            ->with(['loanItems.item', 'creator'])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $q) use ($search) {
                    $q->where('loan_code', 'like', "%{$search}%")
                        ->orWhere('borrower_name', 'like', "%{$search}%")
                        ->orWhere('borrower_identifier', 'like', "%{$search}%");
                });
            })
            ->when(in_array($borrowerType, array_keys(Loan::borrowerTypeOptions()), true), fn (Builder $q) => $q->where('borrower_type', $borrowerType))
            ->when($status !== '', function (Builder $query) use ($status, $today) {
                if ($status === Loan::STATUS_COMPLETED) {
                    $query->whereDoesntHave('loanItems', fn (Builder $q) => $q->whereNull('returned_at'));
                } elseif ($status === Loan::STATUS_OVERDUE) {
                    $query->whereDate('due_date', '<', $today)
                        ->whereHas('loanItems', fn (Builder $q) => $q->whereNull('returned_at'));
                } elseif ($status === Loan::STATUS_PARTIAL) {
                    $query->whereDate('due_date', '>=', $today)
                        ->whereHas('loanItems', fn (Builder $q) => $q->whereNull('returned_at'))
                        ->whereHas('loanItems', fn (Builder $q) => $q->whereNotNull('returned_at'));
                } elseif ($status === Loan::STATUS_ACTIVE) {
                    $query->whereDate('due_date', '>=', $today)
                        ->whereHas('loanItems', fn (Builder $q) => $q->whereNull('returned_at'))
                        ->whereDoesntHave('loanItems', fn (Builder $q) => $q->whereNotNull('returned_at'));
                }
            })
            ->when($dateFrom !== '', fn (Builder $q) => $q->whereDate('loan_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn (Builder $q) => $q->whereDate('loan_date', '<=', $dateTo))
            ->latest('loan_date')
            ->latest('id');
    }

    public function summarizeLoans(Builder $query): array
    {
        $today = now()->toDateString();

        return [
            'total' => (clone $query)->count(),
            'completed' => (clone $query)
                ->whereDoesntHave('loanItems', fn (Builder $q) => $q->whereNull('returned_at'))
                ->count(),
            'overdue' => (clone $query)
                ->whereDate('due_date', '<', $today)
                ->whereHas('loanItems', fn (Builder $q) => $q->whereNull('returned_at'))
                ->count(),
            'ongoing' => (clone $query)
                ->whereDate('due_date', '>=', $today)
                ->whereHas('loanItems', fn (Builder $q) => $q->whereNull('returned_at'))
                ->count(),
        ];
    }

    public function overdueQuery(array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        $borrowerType = $filters['borrower_type'] ?? '';
        $dueFrom = $filters['due_from'] ?? '';
        $dueTo = $filters['due_to'] ?? '';

        return Loan::query()
            ->with(['loanItems.item', 'creator'])
            ->overdue()
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $q) use ($search) {
                    $q->where('loan_code', 'like', "%{$search}%")
                        ->orWhere('borrower_name', 'like', "%{$search}%")
                        ->orWhere('borrower_identifier', 'like', "%{$search}%");
                });
            })
            ->when(in_array($borrowerType, array_keys(Loan::borrowerTypeOptions()), true), fn (Builder $q) => $q->where('borrower_type', $borrowerType))
            ->when($dueFrom !== '', fn (Builder $q) => $q->whereDate('due_date', '>=', $dueFrom))
            ->when($dueTo !== '', fn (Builder $q) => $q->whereDate('due_date', '<=', $dueTo))
            ->orderBy('due_date')
            ->orderBy('id');
    }
}
