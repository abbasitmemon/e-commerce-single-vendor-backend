<?php

namespace App\Http\Resources;

use App\Http\Resources\Cart\CartDiscountResource;
use App\Http\Resources\Cart\CartItemResource;
use App\Http\Resources\Discount\DiscountResource;
use App\Models\DeliveryCharge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $tax = 5;
        $deliveryCharge = $this->getDeliveryCharge($this->price_after_discount);
        return [
            'id' => $this->id,
            'quantity' => $this->cartItems->count(),
            'price' => number_format($this->total_price, 2),
            'discount_percentage' => number_format($this->total_discounted_percentage, 2),
            'discounted_amount' => number_format($this->total_discounted_amount, 2),
            'price_after_discount' => number_format($this->price_after_discount + $deliveryCharge + $tax, 2),
            'delivery_charge' => number_format($deliveryCharge, 2),
            'tax_amount' => $tax,
            'cart_items' => CartItemResource::collection($this->cartItems),
            'cart_discounts' => DiscountResource::collection($this->cartDiscounts),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }

    /**
     * Get the delivery charge based on the price after discount.
     *
     * @param float $priceAfterDiscount
     * @return float
     */
    private function getDeliveryCharge(float $priceAfterDiscount): float
    {
        // dd($priceAfterDiscount);
        // Query delivery charges table to get the charge
        // You can apply your own logic for fetching the correct charge.
        $deliveryCharge = DeliveryCharge::where(function ($query) use ($priceAfterDiscount) {
            // Example condition: If the price after discount is greater than the minimum order amount, apply charge
            $query->where('minimum_order_amount', '<=', $priceAfterDiscount);
        })
            ->where('status', 'active')  // Ensure active status
            ->first();

        return $deliveryCharge ? $deliveryCharge->charges : 0.00;  // Return the charge, or 0 if no charge applies
    }
}
