<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Discount extends Model
{
    use HasFactory;
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';

    protected $dates = ['start_date', 'end_date'];

    public static function generateUniqueCode()
    {
        do {
            $code = Str::random(8); // Generate a random string of length 8
        } while (self::where('code', $code)->exists());
        return $code;
    }

    // Define a method to check if the discount is applicable

}
