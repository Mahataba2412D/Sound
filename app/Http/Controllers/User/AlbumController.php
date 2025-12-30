<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Albums;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Albums::with('artist')->latest()->paginate(12);
        return view('user.albums.index', compact('albums'));
    }

    public function show($id)
    {
        $album = Albums::with(['artist', 'music.artist', 'music.language'])->findOrFail($id);
        return view('user.albums.show', compact('album'));
    }
}
