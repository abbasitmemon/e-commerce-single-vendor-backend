<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductWithRatingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $totalReviews = $this->ratings->count();

        // Recommended reviews (ratings of 4 or 5 stars)
        $recommendedReviews = $this->ratings->whereIn('rating', [4, 5])->count();

        // Calculate the percentage of recommended reviews
        // If no reviews, the percentage is 0
        $percentRecommended = $totalReviews > 0 ? round(($recommendedReviews / $totalReviews) * 100, 2) : 0;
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
            // 'image' => $this->image,
            'images' => ImageResource::collection($this->images),
            'sub_category' => new SubCategoryResource($this->sub_category),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'ratings' => RatingResource::collection($this->ratings),
            'average_rating' => round($this->ratings->avg('rating'), 1),
            'rating_1' => $this->ratings->where('rating', 1)->count(),
            'rating_2' => $this->ratings->where('rating', 2)->count(),
            'rating_3' => $this->ratings->where('rating', 3)->count(),
            'rating_4' => $this->ratings->where('rating', 4)->count(),
            'rating_5' => $this->ratings->where('rating', 5)->count(),
            // Add total number of reviews
            'total_reviews' => $totalReviews,
            // Add percent recommended
            'percent_recommended' => $percentRecommended,
        ];
    }
}
