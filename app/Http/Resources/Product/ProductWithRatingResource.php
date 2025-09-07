<?php

namespace App\Http\Resources\Product;

use App\Http\Resources\ImageResource;
use App\Http\Resources\RatingResource;
use App\Http\Resources\SubCategoryResource;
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
        return [
            'id' => $this->id,
            'title' => $this->title,
            'amount' => $this->amount,
            'discounted_amount' => $this->discounted_amount,
            'quantity' => $this->quantity,
            'description' => $this->description,
            'sku' => $this->sku,
            'status' => $this->status,
            'image' => $this->image,
            'images' => ImageResource::collection($this->images),
            'sub_category' => new SubCategoryResource($this->sub_category),
            'ratings' => RatingResource::collection($this->ratings),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
