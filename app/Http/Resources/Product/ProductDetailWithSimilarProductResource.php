<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ProductWithRatingResource as ProductWithRatingResourceWithDetails;

class ProductDetailWithSimilarProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'product' => new ProductWithRatingResourceWithDetails($this->product),
            'similar_products' => ProductResource::collection($this->similar_products),
        ];
    }
}
