@extends('layouts.app')

@section('title', 'Show')

@section('content')
    <div class="card">
        <div class="card-body">

            <h1 class="card-title">{{ $game['name'] }}</h1>

            <p class="card-text">Price: {{ $game['price'] }}</p>

            @if($game['price'] < 50)
                <span class="badge bg-success">Special Offer</span>
            @else
                <span class="badge bg-secondary">Regular Price</span>
            @endif

            <p class="card-text">Category: {{ $game['category'] }}</p>

            <p class="card-text">Platform: {{ $game['platform'] }}</p>

            <a class="btn btn-secondary" href="{{ route('games.index') }}">
                Back to Games
            </a>

        </div>
    </div>
@endsection