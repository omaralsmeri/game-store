@extends('layouts.app')

@section('title', '404 Not Found')

@section('content')
    <div class="text-center py-5">

        <h1 class="display-1 text-danger">404</h1>

        <h2>Page Not Found</h2>

        <p>The page you are looking for does not exist.</p>

        <a href="{{ route('home') }}" class="btn btn-primary">
            Back to Home
        </a>

    </div>
@endsection