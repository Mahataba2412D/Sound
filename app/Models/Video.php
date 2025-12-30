<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'artist_id',
        'genre_id',
        'language_id',
        'year',
        'thumbnail',
        'embed_code',
        'description',
        'is_trending'
    ];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }
}
