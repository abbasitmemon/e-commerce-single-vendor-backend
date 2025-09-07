<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use HasFactory;


    protected $fillable = ['path'];
    protected $appends = ['imageUrl'];

    public function imageable()
    {
        return $this->morphTo();
    }

    public function getImageUrlAttribute($value)
    {
        return $this->path ? asset("storage/{$this->path}") : null;
    }
}
