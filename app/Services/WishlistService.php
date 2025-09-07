<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Category;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class WishlistService extends BaseService
{
    public function index()
    {
        $query = Wishlist::where('user_id', auth()->user()->id)
            ->leftJoin('products', 'wishlists.product_id', '=', 'products.id') // Join the products table
            ->whereHas('product', function ($q) {
                $q->when(request()->filled('search'), function ($q) {
                    $search = request('search');
                    $q->where('title', 'like', '%' . $search . '%');
                });
            })
            ->when(request()->filled('sort_by'), function ($q) {
                $sortBy = request('sort_by'); // Sorting field received from request
    
                switch ($sortBy) {
                    case 'title':
                        $q->orderBy('products.title', 'asc');
                        break;
                    case 'price':
                        $q->orderByRaw('products.amount - products.discounted_amount desc');
                        break;
                    case 'discounted_amount':
                        $q->orderBy('products.discounted_amount', 'desc');
                        break;
                    default:
                        $q->orderByDesc('wishlists.id'); // Default sorting by wishlist ID
                }
            })
            ->select('wishlists.*', 'products.*') // Select necessary fields
            ->orderByDesc('wishlists.id');
        $wishlist = $query->paginate($this->pagination);
        return $wishlist;
    }

    public function show($id)
    {
        $user = User::where('id', $id)->first();
        return $user;
    }

    public function update($request, $cart)
    {
        $cart->quantity = $request->quantity;
        $cart->save();
        return $cart;
    }

    public function checkCartItem($product_id)
    {
        return Wishlist::where('user_id', auth()->user()->id)->where('product_id', $product_id)->first();
    }

    public function delete($id)
    {

        return Wishlist::where('user_id', auth()->user()->id)->where('product_id', $id)->delete();

    }

    public function store($product_id)
    {
        $wishlist = new Wishlist();
        $wishlist->user_id = auth()->user()->id;
        $wishlist->product_id = $product_id;
        $wishlist->save();
        return $wishlist;
    }


    public function accountStatus($userId)
    {
        $user = User::find($userId);
        $user->status = ($user->status == 1) ? 0 : 1;
        $user->save();
        return $user;
    }
}
