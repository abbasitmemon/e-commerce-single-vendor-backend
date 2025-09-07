<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderAddress extends Model
{
    use HasFactory;
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'country',
        'state',
        'zip_code',
        'type',
        'order_id',
    ];
    public const CONTACT_INFORMATION = 'contact';
    public const SHIPPING_ADDRESS = 'shipping';
    public const BILLING_ADDRESS = 'billing';
}
