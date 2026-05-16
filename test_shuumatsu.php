<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$movie = \App\Models\Movie::where('title', 'like', '%Shuumatsu%')
    ->orWhere('slug', 'like', '%shuumatsu%')
    ->first();

if ($movie) {
    echo "=== Found Movie ===\n";
    echo "Title: " . $movie->title . "\n";
    echo "Slug: " . $movie->slug . "\n";
    echo "Status: " . $movie->status . "\n";
    echo "Release Date: " . ($movie->release_date?->format('Y-m-d') ?? 'NULL') . "\n";
    echo "ID: " . $movie->id . "\n";
    echo "\n";
    
    // Check all movies count
    $total = \App\Models\Movie::count();
    echo "Total movies in DB: $total\n";
    
    $nowShowing = \App\Models\Movie::where('status', 'now_showing')->count();
    $comingSoon = \App\Models\Movie::where('status', 'coming_soon')->count();
    $ended = \App\Models\Movie::where('status', 'ended')->count();
    
    echo "Now showing: $nowShowing\n";
    echo "Coming soon: $comingSoon\n";
    echo "Ended: $ended\n";
} else {
    echo "Movie not found!\n";
    echo "All movies:\n";
    $all = \App\Models\Movie::all(['id', 'title', 'status']);
    foreach ($all as $m) {
        echo "  - " . $m->title . " (status: " . $m->status . ")\n";
    }
}
