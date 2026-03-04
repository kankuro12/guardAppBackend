@extends('layouts.guard')
@section('title', 'My Attendance')

@section('content')
<div class="d-flex align-items-center mb-3 gap-2">
    <a href="{{ route('guard.dashboard', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">My Attendance</h5>
</div>

@if($attendances->isEmpty())
    <div class="text-muted text-center py-5">No attendance records yet.</div>
@else
    <div class="list-group">
        @foreach($attendances as $att)
        <div class="list-group-item border rounded mb-2">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fw-semibold">{{ $att->site->name }}</div>
                    <div class="text-muted small">
                        {{ $att->shift->name }} &bull; {{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}
                    </div>
                    <div class="small mt-1">
                        <i class="bi bi-box-arrow-in-right text-success me-1"></i>
                        {{ $att->check_in_at ? $att->check_in_at->format('H:i') : '—' }}
                        &nbsp;
                        <i class="bi bi-box-arrow-right text-warning me-1"></i>
                        {{ $att->check_out_at ? $att->check_out_at->format('H:i') : '—' }}
                    </div>
                </div>
                <div>
                    @php
                        $color = match($att->punch_status) {
                            'on_time' => 'bg-success',
                            'late'    => 'bg-warning text-dark',
                            'early'   => 'bg-info text-dark',
                            default   => 'bg-danger',
                        };
                    @endphp
                    <span class="badge {{ $color }}">{{ ucfirst(str_replace('_', ' ', $att->punch_status)) }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-3">{{ $attendances->links() }}</div>
@endif
@endsection
