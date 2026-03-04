@extends('layouts.public')
@section('title', 'Sign In')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="brand-title text-white text-center mb-4 fs-2">
            <i class="bi bi-shield-check me-2" style="color:#0dcaf0"></i>Guard<span>App</span>
        </h1>

        <div class="card auth-card">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold mb-1">Welcome back</h4>
                <p class="text-muted small mb-4">Sign in to your security management portal.</p>

                @if(session('status'))
                    <div class="alert alert-success py-2">{{ session('status') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger py-2">
                        @foreach($errors->all() as $error) {{ $error }}<br> @endforeach
                    </div>
                @endif

                @if(isset($currentOrg))
                <form method="POST" action="{{ route('org.login.attempt', $currentOrg->slug) }}">
                    @csrf
                @else
                <form method="POST" action="{{ route('login.attempt') }}">
                    @csrf
                @endif
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-flex justify-content-between">
                            Password
                            <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
                        </label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3">
                New to GuardApp?
                <a href="{{ route('register') }}" class="fw-semibold">Create a free organization</a>
            </div>
        </div>
    </div>
</div>
@endsection
