@extends('layouts.guard')
@section('title', 'My Dashboard')

@section('content')
<div class="mb-3">
    <h5 class="fw-bold">Welcome, {{ auth()->user()->name }}</h5>
    <p class="text-muted small mb-0">{{ now()->format('l, d M Y') }}</p>
</div>

{{-- Today's Shifts --}}
<h6 class="fw-semibold mt-3 mb-2">Today's Shifts</h6>
@forelse($rosters as $roster)
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fw-semibold">{{ $roster->site->name }}</div>
                    <div class="text-muted small">
                        {{ $roster->shift->name }} &bull;
                        {{ \Carbon\Carbon::parse($roster->shift->start_time)->format('H:i') }} –
                        {{ \Carbon\Carbon::parse($roster->shift->end_time)->format('H:i') }}
                    </div>
                </div>
                <span class="badge bg-primary">Scheduled</span>
            </div>

            <div class="mt-3 d-flex gap-2">
                @if(!$roster->attendance || !$roster->attendance->check_in_at)
                    <form method="POST" action="{{ route('guard.attendance.check-in', $currentOrg->slug) }}">
                        @csrf
                        <input type="hidden" name="roster_id" value="{{ $roster->id }}">
                        <button type="submit" class="btn btn-success btn-sm px-4">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Check In
                        </button>
                    </form>
                @elseif(!$roster->attendance->check_out_at)
                    <div class="text-success small fw-semibold">
                        <i class="bi bi-check-circle me-1"></i>
                        Checked in at {{ $roster->attendance->check_in_at->format('H:i') }}
                    </div>
                    <form method="POST" action="{{ route('guard.attendance.check-out', $currentOrg->slug) }}">
                        @csrf
                        <input type="hidden" name="attendance_id" value="{{ $roster->attendance->id }}">
                        <button type="submit" class="btn btn-warning btn-sm px-4">
                            <i class="bi bi-box-arrow-right me-1"></i>Check Out
                        </button>
                    </form>
                @else
                    <div class="text-muted small">
                        <i class="bi bi-check2-all me-1 text-success"></i>
                        Done &bull; In {{ $roster->attendance->check_in_at->format('H:i') }}
                        – Out {{ $roster->attendance->check_out_at->format('H:i') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@empty
    <div class="text-muted small">No shifts scheduled for today.</div>
@endforelse

{{-- Report Incident CTA --}}
<div class="mt-4">
    <a href="{{ route('guard.incidents.create', $currentOrg->slug) }}" class="btn btn-outline-danger w-100">
        <i class="bi bi-exclamation-triangle me-2"></i>Report an Incident
    </a>
</div>

{{-- Recent Attendance --}}
@if($recentAttendances->count())
<h6 class="fw-semibold mt-4 mb-2">Recent Attendance</h6>
<div class="list-group">
    @foreach($recentAttendances as $att)
    <div class="list-group-item border-0 px-0 py-2">
        <div class="d-flex justify-content-between">
            <div>
                <div class="fw-semibold small">{{ $att->site->name }}</div>
                <div class="text-muted" style="font-size:.8rem">{{ $att->shift->name }} — {{ \Carbon\Carbon::parse($att->date)->format('d M') }}</div>
            </div>
            <div class="text-end">
                @php
                    $statusColor = match($att->punch_status) {
                        'on_time' => 'text-success',
                        'late'    => 'text-warning',
                        'early'   => 'text-info',
                        default   => 'text-danger',
                    };
                @endphp
                <span class="small {{ $statusColor }}">{{ ucfirst(str_replace('_', ' ', $att->punch_status)) }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
