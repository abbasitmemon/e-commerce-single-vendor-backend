<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = ["name", "status"];
    protected $table = 'categories';
    public const IMAGES_DIRECTORY = 'images/category';
    public function image()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function subCategories()
    {
        return $this->hasMany(SubCategory::class);
    }


    public function products()
    {
        return $this->hasMany(Product::class);
    }

}
