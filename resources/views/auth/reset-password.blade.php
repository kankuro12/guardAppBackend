@extends('layouts.public')
@section('title', 'Reset Password')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="brand-title text-white text-center mb-4 fs-2">
            <i class="bi bi-shield-check me-2" style="color:#0dcaf0"></i>Guard<span>App</span>
        </h1>

        <div class="card auth-card">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold mb-1">Set new password</h4>
                <p class="text-muted small mb-4">Choose a strong password for your account.</p>

                @if($errors->any())
                    <div class="alert alert-danger py-2">
                        @foreach($errors->all() as $error) {{ $error }}<br> @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ $email ?? old('email') }}" autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                            <i class="bi bi-check-circle me-2"></i>Reset Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
