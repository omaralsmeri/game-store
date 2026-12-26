@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <h1 class="mb-4">Admin Dashboard</h1>

    <div class="card text-center">
        <div class="card-body">
            <h2 class="card-title">Total Games</h2>
            <h1 class="display-4 text-primary">
                {{ $totalGames }}
            </h1>
        </div>
    </div>
@endsection