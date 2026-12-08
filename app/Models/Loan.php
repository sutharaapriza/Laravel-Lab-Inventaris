<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'loan_code',
    'borrower_name',
    'borrower_type',
    'borrower_identifier',
    'borrower_phone',
    'borrower_unit',
    'loan_date',
    'due_date',
    'notes',
    'created_by',
])]
class Loan extends Model
{
    use HasFactory;

    public const BORROWER_STUDENT = 'student';

    public const BORROWER_LECTURER = 'lecturer';

    public const BORROWER_STAFF = 'staff';

    public const BORROWER_OTHER = 'other';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_PARTIAL = 'partial_return';

    public const STATUS_OVERDUE = 'overdue';

    public const STATUS_COMPLETED = 'completed';

    protected function casts(): array
    {
        return [
            'loan_date' => 'date',
            'due_date' => 'date',
        ];
    }

    public static function borrowerTypeOptions(): array
    {
        return [
            self::BORROWER_STUDENT => 'Mahasiswa',
            self::BORROWER_LECTURER => 'Dosen',
            self::BORROWER_STAFF => 'Tenaga Kependidikan',
            self::BORROWER_OTHER => 'Lainnya',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_ACTIVE => 'Aktif',
            self::STATUS_PARTIAL => 'Pengembalian Sebagian',
            self::STATUS_OVERDUE => 'Terlambat',
            self::STATUS_COMPLETED => 'Selesai',
        ];
    }

    public function borrowerTypeLabel(): string
    {
        return self::borrowerTypeOptions()[$this->borrower_type] ?? (string) $this->borrower_type;
    }

    public function computedStatus(): string
    {
        $items = $this->relationLoaded('loanItems')
            ? $this->loanItems
            : $this->loanItems()->get();

        $totalCount = $items->count();
        $unreturnedCount = $items->whereNull('returned_at')->count();

        if ($totalCount > 0 && $unreturnedCount === 0) {
            return self::STATUS_COMPLETED;
        }

        if ($this->due_date && $this->due_date->lt(now()->startOfDay()) && $unreturnedCount > 0) {
            return self::STATUS_OVERDUE;
        }

        if ($unreturnedCount > 0 && $unreturnedCount < $totalCount) {
            return self::STATUS_PARTIAL;
        }

        return self::STATUS_ACTIVE;
    }

    public function statusLabel(): string
    {
        return self::statusOptions()[$this->computedStatus()] ?? 'Aktif';
    }

    public function isOverdue(): bool
    {
        return $this->computedStatus() === self::STATUS_OVERDUE;
    }

    public function scopeWithUnreturnedItems(Builder $query): Builder
    {
        return $query->whereHas('loanItems', fn (Builder $q) => $q->whereNull('returned_at'));
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query
            ->whereDate('due_date', '<', now()->toDateString())
            ->withUnreturnedItems();
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
