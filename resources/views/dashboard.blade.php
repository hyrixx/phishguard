@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h2 class="text-body-secondary">Hi, {{ $user->name }}</h2>
        <form method="POST" action="{{ route('quiz.start') }}">@csrf<button class="btn btn-primary btn-lg">Start a quiz</button></form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3 text-center">
                <div class="text-muted">Points</div>
                <div class="display-6">{{ $user->points }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center">
                <div class="text-muted">Quizzes taken</div>
                <div class="display-6">{{ $user->attempts->count() }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center">
                <div class="text-muted">Best score</div>
                <div class="display-6">{{ $best ?? 0 }}%</div>
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-md-7">
            <div class="card p-3">
                <h5>Recent quizzes</h5>
                @forelse($recent as $a)
                    <a href="{{ route('quiz.result', $a) }}" class="d-flex justify-content-between text-decoration-none border-bottom py-2">
                        <span>{{ $a->created_at->format('d M Y, H:i') }}</span>
                        <span><span class="badge text-bg-{{ $a->riskColor() }}">{{ $a->risk_level }} risk</span> {{ $a->score }}/{{ $a->total }}</span>
                    </a>
                @empty <p class="text-muted mb-0">No quizzes yet. Start your first one!</p>
                @endforelse
            </div>
        </div>

        <div class="col-md-5">
            <div class="card p-3">
                <h5>My badges</h5>
                @forelse($user->badges() as $b)
                    <div class="d-flex align-items-center mb-2">
                        <div>
                            <strong>{{ $b[0] }}</strong><br>
                            <small class="text-muted">{{ $b[1] }}</small>
                        </div>
                    </div>
                @empty <p class="text-muted mb-0">Complete quizzes to earn badges.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
