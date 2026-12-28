@extends('layouts.app')
@section('title', 'Leaderboard')
@section('content')
    <h2 class="text-body-secondary mb-3">Leaderboard</h2>
    <div class="card">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Player</th>
                    <th class="text-end">Points</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                    <tr class="{{ auth()->id() === $u->id ? 'table-primary' : '' }}">
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $u->name }}</td>
                        <td class="text-end">{{ $u->points }}</td>
                    </tr>
                @empty <tr> <td colspan="3" class="text-center text-muted py-4">No players yet.</td> </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
