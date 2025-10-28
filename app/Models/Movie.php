<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = ['title','poster_url','genre','release_year'];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // return avg rating as float (null if no reviews)
    public function averageRating(): ?float
    {
        $avg = $this->reviews()->avg('rating');
        return $avg !== null ? round($avg, 1) : null;
    }
}
