<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMutation;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Location;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalItems = Item::count();
        $borrowedItems = LoanItem::whereNull('returned_at')->count();
        $maintenanceItems = Item::where('operational_status', Item::STATUS_MAINTENANCE)->count();
        $lostItems = Item::where('operational_status', Item::STATUS_LOST)->count();
        $disposedItems = Item::where('operational_status', Item::STATUS_DISPOSED)->count();
        $availableItems = Item::borrowable()->count();
        $activeLocations = Location::active()->count();

        $goodItems = Item::where('condition', Item::CONDITION_GOOD)->count();
        $minorDamageItems = Item::where('condition', Item::CONDITION_MINOR_DAMAGE)->count();
        $majorDamageItems = Item::where('condition', Item::CONDITION_MAJOR_DAMAGE)->count();

        $activeLoans = Loan::withUnreturnedItems()->count();
        $overdueLoansCount = Loan::overdue()->count();

        $categoryChartStats = Category::query()
            ->withCount([
                'items',
                'items as borrowed_items_count' => fn ($q) => $q->whereHas('activeLoanItem'),
            ])
            ->orderByDesc('items_count')
            ->orderBy('name')
            ->limit(8)
            ->get();

        $categoryChartData = [
            'labels' => $categoryChartStats->pluck('name')->values(),
            'totals' => $categoryChartStats->pluck('items_count')->values(),
            'borrowed' => $categoryChartStats->pluck('borrowed_items_count')->values(),
        ];

        $conditionChartData = [
            'labels' => ['Baik', 'Rusak Ringan', 'Rusak Berat'],
            'counts' => [$goodItems, $minorDamageItems, $majorDamageItems],
        ];

        $overdueLoans = Loan::with(['loanItems.item'])
            ->overdue()
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        $attentionItems = Item::with(['category', 'currentLocation'])
            ->where(function ($q) {
                $q->where('operational_status', Item::STATUS_MAINTENANCE)
                    ->orWhereIn('condition', [Item::CONDITION_MINOR_DAMAGE, Item::CONDITION_MAJOR_DAMAGE]);
            })
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $recentActivities = $this->buildRecentActivities();

        return view('dashboard.index', compact(
            'totalItems',
            'availableItems',
            'borrowedItems',
            'maintenanceItems',
            'lostItems',
            'disposedItems',
            'activeLocations',
            'goodItems',
            'minorDamageItems',
            'majorDamageItems',
            'activeLoans',
            'overdueLoansCount',
            'categoryChartData',
            'conditionChartData',
            'overdueLoans',
            'attentionItems',
            'recentActivities'
        ));
    }

    private function buildRecentActivities(): Collection
    {
        $loans = Loan::with('loanItems.item')
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(function (Loan $loan) {
                $firstItem = $loan->loanItems->first()?->item?->name ?? 'Barang';
                $extra = $loan->loanItems->count() > 1 ? ' (+' . ($loan->loanItems->count() - 1) . ' lainnya)' : '';

                return [
                    'title' => 'Barang dipinjam',
                    'description' => "{$firstItem}{$extra} oleh {$loan->borrower_name}",
                    'time' => $loan->created_at,
                    'icon' => 'bi-box-arrow-up-right',
                    'tone' => 'green',
                    'url' => route('loans.show', $loan),
                ];
            });

        $returns = LoanItem::with(['item', 'loan'])
            ->whereNotNull('returned_at')
            ->latest('returned_at')
            ->limit(5)
            ->get()
            ->map(function (LoanItem $loanItem) {
                return [
                    'title' => 'Barang dikembalikan',
                    'description' => ($loanItem->item?->name ?? 'Barang') . ' oleh ' . ($loanItem->loan?->borrower_name ?? '-'),
                    'time' => $loanItem->returned_at,
                    'icon' => 'bi-arrow-return-left',
                    'tone' => 'purple',
                    'url' => $loanItem->loan ? route('loans.show', $loanItem->loan) : route('returns.index'),
                ];
            });

        $mutations = ItemMutation::with(['item', 'toLocation'])
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(function (ItemMutation $mutation) {
                return [
                    'title' => 'Mutasi barang',
                    'description' => ($mutation->item?->name ?? 'Barang') . ' ke ' . ($mutation->toLocation?->name ?? '-'),
                    'time' => $mutation->created_at,
                    'icon' => 'bi-arrow-left-right',
                    'tone' => 'blue',
                    'url' => route('mutations.show', $mutation),
                ];
            });

        $newItems = Item::with('currentLocation')
            ->latest('created_at')
            ->limit(5)
            ->get()
            ->map(function (Item $item) {
                return [
                    'title' => 'Barang ditambahkan',
                    'description' => "{$item->name} di " . ($item->currentLocation?->name ?? '-'),
                    'time' => $item->created_at,
                    'icon' => 'bi-box-seam-fill',
                    'tone' => 'amber',
                    'url' => route('items.show', $item),
                ];
            });

        return collect()
            ->concat($loans)
            ->concat($returns)
            ->concat($mutations)
            ->concat($newItems)
            ->filter(fn ($entry) => $entry['time'] !== null)
            ->sortByDesc('time')
            ->take(6)
            ->values();
    }
}
