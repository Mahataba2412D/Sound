<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Admin/ReviewController.php
public function index()
{
    $reviews = Review::with(['user', 'music', 'video'])->latest()->get();
    return view('admin.reviews.index', compact('reviews'));
}

public function destroy($id)
{
    Review::findOrFail($id)->delete();
    return back()->with('success', 'Review deleted by Admin.');
}
}
