<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemMutation;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MutationService
{
    public function generateCode(): string
    {
        $year = now()->format('Y');
        $prefix = "MUT-{$year}-";

        $lastCode = ItemMutation::query()
            ->where('mutation_code', 'like', "{$prefix}%")
            ->orderByDesc('mutation_code')
            ->value('mutation_code');

        $nextNumber = 1;
        if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return sprintf('%s%04d', $prefix, $nextNumber);
    }

    public function mutate(array $data, User $actor): ItemMutation
    {
        return DB::transaction(function () use ($data, $actor) {
            /** @var Item $item */
            $item = Item::query()
                ->whereKey($data['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($item->operational_status, [Item::STATUS_LOST, Item::STATUS_DISPOSED], true)) {
                throw ValidationException::withMessages([
                    'item_id' => 'Barang berstatus Hilang atau Dihapuskan tidak dapat dimutasi.',
                ]);
            }

            if ($item->loanItems()->whereNull('returned_at')->exists()) {
                throw ValidationException::withMessages([
                    'item_id' => 'Barang yang sedang dipinjam tidak dapat dimutasi hingga dikembalikan.',
                ]);
            }

            /** @var Location $toLocation */
            $toLocation = Location::query()->findOrFail($data['to_location_id']);

            if (! $toLocation->is_active) {
                throw ValidationException::withMessages([
                    'to_location_id' => 'Lokasi tujuan harus berstatus aktif.',
                ]);
            }

            if ((int) $item->current_location_id === (int) $toLocation->id) {
                throw ValidationException::withMessages([
                    'to_location_id' => 'Lokasi tujuan harus berbeda dari lokasi asal barang saat ini.',
                ]);
            }

            $fromLocationId = $item->current_location_id;

            $mutation = ItemMutation::create([
                'mutation_code' => $this->generateCode(),
                'item_id' => $item->id,
                'from_location_id' => $fromLocationId,
                'to_location_id' => $toLocation->id,
                'mutation_date' => $data['mutation_date'],
                'reason' => trim($data['reason']),
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
            ]);

            $item->update([
                'current_location_id' => $toLocation->id,
                'updated_by' => $actor->id,
            ]);

            return $mutation;
        });
    }
}
