<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProcessReturnRequest;
use App\Models\Loan;
use App\Services\ReturnService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function __construct(
        private readonly ReturnService $returnService
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $loans = Loan::query()
            ->with(['loanItems.item', 'creator'])
            ->withUnreturnedItems()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('loan_code', 'like', "%{$search}%")
                        ->orWhere('borrower_name', 'like', "%{$search}%")
                        ->orWhere('borrower_identifier', 'like', "%{$search}%");
                });
            })
            ->orderBy('due_date')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('returns.index', compact('loans', 'search'));
    }

    public function store(ProcessReturnRequest $request, Loan $loan): RedirectResponse
    {
        $updatedLoan = $this->returnService->process($loan, $request->validated(), $request->user());

        $message = $updatedLoan->computedStatus() === Loan::STATUS_COMPLETED
            ? "Seluruh barang pada transaksi {$updatedLoan->loan_code} telah dikembalikan (Selesai)."
            : "Pengembalian barang pada transaksi {$updatedLoan->loan_code} berhasil diproses.";

        return redirect()
            ->route('loans.show', $updatedLoan)
            ->with('success', $message);
    }
}
