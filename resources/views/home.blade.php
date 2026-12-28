@extends('layouts.app')
@section('content')
    <div class="hero p-5 mb-4">
        <h1 class="text-body-secondary display-5">Can you spot the <span class="text-danger">scam</span>?</h1>
        <p class="text-body-tertiary lead">Practise on realistic fake SMS messages, emails, websites and phone calls. Learn how to protect
            your PIN, OTP and money, before a real scammer tests you.</p>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">Go to my dashboard</a>
        @else
            <a href="{{ route('register') }}" class="btn btn-light btn-lg">Start training, it's free</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg ms-2">Login</a>
        @endauth
    </div>

    <div class="row g-3 text-center">
        <div class="col-md-3">
            <div class="card h-100 p-3">
                <h5 class="mt-2">Play scenarios</h5>
                <p class="text-muted mb-0">Judge {{ $count }} realistic situations: scam or safe?</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 p-3">
                <h5 class="mt-2">Learn why</h5>
                <p class="text-muted mb-0">Every answer comes with a clear explanation.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 p-3">
                <h5 class="mt-2">Know your risk</h5>
                <p class="text-muted mb-0">Get a personal risk level and tips for your weak spots.</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card h-100 p-3">
                <h5 class="mt-2">Compete</h5>
                <p class="text-muted mb-0">Earn points and badges, and climb the leaderboard.</p>
            </div>
        </div>
    </div>
@endsection
