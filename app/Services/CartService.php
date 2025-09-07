<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class CartService extends BaseService
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->user()->id)->with('cartItems')->orderBy('id', 'desc')->first();
        return $cart;
    }

    public function show($id)
    {
        $user = User::where('id', $id)->first();
        return $user;
    }

    public function update($request, $cart_id)
    {
        $cartItem = CartItem::where('cart_id', $cart_id)->where('product_id', $request->product_id)->first();
        $cartItem->quantity = $request->quantity;
        $cartItem->save();
        return $cartItem;
    }

    public function checkCart()
    {
        return Cart::where('user_id', auth()->user()->id)->first();
    }

    public function getCartByUserId($user_id)
    {
        return Cart::where('user_id', $user_id)->with('cartItems')->first();
    }

    public function createCart()
    {
        $cart = new Cart();
        $cart->user_id = auth()->user()->id;
        $cart->save();
        return $cart;
    }

    public function checkCartItem($cart_id, $product_id)
    {
        return CartItem::where('cart_id', $cart_id)->where('product_id', $product_id)->first();
    }

    public function updateCartItemQuentity($id)
    {
        $cartItem = CartItem::where('id', $id)->first();
        $cartItem->quantity = $cartItem->quantity + 1;
        $cartItem->save();
        return $cartItem;
    }

    public function cartItem($id)
    {
        return CartItem::where('id', $id)->first();
    }

    public function deleteCartItem($cartItem)
    {
        return $cartItem->delete();

    }
    public function deleteCart($cart)
    {
        return $cart->delete();

    }
    public function deleteCartByUserId($user_id)
    {
        $cart = $this->getCartByUserId($user_id);
        return $this->deleteCart($cart);


    }



    public function store($product, $cart_id)
    {
        $cartItem = new CartItem();
        $cartItem->quantity = 1;
        $cartItem->price = $product->amount - $product->discounted_amount;
        $cartItem->cart_id = $cart_id;
        $cartItem->product_id = $product->id;
        $cartItem->save();
        return $cartItem;
    }


    public function accountStatus($userId)
    {
        $user = User::find($userId);
        $user->status = ($user->status == 1) ? 0 : 1;
        $user->save();
        return $user;
    }
}
