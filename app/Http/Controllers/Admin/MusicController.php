<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Music;
use App\Models\Artist;
use App\Models\Language;
use App\Models\Genre;
use App\Models\Albums;
use App\Models\Category;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    public function index()
    {
        $music = Music::with(['artist', 'language', 'category'])->latest()->paginate(10);
        return view('admin.music.index', compact('music'));
    }

    public function create(Request $request)
    {
        $artists = Artist::all();
        $languages = Language::all();
        $genres = Genre::all();
        $albums = Albums::all();
        $categories = Category::all();
        return view('admin.music.create', compact('artists', 'languages', 'genres', 'albums', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist_name' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'embed_code' => 'required|string',
            'year' => 'required|integer',
            'language_name' => 'required|string|max:255',
            'genre_name' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'album_id' => 'nullable|exists:albums,id',
        ]);

        $artist = Artist::firstOrCreate(['name' => $request->artist_name]);
        $language = Language::firstOrCreate(['name' => $request->language_name]);
        $genre = $request->genre_name ? Genre::firstOrCreate(['name' => $request->genre_name]) : null;

        $data = [
            'title' => $request->title,
            'artist_id' => $artist->id,
            'language_id' => $language->id,
            'genre_id' => $genre ? $genre->id : null,
            'category_id' => $request->category_id,
            'album_id' => $request->album_id,
            'embed_code' => $request->embed_code,
            'year' => $request->year,
            'is_trending' => $request->has('is_trending'),
            'is_latest' => $request->has('is_latest'),
        ];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/music'), $filename);
            $data['thumbnail'] = $filename;
        }

        Music::create($data);

        return redirect()->route('admin.music.index')->with('success', 'Music added successfully!');
    }

    public function edit($id)
    {
        $music = Music::findOrFail($id);
        $artists = Artist::all();
        $languages = Language::all();
        $genres = Genre::all();
        $albums = Albums::all();
        $categories = Category::all();
        return view('admin.music.edit', compact('music', 'artists', 'languages', 'genres', 'albums', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $music = Music::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'artist_name' => 'required|string|max:255',
            'embed_code' => 'required|string',
            'year' => 'required|integer',
            'language_name' => 'required|string|max:255',
            'genre_name' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'album_id' => 'nullable|exists:albums,id',
        ]);

        $artist = Artist::firstOrCreate(['name' => $request->artist_name]);
        $language = Language::firstOrCreate(['name' => $request->language_name]);
        $genre = $request->genre_name ? Genre::firstOrCreate(['name' => $request->genre_name]) : null;

        $data = [
            'title' => $request->title,
            'artist_id' => $artist->id,
            'language_id' => $language->id,
            'genre_id' => $genre ? $genre->id : null,
            'category_id' => $request->category_id,
            'album_id' => $request->album_id,
            'embed_code' => $request->embed_code,
            'year' => $request->year,
            'is_trending' => $request->has('is_trending'),
            'is_latest' => $request->has('is_latest'),
        ];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/music'), $filename);
            $data['thumbnail'] = $filename;
        }

        $music->update($data);

        return redirect()->route('admin.music.index')->with('success', 'Music updated successfully!');
    }

    public function destroy($id)
    {
        $music = Music::findOrFail($id);
        $music->delete();
        return back()->with('success', 'Music deleted successfully!');
    }
}
