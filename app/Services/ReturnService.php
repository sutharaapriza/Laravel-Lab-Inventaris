<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturnService
{
    public function process(Loan $loan, array $data, User $actor): Loan
    {
        $returnDate = Carbon::parse($data['return_date'])->startOfDay();
        if ($returnDate->lt($loan->loan_date->copy()->startOfDay())) {
            throw ValidationException::withMessages([
                'return_date' => 'Tanggal pengembalian tidak boleh lebih awal daripada tanggal pinjam.',
            ]);
        }

        $selectedEntries = collect($data['items'] ?? [])
            ->filter(fn ($entry) => ! empty($entry['selected']));

        if ($selectedEntries->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal satu barang yang akan dikembalikan.',
            ]);
        }

        $returnedTimestamp = Carbon::parse($data['return_date'])->setTimeFrom(now());

        return DB::transaction(function () use ($loan, $selectedEntries, $returnedTimestamp, $actor) {
            $loanItemIds = $selectedEntries->keys()->map(fn ($id) => (int) $id)->values()->all();

            $loanItems = LoanItem::query()
                ->whereIn('id', $loanItemIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($loanItems->count() !== count($loanItemIds)) {
                throw ValidationException::withMessages([
                    'items' => 'Detail barang peminjaman tidak ditemukan.',
                ]);
            }

            foreach ($loanItemIds as $loanItemId) {
                /** @var LoanItem $loanItem */
                $loanItem = $loanItems->get($loanItemId);

                if ((int) $loanItem->loan_id !== (int) $loan->id) {
                    throw ValidationException::withMessages([
                        'items' => 'Barang yang dipilih bukan bagian dari transaksi peminjaman ini.',
                    ]);
                }

                if ($loanItem->isReturned()) {
                    throw ValidationException::withMessages([
                        'items' => 'Barang yang sudah dikembalikan tidak dapat diproses ulang.',
                    ]);
                }

                $entry = $selectedEntries->get($loanItemId) ?? $selectedEntries->get((string) $loanItemId);
                $returnCondition = $entry['return_condition'] ?? '';

                if (! array_key_exists($returnCondition, Item::conditionOptions())) {
                    throw ValidationException::withMessages([
                        "items.{$loanItemId}.return_condition" => 'Kondisi pengembalian barang wajib dipilih.',
                    ]);
                }

                /** @var Item $item */
                $item = Item::query()->whereKey($loanItem->item_id)->lockForUpdate()->firstOrFail();

                $loanItem->update([
                    'returned_at' => $returnedTimestamp,
                    'return_condition' => $returnCondition,
                    'return_notes' => $entry['return_notes'] ?? null,
                    'returned_by' => $actor->id,
                ]);

                $newOperationalStatus = $returnCondition === Item::CONDITION_GOOD
                    ? Item::STATUS_AVAILABLE
                    : Item::STATUS_MAINTENANCE;

                $item->update([
                    'condition' => $returnCondition,
                    'operational_status' => $newOperationalStatus,
                    'updated_by' => $actor->id,
                ]);
            }

            return $loan->fresh(['loanItems.item', 'loanItems.returnedByUser', 'creator']);
        });
    }
}
