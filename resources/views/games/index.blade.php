@extends('layouts.app')

@section('title', 'index')

@section('content')
    <h1 class="mb-3">All Games</h1>

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Platform</th>
                <th>Details</th>
            </tr>
        </thead>
        <tbody>
            @forelse($games as $id => $game)

                <tr @class(['table-warning' => $loop->first])>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $game['name'] }}</td>

                    <td>{{$game['price']}}
                        @if($game['price'] < 50)
                            <span class="badge bg-success">Special Offer</span>
                        @endif
                    </td>
                    <td>{{$game['category']}}</td>
                    <td>{{$game['platform']}}</td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="{{ route('games.show', $id) }}">Details</a>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="text-center">No games available</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection