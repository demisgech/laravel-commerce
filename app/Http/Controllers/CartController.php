<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartAddItemRequest;
use App\Http\Requests\CartUpdateItemRequest;
use App\Services\CartService;

class CartController extends Controller
{

    public function __construct(private readonly CartService $cartService)
    {

    }

//    Carts
    public function getAllCarts()
    {
        $carts = $this->cartService->getAllCarts();
        return response()->json($carts);
    }

    public function getCartById(string $cartId)
    {
        $cartResource = $this->cartService->getCarById($cartId);
        return response()->json($cartResource);
    }

    public function createCart()
    {
        $cartResource = $this->cartService->createCart();
        return response()->json($cartResource, 201);
    }

    public function deleteCart(string $cartId)
    {
        $this->cartService->deleteCart($cartId);
        return response()->noContent();
    }

//    CartItems

    public function getCartItems(string $cartId)
    {
        $cartItemResource = $this->cartService->getCartItems($cartId);
        return response()->json($cartItemResource);
    }

    public function addItemToCart(string $cartId, CartAddItemRequest $request)
    {
        $cartItemResource = $this->cartService->addItemToCart($cartId, $request);
        return response()->json($cartItemResource, 201);
    }

    public function updateCartItem(string $cartId, int $productId, CartUpdateItemRequest $request)
    {
        $cartItemResource = $this->cartService->updateCartItem($cartId, $productId, $request);
        return response()->json($cartItemResource);
    }

    public function deleteCartItem(string $cartId, int $productId)
    {
        $this->cartService->deleteCartItem($cartId, $productId);
        return response()->noContent();
    }

}
