<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'amount' => $this->amount,
            'discounted_amount' => $this->discounted_amount,
            'price' => $this->amount - $this->discounted_amount,
            'quantity' => $this->quantity,
            'description' => $this->description,
            'sku' => $this->sku,
            'status' => $this->status,
            'is_on_wishlist' => $this->isOnWishlist(),
            'is_reviewed' => $this->isOnRating(),
            'image' => $this->image,
            'images' => ImageResource::collection($this->images),
            'sub_category' => new SubCategoryResource($this->sub_category),
            'ratings' => RatingResource::collection($this->ratings),
            'average_rating' => round($this->ratings->avg('rating'), 1),
            'rating_1' => $this->ratings->where('rating', 1)->count(),
            'rating_2' => $this->ratings->where('rating', 2)->count(),
            'rating_3' => $this->ratings->where('rating', 3)->count(),
            'rating_4' => $this->ratings->where('rating', 4)->count(),
            'rating_5' => $this->ratings->where('rating', 5)->count(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
