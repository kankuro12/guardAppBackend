@extends('layouts.client')
@section('title', $site->name)

@section('content')
<div class="d-flex align-items-center mb-4 gap-2">
    <a href="{{ route('client.sites.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">{{ $site->name }}</h5>
    <span class="badge {{ $site->status === 'active' ? 'bg-success' : 'bg-secondary' }} ms-1">{{ ucfirst($site->status) }}</span>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-6">
                <div class="text-muted small">Address</div>
                <div class="fw-semibold">{{ $site->address }}</div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Required Guards</div>
                <div class="fw-semibold">{{ $site->required_guards_count }}</div>
            </div>
            @if($site->geo_lat && $site->geo_lng)
            <div class="col-md-3">
                <div class="text-muted small">Coordinates</div>
                <div class="fw-semibold small">{{ $site->geo_lat }}, {{ $site->geo_lng }}</div>
            </div>
            @endif
        </div>
    </div>
</div>

<h6 class="fw-semibold mb-3">Assigned Guards ({{ $site->guards->count() }})</h6>
@if($site->guards->isEmpty())
    <p class="text-muted">No guards assigned to this site yet.</p>
@else
    <div class="list-group">
        @foreach($site->guards as $guard)
        <div class="list-group-item border rounded mb-2">
            <div class="d-flex align-items-center gap-3">
                @if($guard->user->photo)
                    <img src="{{ Storage::url($guard->user->photo) }}" width="40" height="40" class="rounded-circle object-fit-cover">
                @else
                    <span class="bg-secondary rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px">
                        <i class="bi bi-person text-white"></i>
                    </span>
                @endif
                <div>
                    <div class="fw-semibold">{{ $guard->user->name }}</div>
                    <div class="text-muted small">Code: {{ $guard->employee_code }}</div>
                </div>
                <div class="ms-auto">
                    <span class="badge {{ $guard->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($guard->status) }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
