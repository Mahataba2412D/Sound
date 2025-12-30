<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'music_id' => $request->music_id,
            'video_id' => $request->video_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // Also save to ratings table as per user request
        Rating::create([
            'user_id' => Auth::id(),
            'music_id' => $request->music_id,
            'video_id' => $request->video_id,
            'rating' => $request->rating,
        ]);

        return back()->with('success', 'Review submitted successfully!');
    }
}
