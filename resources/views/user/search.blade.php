@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container py-5 min-vh-100">
    <div class="row mb-5">
        <div class="col-md-8 mx-auto text-center">
            <h1 class="text-white fw-bold mb-3">SEARCH <span class="text-danger">RESULTS</span></h1>
            <p class="text-white-50">Showing results for: <span class="text-white fw-bold">"{{ $query }}"</span></p>
            
            <form action="{{ route('search') }}" method="GET" class="mt-4">
                <div class="input-group input-group-lg">
                    <input type="text" name="q" class="form-control bg-dark text-white border-secondary" value="{{ $query }}" placeholder="Search again...">
                    <button class="btn btn-danger" type="submit">SEARCH</button>
                </div>
            </form>
        </div>
    </div>

    @if($musicResults->isEmpty() && $videoResults->isEmpty())
        <div class="text-center text-white-50 py-5">
            <i class="bi bi-search display-1 mb-3 d-block"></i>
            <h3>No results found.</h3>
            <p>Try different keywords or browse our categories.</p>
        </div>
    @else
        <!-- Music Results -->
        @if($musicResults->isNotEmpty())
        <div class="mb-5">
            <h3 class="text-white border-start border-danger border-4 ps-3 mb-4">🎵 Music</h3>
            <div class="row row-cols-1 row-cols-md-5 g-4">
                @foreach($musicResults as $item)
                    <x-music-card :item="$item" />
                @endforeach
            </div>
        </div>
        @endif

        <!-- Video Results -->
        @if($videoResults->isNotEmpty())
        <div class="mb-5">
            <h3 class="text-white border-start border-danger border-4 ps-3 mb-4">🎬 Videos</h3>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach($videoResults as $video)
                    <x-video-card :video="$video" />
                @endforeach
            </div>
        </div>
        @endif
    @endif
</div>
@endsection
