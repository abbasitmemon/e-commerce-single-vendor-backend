<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartDiscount extends Model
{
    use HasFactory;
    protected $appends = ['price']; // Append the total_price attribute

    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->price;
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }

}
