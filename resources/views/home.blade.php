@extends('layouts.app')

@section('title', 'Lycoria – Trang Chủ')

@section('content')

    {{-- Hero Slider --}}
    @include('partials.hero-slider', ['slides' => $slides])

    <main class="main-content">

        {{-- Đang Chiếu --}}
        <section class="section">
            <x-section-header title="Đang Chiếu" link="{{ route('movies.now-showing') }}" />
            <div class="movie-grid">
                @foreach ($nowShowing as $movie)
                    <x-movie-card :movie="$movie" badge="Đang chiếu" badge-color="green" />
                @endforeach
            </div>
        </section>

        {{-- Sắp Chiếu --}}
        <section class="section">
            <x-section-header title="Sắp Chiếu" link="{{ route('movies.coming-soon') }}" />
            <div class="movie-grid">
                @foreach ($comingSoon as $movie)
                    <x-movie-card :movie="$movie" badge="Sắp chiếu" badge-color="amber" show-release-date="true" />
                @endforeach
            </div>
        </section>

    </main>

@endsection