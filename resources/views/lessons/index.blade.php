@extends('layouts.app')
@section('title', 'Lessons')
@section('content')
    <h2 class="text-body-secondary mb-3">Stay-safe lessons</h2>
    <div class="row g-3">
        @foreach ($lessons as $l)
            <div class="col-md-6">
                <div class="card h-100 p-3">
                    <h5>{{ $l->title }}</h5>
                    <p class="mb-0">{!! nl2br(e($l->body)) !!}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection
