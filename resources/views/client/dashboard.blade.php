@extends('layouts.client')
@section('title', 'Dashboard')

@section('content')
<h5 class="fw-bold mb-4">Client Dashboard</h5>

<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body py-3">
                <div class="fs-2 fw-bold text-primary">{{ $sitesCount }}</div>
                <div class="small text-muted">My Sites</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body py-3">
                <div class="fs-2 fw-bold text-success">{{ $onDutyToday }}</div>
                <div class="small text-muted">On Duty Today</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body py-3">
                <div class="fs-2 fw-bold text-danger">{{ $openIncidents }}</div>
                <div class="small text-muted">Open Incidents</div>
            </div>
        </div>
    </div>
</div>

<h6 class="fw-semibold mb-2">Recent Incidents</h6>
@forelse($recentIncidents as $incident)
<div class="card border-0 shadow-sm mb-2">
    <div class="card-body py-2 px-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-semibold small">{{ $incident->title }}</div>
                <div class="text-muted" style="font-size:.78rem">
                    {{ $incident->site->name }} &bull;
                    {{ \Carbon\Carbon::parse($incident->occurred_at)->format('d M H:i') }}
                </div>
            </div>
            @php
                $sc = match($incident->severity) { 'high' => 'bg-danger', 'medium' => 'bg-warning text-dark', default => 'bg-secondary' };
            @endphp
            <span class="badge {{ $sc }}">{{ ucfirst($incident->severity) }}</span>
        </div>
    </div>
</div>
@empty
<p class="text-muted small">No recent incidents.</p>
@endforelse
@endsection
