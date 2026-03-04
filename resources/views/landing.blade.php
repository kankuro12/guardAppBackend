@extends('layouts.public')
@section('title', 'GuardApp — Manpower Security Management')

@section('content')
<div class="text-center text-white mb-5">
    <h1 class="brand-title display-4 fw-bold">
        <i class="bi bi-shield-check me-2" style="color:#0dcaf0"></i>Guard<span style="color:#0dcaf0">App</span>
    </h1>
    <p class="lead mb-2">Complete SaaS platform for security manpower agencies.</p>
    <p class="text-white-50">Manage guards, sites, shifts, attendance and incidents — all in one place.</p>
</div>

<div class="row justify-content-center g-4 mb-5">
    <div class="col-md-3">
        <div class="card text-center border-0 h-100" style="background:rgba(255,255,255,.08); color:white; border-radius:.75rem">
            <div class="card-body py-4">
                <i class="bi bi-people fs-1 mb-3 d-block" style="color:#0dcaf0"></i>
                <h6 class="fw-semibold">Guard Management</h6>
                <p class="small text-white-50 mb-0">CRUD, photo upload, site assignment & roster</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-0 h-100" style="background:rgba(255,255,255,.08); color:white; border-radius:.75rem">
            <div class="card-body py-4">
                <i class="bi bi-geo-alt fs-1 mb-3 d-block" style="color:#ffc107"></i>
                <h6 class="fw-semibold">Site Tracking</h6>
                <p class="small text-white-50 mb-0">Multiple client sites, shift patterns, supervisor assignment</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-0 h-100" style="background:rgba(255,255,255,.08); color:white; border-radius:.75rem">
            <div class="card-body py-4">
                <i class="bi bi-clock-history fs-1 mb-3 d-block" style="color:#20c997"></i>
                <h6 class="fw-semibold">Attendance</h6>
                <p class="small text-white-50 mb-0">Web check-in/out with IP, geo & device capture</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-0 h-100" style="background:rgba(255,255,255,.08); color:white; border-radius:.75rem">
            <div class="card-body py-4">
                <i class="bi bi-exclamation-triangle fs-1 mb-3 d-block" style="color:#dc3545"></i>
                <h6 class="fw-semibold">Incident Reports</h6>
                <p class="small text-white-50 mb-0">Photo upload, severity tracking, admin comments</p>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 me-3 fw-semibold">
            <i class="bi bi-rocket-takeoff me-2"></i>Start Free — Create Organization
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
            Sign In
        </a>
    </div>
</div>
@endsection
