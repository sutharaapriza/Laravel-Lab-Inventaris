<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'building', 'room', 'description', 'is_active'])]
class Location extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'current_location_id');
    }

    public function outgoingMutations(): HasMany
    {
        return $this->hasMany(ItemMutation::class, 'from_location_id');
    }

    public function incomingMutations(): HasMany
    {
        return $this->hasMany(ItemMutation::class, 'to_location_id');
    }
}
