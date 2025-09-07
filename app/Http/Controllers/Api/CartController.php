<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\Cart\AddProductToCartRequest;
use App\Http\Requests\Cart\ApplyDiscountRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Http\Resources\DefaultResource;
use App\Models\Cart;
use App\Models\CartDiscount;
use App\Models\CartItem;
use App\Models\Discount;
use App\Services\CartService;
use App\Services\DiscountService;
use App\Services\ProductService;
use Carbon\Carbon;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;

class CartController extends MainApiController
{
    protected $cartService;
    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
        parent::__construct();
    }
    public function store(AddProductToCartRequest $request, ProductService $productService)
    {
        $checkCart = $this->cartService->checkCart();
        if (!$checkCart) {
            $checkCart = $this->cartService->createCart();
        }
        $product = $productService->show($request->product_id);
        $checkCartItem = $this->cartService->checkCartItem($checkCart->id, $product->id);
        if ($checkCartItem) {
            $this->cartService->updateCartItemQuentity($checkCartItem->id);
        } else {
            $this->cartService->store($product, $checkCart->id);
        }
        $cart = $this->cartService->checkCart();
        return $this->response->success(
            new CartResource($cart)
        );
    }

    public function totalCartItems()
    {
        $cart = $this->cartService->index();
        $count = 0;
        if ($cart) {
            $count = $cart->cartItems->count();
        }
        return $this->response->success(
            new DefaultResource(['count' => $count])
        );
    }

    public function show()
    {
        $cart = $this->cartService->index();
        if ($cart) {
            return $this->response->success(
                new CartResource($cart)
            );
        } else {
            return $this->response->success(
                new DefaultResource($cart)
            );
        }

    }

    public function delete($cartItemId)
    {
        $cartItem = $this->cartService->cartItem($cartItemId);
        $this->cartService->deleteCartItem($cartItem);
        return $this->response->successMessage(
            new DefaultResource(['message' => "Item Removed"])
        );
    }

    public function update(UpdateCartItemRequest $request)
    {
        $cart = $this->cartService->checkCart();
        $this->cartService->update($request, $cart->id);
        $cart = $this->cartService->checkCart();
        return $this->response->success(
            new CartResource($cart)
        );
    }
    public function removeDiscount($discount_id, DiscountService $discountService)
    {

        $cart = $this->cartService->checkCart();
        $discountService->removeDiscountById($discount_id, $cart->id);
        $cart = $this->cartService->checkCart();
        return $this->response->success(
            new CartResource($cart)
        );
    }

    public function applyDiscount(ApplyDiscountRequest $request, DiscountService $discountService)
    {
        $discountCode = $request->code;
        $cart = $this->cartService->checkCart();
        $discount = $discountService->discountByCode($request->code);
        $checkDiscountApplied = $discountService->checkDiscountApplied($cart->id, $discount->id);
        if ($checkDiscountApplied) {
            throw new AuthenticationException(
                "Discount already applied."
            );
        }
        // Check if the discount is active
        if ($discount->status !== 'active') {
            throw new AuthenticationException(
                "Discount is not active."
            );
        }
        // Check if the current date is within the discount period
        $currentDate = Carbon::now();
        if ($currentDate->lt($discount->start_date) || $currentDate->gt($discount->end_date)) {
            throw new AuthenticationException(
                "Discount is not within the valid period."
            );
        }

        // Check if the total price meets the minimum order amount requirement
        $totalPrice = collect($cart->cartItems)->sum('price') * (($cart->cartItems ?? collect())->count()); // Replace with your method to calculate total price
        if ($totalPrice < $discount->minimum_order_amount) {
            throw new AuthenticationException(
                "Total price is below the minimum order amount."
            );
        }
        $discountService->applyDiscount($discount->id, $cart->id);
        return $this->response->success(
            new CartResource($this->cartService->checkCart())
        );
    }
}
