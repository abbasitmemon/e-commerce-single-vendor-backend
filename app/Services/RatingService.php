<?php

namespace App\Services;

use App\Models\Image;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Rating;
use App\Models\Category;
use App\Models\User;
use App\Services\Common\BaseService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Mockery\Exception;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class JsonResponseService
 * @package App\Services
 */
class RatingService extends BaseService
{
    public function userRatings()
    {
        $ratings = Rating::where('user_id', auth()->user()->id)
            ->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $ratings;
    }

    public function yetToReview()
    {
        $orderIds = Order::where('user_id', auth()->user()->id)->pluck('id')->toArray();
        $productIds = OrderDetail::whereIn('order_id', $orderIds)->pluck('product_id')->toArray();
        $ratingProductIds = Rating::where('user_id', auth()->user()->id)->whereIn('product_id', $productIds)->pluck('product_id')->toArray();
        $productsToReview = array_diff($productIds, $ratingProductIds);
        $products = Product::whereIn('id', $productsToReview)->orderBy('id', 'desc')
            ->paginate($this->pagination);
        return $products;
    }


    public function checkIfRatingIsAlreadyAvailable($product_id)
    {
        $rating = Rating::where('product_id', $product_id)->where('user_id', auth()->user()->id)->first();
        return $rating;
    }

    public function deleteRatingImage($image)
    {
        return deleteImage($image);
    }

    public function store($request)
    {
        $rating = new Rating();
        $rating->rating = $request->rating;
        $rating->review = $request->review;
        $rating->product_id = $request->product_id;
        $rating->user_id = auth()->user()->id;
        $rating->save();
        if ($request->hasFile('images')) {
            storeArrayOfImage($request, "images", Rating::IMAGES_DIRECTORY, $rating);
        }
        return $rating;
    }

    public function update($request, $rating)
    {
        DB::beginTransaction();
        $rating->rating = $request->rating;
        $rating->review = $request->review;
        $rating->save();
        if ($request->hasFile('images')) {
            storeArrayOfImage($request, "images", Rating::IMAGES_DIRECTORY, $rating);
        }
        if (
            $request->has('ids_to_be_deleted') &&
            !empty($request->ids_to_be_deleted) &&
            !in_array(null, $request->ids_to_be_deleted, true)
        ) {
            foreach ($request->ids_to_be_deleted as $key => $value) {
                $image = Image::find($value);
                deleteImage($image);
            }
        }
        DB::commit();
        return $rating;
    }
}
