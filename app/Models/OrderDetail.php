<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;
    protected $fillable = [
        'price',
        'quantity',
        'product_id',
        'order_id',
    ];
    protected $with = ['product'];

    public function getTotalPriceAttribute()
    {
        return $this->quantity * $this->price;
    }

    public function store()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
