<?php

namespace App\Http\Resources\PaymentLog;

use App\Http\Resources\Admin\UserListingResource;
use App\Http\Resources\Order\OrderDetailResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentLogResource extends JsonResource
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
            'stripe_checkout_id' => $this->stripe_checkout_id,
            'currency' => $this->currency,
            'amount' => $this->amount,
            'user' => new UserListingResource($this->user),
            // 'order' => new OrderDetailResource($this->paymentable_id),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
