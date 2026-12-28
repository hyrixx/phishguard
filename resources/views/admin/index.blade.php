@extends('layouts.app')
@section('title', 'Admin')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-body-secondary">Admin dashboard</h2>
        <a href="{{ route('admin.scenarios.index') }}" class="btn btn-primary">Manage scenarios</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([['Users', $stats['users']], ['Quizzes taken', $stats['attempts']], ['Average score', $stats['avg'] . '%'], ['Scenarios', $stats['scenarios']]] as $s)
            <div class="col-6 col-md-3">
                <div class="card p-3 text-center">
                    <div class="text-muted">{{ $s[0] }}</div>
                    <div class="fs-2 fw-bold">{{ $s[1] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Mistakes by scenario type</h5>
                @forelse($missedByType as $type => $count)
                    <div class="d-flex justify-content-between">
                        <span class="text-uppercase">{{ $type }}</span> <span>{{ $count }}</span></div>
                    <div class="progress mb-2">
                        <div class="progress-bar" style="width: {{ ($count / $missedByType->max()) * 100 }}%"></div>
                    </div>
                @empty <p class="text-muted mb-0">No data yet.</p>
                @endforelse
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h5>Hardest scenarios</h5>
                <ul class="list-group list-group-flush">
                    @forelse($hardest as $h)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $h->title }} <span class="badge text-bg-danger">{{ $h->wrong_count }} wrong</span>
                        </li>
                    @empty <li class="list-group-item text-muted">No data yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
