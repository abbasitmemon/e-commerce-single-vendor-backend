<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\DefaultResource;
use App\Http\Resources\Discount\DiscountResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderWithOwnRatingResource extends JsonResource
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
            'total_price' => $this->total_price,
            'total_quantity' => $this->total_quantity,
            'discount_percentage' => $this->total_discounted_percentage,
            'discounted_amount' => number_format($this->total_discounted_amount, 2),
            'price_after_discount' => number_format($this->price_after_discount, 2),
            'delivery_charges' => number_format($this->delivery_charges, 2),
            'sales_tax' => number_format($this->sales_tax, 2),
            'status' => $this->status,
            'address' => $this->address,
            'cancellation_reason' => $this->rejection_reason,
            'details' => OrderDetailWithOwnReviewResource::collection($this->details),
            'discounts' => DiscountResource::collection($this->discounts),
            'tracking_details' => new DefaultResource($this->tracking),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
