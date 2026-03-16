<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
        ]);

        $validated['reviewer_id'] = auth()->id();
        $validated['is_approved'] = false; // requires admin approval

        Review::create($validated);

        return redirect()->back()->with('success', 'Review submitted and is pending approval.');
    }

    public function approve(Review $review)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        $review->is_approved = true;
        $review->save();

        return redirect()->back()->with('success', 'Review approved.');
    }
}
