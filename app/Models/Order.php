<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'total_price',
        'total_quantity',
        'status',
        'is_paid',
        'user_id',
    ];
    protected $with = ['address', 'details', 'tracking'];
    public const PENDING = 'pending';
    public const ACCEPTED = 'accepted';
    public const REJECTED = 'rejected';
    public const DELIVERED = 'delivered';
    public const PROCESSING = 'processing';
    public const SHIPPED = 'shipped';
    public const CANCELLED = 'cancelled';
    // public function getTotalPriceAttribute()
    // {
    //     return collect($this->details)->sum('total_price') * (($this->details ?? collect())->count());
    // }
    public function getTotalDiscountedPercentageAttribute()
    {
        return collect($this->discounts)->sum('percentage');
    }
    public function getTotalDiscountedAmountAttribute()
    {
        return $this->total_price * ($this->total_discounted_percentage / 100);
    }
    public function getPriceAfterDiscountAttribute()
    {
        return $this->total_price - $this->total_discounted_amount;
    }
    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function tracking()
    {
        return $this->hasOne(TrackingDetail::class);
    }

    public function address()
    {
        return $this->hasMany(OrderAddress::class);
    }

    // public function discounts()
    // {
    //     return $this->hasMany(OrderDiscount::class);
    // }
    public function discounts(): BelongsToMany
    {
        return $this->belongsToMany(Discount::class, 'order_discounts', 'order_id', 'discount_id');
    }

    public function plainDiscounts()
    {
        return $this->hasMany(OrderDiscount::class);
    }

}
