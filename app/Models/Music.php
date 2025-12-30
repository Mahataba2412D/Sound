<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Music extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'artist_id',
        'album_id',
        'category_id',
        'genre_id',
        'language_id',
        'year',
        'thumbnail',
        'embed_code',
        'description',
        'is_trending',
        'is_latest'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function album()
    {
        return $this->belongsTo(Albums::class, 'album_id'); // Assuming table is albums
    }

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
