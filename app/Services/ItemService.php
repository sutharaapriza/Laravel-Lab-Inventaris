<?php

namespace App\Services;

use App\Models\Item;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ItemService
{
    public function generateCode(): string
    {
        $year = now()->format('Y');
        $prefix = "INV-{$year}-";

        $lastCode = Item::query()
            ->where('item_code', 'like', "{$prefix}%")
            ->orderByDesc('item_code')
            ->value('item_code');

        $nextNumber = 1;
        if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return sprintf('%s%04d', $prefix, $nextNumber);
    }

    public function create(array $data, ?UploadedFile $image, User $actor): Item
    {
        return DB::transaction(function () use ($data, $image, $actor) {
            $condition = $data['condition'];
            $operationalStatus = $this->resolveOperationalStatusForCreate(
                $condition,
                $data['operational_status'] ?? null,
                $actor
            );

            $imagePath = $image ? $image->store('items', 'public') : null;
            $itemCode = ! empty($data['item_code']) ? strtoupper(trim($data['item_code'])) : $this->generateCode();

            return Item::create([
                'item_code' => $itemCode,
                'name' => trim($data['name']),
                'category_id' => $data['category_id'],
                'current_location_id' => $data['current_location_id'],
                'brand' => $data['brand'] ?? null,
                'model' => $data['model'] ?? null,
                'serial_number' => ! empty($data['serial_number']) ? trim($data['serial_number']) : null,
                'acquisition_date' => $data['acquisition_date'] ?? null,
                'acquisition_source' => $data['acquisition_source'] ?? null,
                'acquisition_cost' => $data['acquisition_cost'] ?? null,
                'condition' => $condition,
                'operational_status' => $operationalStatus,
                'image_path' => $imagePath,
                'description' => $data['description'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);
        });
    }

    public function update(Item $item, array $data, ?UploadedFile $image, bool $removeImage, User $actor): Item
    {
        return DB::transaction(function () use ($item, $data, $image, $removeImage, $actor) {
            $condition = $data['condition'];
            $requestedStatus = $data['operational_status'] ?? $item->operational_status;

            $operationalStatus = $this->resolveOperationalStatusForUpdate(
                $item,
                $condition,
                $requestedStatus,
                $actor
            );

            $imagePath = $item->image_path;

            if ($removeImage && $imagePath) {
                Storage::disk('public')->delete($imagePath);
                $imagePath = null;
            }

            if ($image) {
                if ($imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $image->store('items', 'public');
            }

            $item->update([
                'item_code' => ! empty($data['item_code']) ? strtoupper(trim($data['item_code'])) : $item->item_code,
                'name' => trim($data['name']),
                'category_id' => $data['category_id'],
                'brand' => $data['brand'] ?? null,
                'model' => $data['model'] ?? null,
                'serial_number' => ! empty($data['serial_number']) ? trim($data['serial_number']) : null,
                'acquisition_date' => $data['acquisition_date'] ?? null,
                'acquisition_source' => $data['acquisition_source'] ?? null,
                'acquisition_cost' => $data['acquisition_cost'] ?? null,
                'condition' => $condition,
                'operational_status' => $operationalStatus,
                'image_path' => $imagePath,
                'description' => $data['description'] ?? null,
                'notes' => $data['notes'] ?? null,
                'updated_by' => $actor->id,
            ]);

            return $item->fresh();
        });
    }

    public function dispose(Item $item, User $actor): Item
    {
        if (! $actor->isAdmin()) {
            throw new AuthorizationException('Hanya Admin yang dapat menghapuskan barang dari operasional.');
        }

        if ($item->isCurrentlyBorrowed()) {
            throw ValidationException::withMessages([
                'operational_status' => 'Barang yang sedang dipinjam tidak dapat dihapuskan sebelum pengembalian selesai.',
            ]);
        }

        $item->update([
            'operational_status' => Item::STATUS_DISPOSED,
            'updated_by' => $actor->id,
        ]);

        return $item->fresh();
    }

    private function resolveOperationalStatusForCreate(string $condition, ?string $requestedStatus, User $actor): string
    {
        if (in_array($condition, [Item::CONDITION_MINOR_DAMAGE, Item::CONDITION_MAJOR_DAMAGE], true)) {
            if ($requestedStatus === Item::STATUS_AVAILABLE) {
                throw ValidationException::withMessages([
                    'operational_status' => 'Barang dengan kondisi rusak tidak boleh berstatus Tersedia.',
                ]);
            }

            if (in_array($requestedStatus, [Item::STATUS_LOST, Item::STATUS_DISPOSED], true) && ! $actor->isAdmin()) {
                throw new AuthorizationException('Hanya Admin yang dapat menetapkan status Hilang atau Dihapuskan.');
            }

            return $requestedStatus ?: Item::STATUS_MAINTENANCE;
        }

        if (in_array($requestedStatus, [Item::STATUS_LOST, Item::STATUS_DISPOSED], true) && ! $actor->isAdmin()) {
            throw new AuthorizationException('Hanya Admin yang dapat menetapkan status Hilang atau Dihapuskan.');
        }

        return $requestedStatus ?: Item::STATUS_AVAILABLE;
    }

    private function resolveOperationalStatusForUpdate(Item $item, string $condition, string $requestedStatus, User $actor): string
    {
        $isRestrictedStatusChange = in_array($requestedStatus, [Item::STATUS_LOST, Item::STATUS_DISPOSED], true)
            && $requestedStatus !== $item->operational_status;

        if ($isRestrictedStatusChange && ! $actor->isAdmin()) {
            throw new AuthorizationException('Hanya Admin yang dapat mengubah status menjadi Hilang atau Dihapuskan.');
        }

        if ($item->isCurrentlyBorrowed() && in_array($requestedStatus, [Item::STATUS_LOST, Item::STATUS_DISPOSED], true)) {
            throw ValidationException::withMessages([
                'operational_status' => 'Barang yang sedang dipinjam tidak boleh diubah menjadi Hilang atau Dihapuskan.',
            ]);
        }

        if (in_array($condition, [Item::CONDITION_MINOR_DAMAGE, Item::CONDITION_MAJOR_DAMAGE], true)) {
            if ($requestedStatus === Item::STATUS_AVAILABLE) {
                throw ValidationException::withMessages([
                    'operational_status' => 'Barang dengan kondisi Rusak Ringan atau Rusak Berat tidak boleh berstatus Tersedia.',
                ]);
            }
        }

        return $requestedStatus;
    }
}
