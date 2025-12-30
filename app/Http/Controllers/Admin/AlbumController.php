<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Albums;
use App\Models\Artist;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Albums::with('artist')->latest()->paginate(10);
        return view('admin.albums.index', compact('albums'));
    }

    public function create()
    {
        $artists = Artist::all();
        return view('admin.albums.create', compact('artists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'artist_name' => 'required|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $artist = Artist::firstOrCreate(['name' => $request->artist_name]);

        $data = [
            'name' => $request->name,
            'artist_id' => $artist->id,
            'year' => $request->year,
        ];

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/albums'), $filename);
            $data['cover'] = $filename;
        }

        Albums::create($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album created successfully!');
    }

    public function edit(Albums $album)
    {
        $artists = Artist::all();
        return view('admin.albums.edit', compact('album', 'artists'));
    }

    public function update(Request $request, Albums $album)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'artist_name' => 'required|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $artist = Artist::firstOrCreate(['name' => $request->artist_name]);

        $data = [
            'name' => $request->name,
            'artist_id' => $artist->id,
            'year' => $request->year,
        ];

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/albums'), $filename);
            $data['cover'] = $filename;
        }

        $album->update($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album updated successfully!');
    }

    public function destroy(Albums $album)
    {
        $album->delete();
        return back()->with('success', 'Album deleted successfully!');
    }
}
