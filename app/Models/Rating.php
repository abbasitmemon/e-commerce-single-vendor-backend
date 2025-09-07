<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    use HasFactory;
    protected $with = ['user'];
    public const IMAGES_DIRECTORY = 'images/rating';
    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
    public function getImageAttribute($value)
    {
        return $value ? asset("images/rating/{$value}") : null;
    }
    /**
     * Get the user that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
