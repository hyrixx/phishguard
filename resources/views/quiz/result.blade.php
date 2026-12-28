@extends('layouts.app')
@section('title', 'Results')
@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card p-4 text-center mb-4">
                <div class="text-muted">Your result</div>
                <div class="display-3 fw-bold">{{ $attempt->score }} / {{ $attempt->total }}</div>
                <div class="fs-4">Your scam risk level:
                    <span class="badge text-bg-{{ $attempt->riskColor() }}">{{ $attempt->risk_level }}</span>
                </div>
                <div class="text-muted mt-1">+{{ $attempt->score * 10 }} points earned</div>
                <div class="mt-3">
                    <form method="POST" action="{{ route('quiz.start') }}" class="d-inline">
                        @csrf<button class="btn btn-primary">Play again</button>
                    </form>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Dashboard</a>
                </div>
            </div>

            @if (count($missedTypes))
                <div class="card p-3 mb-4">
                    <h5>Your weak spots</h5>
                    @foreach ($missedTypes as $type)
                        <div class="d-flex mb-2">
                            <div>
                                <strong>{{ \App\Models\Scenario::TYPES[$type]['label'] }}</strong><br>
                                <span class="text-muted">{{ \App\Models\Scenario::TYPES[$type]['tip'] }}</span>
                            </div>
                        </div>
                    @endforeach
                    <a href="{{ route('lessons') }}" class="small">Read the lessons →</a>
                </div>
            @else
                <div class="alert alert-success">Perfect round! You spotted every scam.</div>
            @endif

            <h5 class="text-body-secondary">Review</h5>
            @foreach ($attempt->answers as $a)
                <div class="card p-3 mb-2 border-start border-4 border-{{ $a->correct ? 'success' : 'danger' }}">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $a->scenario->title }}</strong>
                        <span class="text-{{ $a->correct ? 'success' : 'danger'}}"> You said {{ $a->chosen_scam ? 'Scam' : 'Safe' }}</span>
                    </div>
                    <div class="small text-muted">
                        Correct answer: {{ $a->scenario->is_scam ? 'Scam' : 'Safe' }}. {{ $a->scenario->explanation }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
