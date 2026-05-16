<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Repositories\MovieRepository;

class DiagnosticController extends Controller
{
    public function checkShuumatsu()
    {
        // Check for Shuumatsu movie
        $movie = Movie::where('title', 'like', '%Shuumatsu%')
            ->orWhere('slug', 'like', '%shuumatsu%')
            ->first();

        $stats = [
            'total_movies' => Movie::count(),
            'now_showing' => Movie::where('status', 'now_showing')->count(),
            'coming_soon' => Movie::where('status', 'coming_soon')->count(),
            'ended' => Movie::where('status', 'ended')->count(),
            'null_status' => Movie::whereNull('status')->count(),
        ];

        return response()->json([
            'shuumatsu_found' => $movie ? true : false,
            'shuumatsu_data' => $movie ? [
                'id' => $movie->id,
                'title' => $movie->title,
                'slug' => $movie->slug,
                'status' => $movie->status,
                'release_date' => $movie->release_date?->format('Y-m-d'),
                'created_at' => $movie->created_at,
            ] : null,
            'stats' => $stats,
            'all_movies' => Movie::orderBy('id', 'desc')
                ->limit(20)
                ->get(['id', 'title', 'slug', 'status', 'release_date'])
                ->toArray(),
        ]);
    }

    public function fixShuumatsuDate()
    {
        $movie = Movie::where('title', 'like', '%Shuumatsu%')
            ->orWhere('slug', 'like', '%shuumatsu%')
            ->first();

        if (!$movie) {
            return response()->json(['error' => 'Movie not found'], 404);
        }

        $oldDate = $movie->release_date?->format('Y-m-d');
        
        // Update to a reasonable date in the coming future
        $movie->update(['release_date' => '2025-07-01']);
        
        return response()->json([
            'success' => true,
            'message' => 'Release date updated',
            'old_date' => $oldDate,
            'new_date' => $movie->release_date->format('Y-m-d'),
            'movie' => [
                'id' => $movie->id,
                'title' => $movie->title,
                'slug' => $movie->slug,
                'release_date' => $movie->release_date->format('Y-m-d'),
                'status' => $movie->status,
            ]
        ]);
    }
}
