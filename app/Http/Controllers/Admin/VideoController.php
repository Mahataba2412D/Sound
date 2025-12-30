<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\Artist;
use App\Models\Language;
use App\Models\Genre;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::with(['artist', 'language'])->latest()->paginate(10);
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        $artists = Artist::all();
        $languages = Language::all();
        $genres = Genre::all();
        return view('admin.videos.create', compact('artists', 'languages', 'genres'));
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
        ]);

        $artist = Artist::firstOrCreate(['name' => $request->artist_name]);
        $language = Language::firstOrCreate(['name' => $request->language_name]);
        $genre = $request->genre_name ? Genre::firstOrCreate(['name' => $request->genre_name]) : null;

        $data = [
            'title' => $request->title,
            'artist_id' => $artist->id,
            'language_id' => $language->id,
            'genre_id' => $genre ? $genre->id : null,
            'embed_code' => $request->embed_code,
            'year' => $request->year,
        ];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/videos'), $filename);
            $data['thumbnail'] = $filename;
        }

        Video::create($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video added successfully!');
    }

    public function edit($id)
    {
        $video = Video::findOrFail($id);
        $artists = Artist::all();
        $languages = Language::all();
        $genres = Genre::all();
        return view('admin.videos.edit', compact('video', 'artists', 'languages', 'genres'));
    }

    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'artist_name' => 'required|string|max:255',
            'embed_code' => 'required|string',
            'year' => 'required|integer',
            'language_name' => 'required|string|max:255',
            'genre_name' => 'nullable|string|max:255',
        ]);

        $artist = Artist::firstOrCreate(['name' => $request->artist_name]);
        $language = Language::firstOrCreate(['name' => $request->language_name]);
        $genre = $request->genre_name ? Genre::firstOrCreate(['name' => $request->genre_name]) : null;

        $data = [
            'title' => $request->title,
            'artist_id' => $artist->id,
            'language_id' => $language->id,
            'genre_id' => $genre ? $genre->id : null,
            'embed_code' => $request->embed_code,
            'year' => $request->year,
        ];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/videos'), $filename);
            $data['thumbnail'] = $filename;
        }

        $video->update($data);

        return redirect()->route('admin.videos.index')->with('success', 'Video updated successfully!');
    }

    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        $video->delete();
        return back()->with('success', 'Video deleted successfully!');
    }
}
