@extends('layouts.public')
@section('title', 'Forgot Password')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="brand-title text-white text-center mb-4 fs-2">
            <i class="bi bi-shield-check me-2" style="color:#0dcaf0"></i>Guard<span>App</span>
        </h1>

        <div class="card auth-card">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold mb-1">Reset your password</h4>
                <p class="text-muted small mb-4">Enter your email and we'll send you a reset link.</p>

                @if(session('status'))
                    <div class="alert alert-success py-2">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger py-2">
                        @foreach($errors->all() as $error) {{ $error }}<br> @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                            <i class="bi bi-envelope me-2"></i>Send Reset Link
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3">
                <a href="{{ route('login') }}" class="fw-semibold">Back to Sign In</a>
            </div>
        </div>
    </div>
</div>
@endsection
