<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::approved()->latest()->paginate(10);

        return view('reviews', compact('reviews'));
    }

    public function store(Request $request)
    {
        Review::create($request->validate([
            'reviewer_name' => 'required|string|max:100',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string|max:1000',
        ]));

        return back()->with('success', 'شكرًا، تقييمك هيظهر بعد المراجعة.');
    }
}
