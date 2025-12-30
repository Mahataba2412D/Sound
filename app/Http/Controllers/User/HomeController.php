<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Music;
use App\Models\Video;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
   
        $categories = Category::all();


        $latestMusic = Music::latest()->take(5)->get();

        $latestVideos = Video::latest()->take(5)->get();


        $trendingSongs = Music::where('is_trending', 1)->take(10)->get();

        $latestAlbums = \App\Models\Albums::with('artist')->latest()->take(5)->get();

        return view('user.home', compact('categories', 'latestMusic', 'latestVideos', 'trendingSongs', 'latestAlbums'));
    }
}