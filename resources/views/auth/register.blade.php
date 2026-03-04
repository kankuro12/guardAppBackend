@extends('layouts.public')
@section('title', 'Register your Organization')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="brand-title text-white text-center mb-4 fs-2">
            <i class="bi bi-shield-check me-2" style="color:#0dcaf0"></i>Guard<span>App</span>
        </h1>

        <div class="card auth-card">
            <div class="card-body p-5">
                <h4 class="fw-bold mb-1">Start your free organization</h4>
                <p class="text-muted small mb-4">Create your security management workspace in seconds.</p>

                @if($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted small fw-semibold mb-3">Organization Details</h6>
                            <div class="mb-3">
                                <label class="form-label">Organization / Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="org_name" class="form-control @error('org_name') is-invalid @enderror"
                                       value="{{ old('org_name') }}" placeholder="e.g. Alpha Security Pvt Ltd" autofocus>
                                @error('org_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Your URL slug will be auto-generated from this name.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted small fw-semibold mb-3">Your Account</h6>
                            <div class="mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="John Doe">
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="admin@company.com">
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Min. 8 characters">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password">
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-2">
                        <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                            <i class="bi bi-rocket-takeoff me-2"></i>Create Organization & Continue
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light text-center py-3">
                Already have an account?
                <a href="{{ route('login') }}" class="fw-semibold">Sign in here</a>
            </div>
        </div>
    </div>
</div>
@endsection
