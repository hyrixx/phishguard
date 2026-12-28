@extends('layouts.app')
@section('title', 'Quiz')
@section('content')
    @php
        $n = $quiz['i'] + 1;
        $fb = $quiz['feedback'];

        // how much of the quiz is done
        $done = $n - 1;
        if ($fb) {
            $done = $n;
        }
        $percent = round(($done / $total) * 100);
    @endphp
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="d-flex justify-content-between small text-muted mb-1">
                <span>Scenario {{ $n }} of {{ $total }}</span> <span>{{ $percent }}%</span>
            </div>
            <div id="quiz-progress" class="progress mb-4">
                <div class="progress-bar" style="width:{{ $percent }}%"></div>
            </div>

            <div class="card p-4">
                @include('partials.scenario', ['scenario' => $scenario])

                @if (!$fb)
                    <h5 class="mt-4 text-center">Is this safe or a scam?</h5>
                    <form method="POST" action="{{ route('quiz.answer') }}" class="d-flex gap-3 justify-content-center mt-2">
                        @csrf
                        <button name="choice" value="safe" class="btn btn-success btn-lg px-4">Safe</button>
                        <button name="choice" value="scam" class="btn btn-danger btn-lg px-4">Scam</button>
                    </form>

                @else
                    <div class="alert alert-{{ $fb['correct'] ? 'success' : 'danger' }} mt-4 mb-3">
                        <h5 class="alert-heading">{{ $fb['correct'] ? 'Correct!' : 'Not quite.' }} This is {{ $scenario->is_scam ? 'a SCAM' : 'SAFE' }}.</h5>
                        <p class="mb-0">{{ $scenario->explanation }}</p>
                    </div>
                    <form method="POST" action="{{ route('quiz.next') }}" class="text-end">
                        @csrf
                        <button class="btn btn-primary">{{ $n >= $total ? 'See my results' : 'Next scenario' }}</button>
                    </form>

                @endif
            </div>
        </div>
    </div>
@endsection
