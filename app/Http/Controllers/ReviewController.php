<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:1000',
        ]);

        $movie->reviews()->create($validated);

        return redirect()->route('movies.show', $movie)->with('success','Review added.');
    }

    public function edit(Movie $movie, Review $review)
    {
        return view('reviews.edit', compact('movie','review'));
    }

    public function update(Request $request, Movie $movie, Review $review)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'required|string|max:1000',
        ]);

        $review->update($validated);

        return redirect()->route('movies.show', $movie)->with('success','Review updated.');
    }

    public function destroy(Movie $movie, Review $review)
    {
        $review->delete();
        return redirect()->route('movies.show', $movie)->with('success','Review deleted.');
    }
}
