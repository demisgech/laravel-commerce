<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartAddItemRequest;
use App\Http\Requests\CartUpdateItemRequest;
use App\Http\Resources\CartItemResource;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{

//    Carts
    public function getAllCarts()
    {
        return response()->json(CartResource::collection(Cart::all()));
    }

    public function getCartById(string $id)
    {
        $cart = Cart::find($id);
        if (is_null($cart)) {
            return response()->json(['error' => 'Cart not found'], 404);
        }
        return response()->json(new CartResource($cart));
    }

    public function createCart()
    {
        $cart = new Cart();
        $cart->save();
        return response()->json(new CartResource($cart), 201);
    }

    public function deleteCart(string $id)
    {
        $cart = Cart::find($id);
        if (is_null($cart)) {
            return response()->json(['error' => 'Cart not found'], 404);
        }
        $cart->delete();
        return response()->noContent();
    }

//    CartItems

    public function getCartItems(string $id)
    {
        $cart = Cart::find($id);
        if (is_null($cart)) {
            return response()->json(['error' => 'Cart not found'], 404);
        }
        return response()->json(CartItemResource::collection($cart->items));
    }

    public function addItemToCart(string $cartId, CartAddItemRequest $request)
    {
        $validatedData = $request->validated();
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            return response()->json(['error' => 'Cart not found'], 404);
        }
        $product = Product::find($validatedData['productId']);
        if (is_null($product)) {
            return response()->json(['error' => 'Bad Request'], 400);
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
        return response()->json(new CartItemResource($cartItem));
    }

    public function updateCartItem(string $cartId, int $productId, CartUpdateItemRequest $request)
    {
        $validatedData = $request->validated();
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            return response()->json(['error' => 'Cart not found'], 404);
        }
        $product = Product::find($productId);
        if (is_null($product)) {
            return response()->json(['error' => 'Bad Request'], 400);
        }
        $cartItem = $cart->items->where('product_id', $product->id)->first();
        if (is_null($cartItem)) {
            return response()->json(['error' => 'Item not found'], 404);
        }
        $cartItem->quantity = $validatedData['quantity'];
        $cartItem->save();
        return response()->json(new CartItemResource($cartItem));
    }

    public function deleteCartItem(string $cartId, int $productId)
    {
        $cart = Cart::find($cartId);
        if (is_null($cart)) {
            return response()->json(['error' => 'Cart not found'], 404);
        }
        $cartItem = $cart->items->where('product_id', $productId)->first();
        if (is_null($cartItem)) {
            return response()->json(['error' => 'Item not found'], 404);
        }

        $cartItem->delete();
        return response()->noContent();
    }

}
