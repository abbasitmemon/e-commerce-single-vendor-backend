<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cart extends Model
{
    use HasFactory;

    protected $with = ['cartItems', 'cartDiscounts'];
    //   $totalPrice = collect($this->cartItems)->sum('total_price') * (($this->cartItems ?? collect())->count());
    // $totalDiscountedAmount = $totalPrice * ($totalDiscountedPercentage / 100);
    public function getTotalPriceAttribute()
    {
        // dd(collect($this->cartItems)->sum('total_price') * (($this->cartItems ?? collect())->count()));
        return collect($this->cartItems)->sum('total_price');
    }
    public function getTotalDiscountedPercentageAttribute()
    {
        return collect($this->cartDiscounts)->sum('percentage');
    }
    public function getTotalDiscountedAmountAttribute()
    {
        return $this->total_price * ($this->total_discounted_percentage / 100);
    }
    public function getPriceAfterDiscountAttribute()
    {
        return $this->total_price - $this->total_discounted_amount;
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * The roles that belong to the user.
     */
    public function cartDiscounts(): BelongsToMany
    {
        return $this->belongsToMany(Discount::class, 'cart_discounts', 'cart_id', 'discount_id');
    }


}
