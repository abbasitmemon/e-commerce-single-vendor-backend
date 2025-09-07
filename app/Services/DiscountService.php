<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartDiscount;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Discount;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class DiscountService extends BaseService
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->user()->id)->with('cartItems')->orderBy('id', 'desc')->first();
        return $cart;
    }

    public function applyDiscount($discount_id, $cart_id)
    {
        $cartDiscount = new CartDiscount();
        $cartDiscount->cart_id = $cart_id;
        $cartDiscount->discount_id = $discount_id;
        $cartDiscount->save();
        return $cartDiscount;
    }

    public function checkDiscountApplied($cart_id, $discount_id)
    {
        return CartDiscount::where('cart_id', $cart_id)->where('discount_id', $discount_id)->first();
    }

    public function discountByCode($code)
    {
        return Discount::where('code', $code)->first();
    }

    public function removeDiscountById($discount_id, $cart_id)
    {
        return CartDiscount::where('discount_id', $discount_id)->where('cart_id', $cart_id)->delete();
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

    public function cartItem($id)
    {
        return CartItem::where('id', $id)->first();
    }

    public function deleteCartItem($cartItem)
    {
        return $cartItem->delete();

    }

    public function store($product, $cart_id)
    {
        $cartItem = new CartItem();
        $cartItem->quantity = 1;
        $cartItem->price = $product->amount;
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



    public function discountIndex()
    {
        $discounts = Discount::when(request()->filled('status'), function ($q) {
            $q->where(function ($q) {
                $q->where('status', 'like', '%' . request("status") . '%');
            });
        })
            ->when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('name', 'like', '%' . request("search") . '%');
                });
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $discounts;
    }

    public function discountsForUser()
    {
        $discounts = Discount::when(request()->filled('status'), function ($q) {
            $q->where(function ($q) {
                $q->where('status', 'like', '%' . request("status") . '%');
            });
        })
            ->when(request()->filled('search'), function ($q) {
                $q->where(function ($q) {
                    $q->where('name', 'like', '%' . request("search") . '%');
                });
            })
            ->when(request()->filled('from'), function ($q) {
                $q->whereDate('created_at', '>=', request('from'))->whereDate('created_at', '<=', request('to'));
            })
            // Add condition to filter only active discounts that have not expired
            ->where('status', 'active') // Only active discounts
            ->whereDate('end_date', '>=', now()) // Discount not expired
            ->whereDate('start_date', '<=', now()) // Discount has started
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $discounts;
    }

    public function storeDiscount($request)
    {
        $discount = new Discount();
        $discount->name = $request->name;
        $discount->percentage = $request->percentage;
        $discount->code = Discount::generateUniqueCode();
        $discount->minimum_order_amount = $request->minimum_order_amount;
        $discount->start_date = $request->start_date;
        $discount->end_date = $request->end_date;
        $discount->status = $request->status;
        $discount->save();
        return $discount;
    }

    public function updateDiscount($request, $discount)
    {
        $discount->name = $request->name;
        $discount->percentage = $request->percentage;
        // $discount->code = $request->code;
        $discount->minimum_order_amount = $request->minimum_order_amount;
        $discount->start_date = $request->start_date;
        $discount->end_date = $request->end_date;
        $discount->status = $request->status;
        $discount->save();
        return $discount;
    }

    public function discountStatus($id)
    {
        $discount = Discount::find($id);
        $discount->status = ($discount->status == 'active') ? 'inactive' : 'active';
        $discount->save();
        return $discount;
    }
}
