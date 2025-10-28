<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = ['movie_id','rating','content'];

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }
}
