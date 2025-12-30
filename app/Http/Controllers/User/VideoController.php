<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Video::query();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $videos = $query->with(['artist', 'language'])->latest()->paginate(12);
        return view('user.videos.index', compact('videos'));
    }

    public function show($id)
    {
        $video = \App\Models\Video::with(['artist', 'language', 'genre', 'reviews.user'])->findOrFail($id);

        // Related videos
        $relatedVideos = \App\Models\Video::where('genre_id', $video->genre_id)
            ->where('id', '!=', $video->id)
            ->take(5)
            ->get();

        return view('user.video.show', compact('video', 'relatedVideos'));
    }
}
