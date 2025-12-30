<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Music;

class MusicController extends Controller
{
    public function index(Request $request)
    {
        $query = Music::query();

        // Search by Name, Artist Name, or Language Name
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'like', '%' . $search . '%')
                ->orWhereHas('artist', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                })
                ->orWhereHas('language', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });
        }

     
        if ($request->has('language_id') && $request->language_id != '') {
            $query->where('language_id', $request->language_id);
        }

        if ($request->has('year') && $request->year != '') {
            $query->where('year', $request->year);
        }

     
        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id); 
        }

        $music = $query->with(['artist', 'language'])->latest()->paginate(12);
        $languages = \App\Models\Language::all();
        $categories = \App\Models\Category::all();

        return view('user.music.index', compact('music', 'languages', 'categories'));
    }

    public function show($id)
    {
   
        $song = Music::with(['artist', 'language', 'genre', 'album', 'reviews.user'])->findOrFail($id);


        $relatedSongs = Music::where('genre_id', $song->genre_id)
            ->where('id', '!=', $song->id)
            ->take(5)
            ->get();

        return view('user.play', compact('song', 'relatedSongs'));
    }
}
