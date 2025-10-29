<?php

namespace App\Services;

use App\Exceptions\CartNotFoundException;
use App\Exceptions\ItemNotFoundException;
use App\Exceptions\ProductNotFoundException;
use App\Http\Requests\CartAddItemRequest;
use App\Http\Requests\CartUpdateItemRequest;
use App\Http\Resources\CartItemResource;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartService
{
    public function getAllCarts()
    {
        return CartResource::collection(Cart::all());
    }

    public function getCarById(string $cartId): CartResource
    {
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            throw new CartNotFoundException("Cart not found");
        }
        return new CartResource($cart);
    }

    public function createCart(): CartResource
    {
        $cart = new Cart();
        $cart->save();
        return new CartResource($cart);
    }

    public function deleteCart(string $cartId): void
    {
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            throw new CartNotFoundException("Cart not found");
        }
        $cart->delete();
    }

//    CartItems
    public function getCartItems(string $cartId)
    {
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            throw new CartNotFoundException("Cart not found");
        }
        return CartItemResource::collection($cart->items);
    }

    public function addItemToCart(string $cartId, CartAddItemRequest $request): CartItemResource
    {
        $validatedData = $request->validated();
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            throw new CartNotFoundException("Cart not found");
        }
        $product = Product::find($validatedData['productId']);
        if (is_null($product)) {
            throw new ProductNotFoundException("Product not found");
        }
        $cartItem = $cart->items->where('product_id', $product->id)->first();
        if (!is_null($cartItem)) {
            $cartItem->quantity += $validatedData['quantity'];
        } else {
            $cartItem = new CartItem();
            $cartItem->product_id = $product->id;
            $cartItem->cart_id = $cart->id;
            $cartItem->quantity = $validatedData['quantity'];
        }
        $cartItem->save();
        return new CartItemResource($cartItem);
    }

    public function updateCartItem(string $cartId, int $productId, CartUpdateItemRequest $request): CartItemResource
    {
        $validatedData = $request->validated();
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            throw new CartNotFoundException("Cart not found");
        }
        $product = Product::find($productId);
        if (is_null($product)) {
            throw new ProductNotFoundException("Product not found");
        }

        $cartItem = $cart->items->where('product_id', $product->id)->first();
        if (is_null($cartItem)) {
            throw new ItemNotFoundException("Item not found");
        }
        $cartItem->quantity = $validatedData['quantity'];
        $cartItem->save();
        return new CartItemResource($cartItem);
    }

    public function deleteCartItem(string $cartId, int $productId): void
    {
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            throw new CartNotFoundException("Cart not found");
        }
        $cartItem = $cart->items->where('product_id', $productId)->first();
        if (is_null($cartItem)) {
            throw new ItemNotFoundException("Item not found");
        }

        $cartItem->delete();
    }
}
