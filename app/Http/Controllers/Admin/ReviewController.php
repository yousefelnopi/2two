<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        return view('admin.reviews.index', ['reviews' => Review::latest()->paginate(20)]);
    }

    // يقبل أو يخفي
    public function toggle(Review $review)
    {
        $review->is_approved = ! $review->is_approved;
        $review->save();

        return back();
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back();
    }
}
