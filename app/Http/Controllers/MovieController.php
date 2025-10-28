<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        // Fetch all unique genres for the dropdown
        $genres = Movie::select('genre')
            ->distinct()
            ->pluck('genre')
            ->filter(); // removes null/empty

        // Base query
        $query = Movie::query();

        // --- Search by title ---
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // --- Filter by genre ---
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        // --- Sorting ---
        if ($request->sort == 'oldest') {
            $query->orderBy('release_year', 'asc');
        } elseif ($request->sort == 'highest') {
            $query->withAvg('reviews', 'rating')->orderBy('reviews_avg_rating', 'desc');
        } elseif ($request->sort == 'lowest') {
            $query->withAvg('reviews', 'rating')->orderBy('reviews_avg_rating', 'asc');
        } else { // default newest
            $query->orderBy('release_year', 'desc');
        }

        // --- Get paginated results ---
        $movies = $query->paginate(9);

        // Return to view with data
        return view('movies.index', compact('movies', 'genres'));
    }

    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'poster_url' => 'nullable|url',
            'genre' => 'nullable|string|max:100',
            'release_year' => 'nullable|integer|min:1888|max:' . (date('Y') + 1),
        ]);

        Movie::create($validated);

        return redirect()->route('movies.index')->with('success', 'Movie created successfully.');
    }

    public function show(Movie $movie)
    {
        $movie->load('reviews');
        return view('movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'poster_url' => 'nullable|url',
            'genre' => 'nullable|string|max:100',
            'release_year' => 'nullable|integer|min:1888|max:' . (date('Y') + 1),
        ]);

        $movie->update($validated);

        return redirect()->route('movies.show', $movie)->with('success', 'Movie updated successfully.');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('movies.index')->with('success', 'Movie deleted successfully.');
    }
}
