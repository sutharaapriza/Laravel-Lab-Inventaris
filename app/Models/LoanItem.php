<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'loan_id',
    'item_id',
    'returned_at',
    'return_condition',
    'return_notes',
    'returned_by',
])]
class LoanItem extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'returned_at' => 'datetime',
        ];
    }

    public function isReturned(): bool
    {
        return $this->returned_at !== null;
    }

    public function returnConditionLabel(): ?string
    {
        if (! $this->return_condition) {
            return null;
        }

        return Item::conditionOptions()[$this->return_condition] ?? (string) $this->return_condition;
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function returnedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }
}
