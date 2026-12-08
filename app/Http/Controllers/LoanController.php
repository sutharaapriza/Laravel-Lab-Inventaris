<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Models\Item;
use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function __construct(
        private readonly LoanService $loanService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status', '');
        $dateFrom = $request->input('date_from', '');
        $dateTo = $request->input('date_to', '');
        $today = now()->toDateString();

        $loans = Loan::query()
            ->with(['loanItems.item', 'creator'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('loan_code', 'like', "%{$search}%")
                        ->orWhere('borrower_name', 'like', "%{$search}%")
                        ->orWhere('borrower_identifier', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', function ($query) use ($status, $today) {
                if ($status === Loan::STATUS_COMPLETED) {
                    $query->whereDoesntHave('loanItems', fn ($q) => $q->whereNull('returned_at'));
                } elseif ($status === Loan::STATUS_OVERDUE) {
                    $query->whereDate('due_date', '<', $today)
                        ->whereHas('loanItems', fn ($q) => $q->whereNull('returned_at'));
                } elseif ($status === Loan::STATUS_PARTIAL) {
                    $query->whereDate('due_date', '>=', $today)
                        ->whereHas('loanItems', fn ($q) => $q->whereNull('returned_at'))
                        ->whereHas('loanItems', fn ($q) => $q->whereNotNull('returned_at'));
                } elseif ($status === Loan::STATUS_ACTIVE) {
                    $query->whereDate('due_date', '>=', $today)
                        ->whereHas('loanItems', fn ($q) => $q->whereNull('returned_at'))
                        ->whereDoesntHave('loanItems', fn ($q) => $q->whereNotNull('returned_at'));
                }
            })
            ->when($dateFrom !== '', fn ($q) => $q->whereDate('loan_date', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($q) => $q->whereDate('loan_date', '<=', $dateTo))
            ->latest('loan_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $activeCount = Loan::withUnreturnedItems()->count();
        $overdueCount = Loan::overdue()->count();
        $completedCount = Loan::whereDoesntHave('loanItems', fn ($q) => $q->whereNull('returned_at'))->count();

        return view('loans.index', compact(
            'loans',
            'search',
            'status',
            'dateFrom',
            'dateTo',
            'activeCount',
            'overdueCount',
            'completedCount'
        ));
    }

    public function create(): View
    {
        $borrowableItems = Item::query()
            ->with(['category', 'currentLocation'])
            ->borrowable()
            ->orderBy('name')
            ->get();

        return view('loans.create', compact('borrowableItems'));
    }

    public function store(StoreLoanRequest $request): RedirectResponse
    {
        $loan = $this->loanService->create($request->validated(), $request->user());

        return redirect()
            ->route('loans.show', $loan)
            ->with('success', "Transaksi peminjaman {$loan->loan_code} berhasil disimpan.");
    }

    public function show(Loan $loan): View
    {
        $loan->load([
            'creator',
            'loanItems' => fn ($q) => $q->with(['item.category', 'item.currentLocation', 'returnedByUser'])->orderBy('id'),
        ]);

        return view('loans.show', compact('loan'));
    }
}
