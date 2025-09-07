<?php

namespace App\Http\Resources\Order;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $totalAmount = collect($this->details)->sum('total_price');
        return [
            'id' => $this->id,
            'total_price' => $totalAmount,
            'total_quantity' => $this->details->count(),
            'status' => $this->details[0]['status'],
            'address' => $this->address,
            'details' => OrderDetailResource::collection($this->details),
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
