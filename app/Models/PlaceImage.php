<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlaceImage extends Model
{
    protected $fillable = [
        'place_id', 'image'
    ];
    public function getImageAttribute($image)
    {
        return url('storage/places/' . $image);
    }
}
