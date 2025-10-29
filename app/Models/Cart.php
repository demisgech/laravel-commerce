<?php

namespace App\Models;

use App\Exceptions\ItemNotFoundException;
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

    public function addItem(string $cartId, int $productId, int $quantity): CartItem
    {
        $cartItem = $this->getItems($productId);
        if (!is_null($cartItem)) {
            $cartItem->quantity += $quantity;
        } else {
            $cartItem = new CartItem();
            $cartItem->product_id = $productId;
            $cartItem->cart_id = $cartId;
            $cartItem->quantity = $quantity;
        }
        return $cartItem;
    }

    public function updateItem(int $productId, int $quantity): CartItem
    {
        $cartItem = $this->getItems($productId);
        if (is_null($cartItem)) {
            throw new ItemNotFoundException("Item not found");
        }
        $cartItem->quantity = $quantity;
        return $cartItem;
    }

    public function removeItem(int $productId): void
    {
        $cartItem = $this->getItems($productId);
        if (is_null($cartItem)) {
            throw new ItemNotFoundException("Item not found");
        }

        $cartItem->delete();
    }

    public function getItems(int $productId)
    {
        return $this->items->where('product_id', $productId)->first();
    }

}
