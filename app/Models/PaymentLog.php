<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    use HasFactory;

    protected $with = ['user'];

    public function order()
    {
        return $this->morphMany(Order::class, 'paymentable');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
