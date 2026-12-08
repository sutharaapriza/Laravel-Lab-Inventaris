<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_LABORAN = 'laboran';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isLaboran(): bool
    {
        return $this->role === self::ROLE_LABORAN;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_LABORAN => 'Laboran',
            default => ucfirst((string) $this->role),
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function createdItems(): HasMany
    {
        return $this->hasMany(Item::class, 'created_by');
    }

    public function updatedItems(): HasMany
    {
        return $this->hasMany(Item::class, 'updated_by');
    }

    public function itemMutations(): HasMany
    {
        return $this->hasMany(ItemMutation::class, 'created_by');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'created_by');
    }

    public function returnedLoanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class, 'returned_by');
    }
}
