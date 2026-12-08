<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanService
{
    public function generateCode(): string
    {
        $year = now()->format('Y');
        $prefix = "PJM-{$year}-";

        $lastCode = Loan::query()
            ->where('loan_code', 'like', "{$prefix}%")
            ->orderByDesc('loan_code')
            ->value('loan_code');

        $nextNumber = 1;
        if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return sprintf('%s%04d', $prefix, $nextNumber);
    }

    public function create(array $data, User $actor): Loan
    {
        $itemIds = array_values(array_unique(array_map('intval', $data['item_ids'] ?? [])));

        if (count($itemIds) === 0) {
            throw ValidationException::withMessages([
                'item_ids' => 'Transaksi peminjaman harus memiliki minimal satu barang.',
            ]);
        }

        if (count($itemIds) !== count($data['item_ids'] ?? [])) {
            throw ValidationException::withMessages([
                'item_ids' => 'Barang yang sama tidak boleh dimasukkan dua kali dalam satu transaksi.',
            ]);
        }

        return DB::transaction(function () use ($data, $itemIds, $actor) {
            $items = Item::query()
                ->whereIn('id', $itemIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($items->count() !== count($itemIds)) {
                throw ValidationException::withMessages([
                    'item_ids' => 'Sebagian barang yang dipilih tidak ditemukan.',
                ]);
            }

            $activeBorrowedIds = LoanItem::query()
                ->whereIn('item_id', $itemIds)
                ->whereNull('returned_at')
                ->lockForUpdate()
                ->pluck('item_id')
                ->all();

            foreach ($itemIds as $itemId) {
                /** @var Item $item */
                $item = $items->get($itemId);

                if (in_array($itemId, $activeBorrowedIds, true)) {
                    throw ValidationException::withMessages([
                        'item_ids' => "Barang {$item->name} ({$item->item_code}) sedang dipinjam pada transaksi lain.",
                    ]);
                }

                if ($item->operational_status !== Item::STATUS_AVAILABLE || $item->condition !== Item::CONDITION_GOOD) {
                    throw ValidationException::withMessages([
                        'item_ids' => "Barang {$item->name} ({$item->item_code}) tidak memenuhi syarat untuk dipinjam.",
                    ]);
                }
            }

            $loan = Loan::create([
                'loan_code' => $this->generateCode(),
                'borrower_name' => trim($data['borrower_name']),
                'borrower_type' => $data['borrower_type'],
                'borrower_identifier' => $data['borrower_identifier'] ?? null,
                'borrower_phone' => $data['borrower_phone'] ?? null,
                'borrower_unit' => $data['borrower_unit'] ?? null,
                'loan_date' => $data['loan_date'],
                'due_date' => $data['due_date'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            foreach ($itemIds as $itemId) {
                LoanItem::create([
                    'loan_id' => $loan->id,
                    'item_id' => $itemId,
                ]);
            }

            return $loan->load(['loanItems.item', 'creator']);
        });
    }
}
