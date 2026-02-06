<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image'
    ];
    public function places()
    {
        return $this->hasMany(Place::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function images()
    {
        return $this->hasMany(PlaceImage::class);
    }
    
    public function getImageAttribute($image)
    {
        return url('storage/categories/' . $image);
    }
}
