@extends('layouts.app')
@section('title', 'Login')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">
                <h3>Login</h3>
                <form method="POST" action="{{ route('login') }}" class="mt-3">@csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" class="form-check-input" id="r">
                        <label for="r" class="form-check-label">Remember me</label>
                    </div>

                    <button class="btn btn-primary w-100">Login</button>
                </form>
                <p class="mt-3 mb-0 small">No account? <a href="{{ route('register') }}">Sign up</a></p>
            </div>
        </div>
    </div>
@endsection
