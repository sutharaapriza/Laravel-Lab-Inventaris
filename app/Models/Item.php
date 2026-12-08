<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'item_code',
    'name',
    'category_id',
    'current_location_id',
    'brand',
    'model',
    'serial_number',
    'acquisition_date',
    'acquisition_source',
    'acquisition_cost',
    'condition',
    'operational_status',
    'image_path',
    'description',
    'notes',
    'created_by',
    'updated_by',
])]
class Item extends Model
{
    use HasFactory;

    public const CONDITION_GOOD = 'good';

    public const CONDITION_MINOR_DAMAGE = 'minor_damage';

    public const CONDITION_MAJOR_DAMAGE = 'major_damage';

    public const STATUS_AVAILABLE = 'available';

    public const STATUS_MAINTENANCE = 'maintenance';

    public const STATUS_LOST = 'lost';

    public const STATUS_DISPOSED = 'disposed';

    protected function casts(): array
    {
        return [
            'acquisition_date' => 'date',
            'acquisition_cost' => 'decimal:2',
        ];
    }

    public static function conditionOptions(): array
    {
        return [
            self::CONDITION_GOOD => 'Baik',
            self::CONDITION_MINOR_DAMAGE => 'Rusak Ringan',
            self::CONDITION_MAJOR_DAMAGE => 'Rusak Berat',
        ];
    }

    public static function operationalStatusOptions(): array
    {
        return [
            self::STATUS_AVAILABLE => 'Tersedia',
            self::STATUS_MAINTENANCE => 'Dalam Perbaikan',
            self::STATUS_LOST => 'Hilang',
            self::STATUS_DISPOSED => 'Dihapuskan',
        ];
    }

    public function conditionLabel(): string
    {
        return self::conditionOptions()[$this->condition] ?? (string) $this->condition;
    }

    public function operationalStatusLabel(): string
    {
        return self::operationalStatusOptions()[$this->operational_status] ?? (string) $this->operational_status;
    }

    public function isCurrentlyBorrowed(): bool
    {
        if ($this->relationLoaded('activeLoanItem')) {
            return $this->activeLoanItem !== null;
        }

        return $this->activeLoanItem()->exists();
    }

    public function isBorrowable(): bool
    {
        return $this->operational_status === self::STATUS_AVAILABLE
            && $this->condition === self::CONDITION_GOOD
            && ! $this->isCurrentlyBorrowed();
    }

    public function scopeBorrowable(Builder $query): Builder
    {
        return $query
            ->where('operational_status', self::STATUS_AVAILABLE)
            ->where('condition', self::CONDITION_GOOD)
            ->whereDoesntHave('loanItems', fn (Builder $q) => $q->whereNull('returned_at'));
    }

    public function effectiveStatusLabel(): string
    {
        if ($this->isCurrentlyBorrowed()) {
            return 'Dipinjam';
        }

        return $this->operationalStatusLabel();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function currentLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'current_location_id');
    }

    public function mutations(): HasMany
    {
        return $this->hasMany(ItemMutation::class);
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }

    public function activeLoanItem(): HasOne
    {
        return $this->hasOne(LoanItem::class)->whereNull('returned_at');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
