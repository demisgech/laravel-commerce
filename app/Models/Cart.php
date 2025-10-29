<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory, HasUuids;

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getCartTotalPrice(): float
    {
        return $this->items->reduce(function ($carry, $cartItem) {
            return $carry + $cartItem->getTotalPrice();
        }, 0);
    }

}
