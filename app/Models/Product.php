<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['image'];
    public const IMAGES_DIRECTORY = 'images/product';
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';
    protected $with = ['category', 'sub_category', 'ratings'];

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
    public function getImageAttribute($value)
    {
        return $value ? asset("images/product/{$value}") : null;
    }

    /**
     * Get the user that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function sub_category(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }
    /**
     * Check if the product is on the user's wishlist
     *
     * @param int $userId
     * @return bool
     */
    public function isOnWishlist(): bool
    {
        $userId = request()->get('user_id', auth()->user()->id ?? null);
        // Check if the product exists in the wishlist for the given user_id
        return Wishlist::where('user_id', $userId)
            ->where('product_id', $this->id)
            ->exists();
    }

    public function isOnRating(): bool
    {
        return Rating::where('user_id', auth()->user()->id ?? "")
            ->where('product_id', $this->id)
            ->exists();
    }

    /**
     * Get the user that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    /**
     * Get the user that owns the Product
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function getOwnRatingAttribute()
    {
        return $this->ratings()
            ->where('user_id', auth()->id())
            ->first();
    }

}
