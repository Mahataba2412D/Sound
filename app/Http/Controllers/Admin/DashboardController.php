<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Music;
use App\Models\Video;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalSongs' => Music::count(),
            'totalVideos' => Video::count(),
            'totalUsers' => User::where('role', 0)->count(), // Users only
            'trendingContent' => Music::where('is_trending', 1)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

