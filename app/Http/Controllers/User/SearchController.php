<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Music;
use App\Models\Video;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');

        $musicResults = collect();
        $videoResults = collect();

        if ($query) {
            $musicResults = Music::where('title', 'like', "%{$query}%")
                ->orWhereHas('artist', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%");
                })
                ->orWhereHas('language', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%");
                })
                ->with(['artist', 'language'])
                ->latest()
                ->take(10)
                ->get();

            $videoResults = Video::where('title', 'like', "%{$query}%")
                ->orWhereHas('artist', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%");
                })
                ->orWhereHas('language', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%");
                })
                ->with(['artist', 'language'])
                ->latest()
                ->take(10)
                ->get();
        }

        return view('user.search', compact('musicResults', 'videoResults', 'query'));
    }
}
