@extends('layouts.admin')
@section('title', 'Attendance')

@section('content')
<h4 class="fw-bold mb-4">Attendance Log</h4>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small mb-1">Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Site</label>
                <select name="site_id" class="form-select form-select-sm">
                    <option value="">All Sites</option>
                    @foreach($sites as $s)
                        <option value="{{ $s->id }}" @selected(request('site_id') == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small mb-1">Guard</label>
                <select name="guard_id" class="form-select form-select-sm">
                    <option value="">All Guards</option>
                    @foreach($guards as $g)
                        <option value="{{ $g->id }}" @selected(request('guard_id') == $g->id)>{{ $g->user->name ?? '—' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="punch_status" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach(['on_time','late','early','missed'] as $ps)
                        <option value="{{ $ps }}" @selected(request('punch_status') === $ps)>{{ str_replace('_',' ',ucfirst($ps)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <label class="form-label small mb-1 d-block">&nbsp;</label>
                <button class="btn btn-sm btn-secondary">Filter</button>
                <a href="{{ route('admin.attendance.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Guard</th><th>Site</th><th>Shift</th><th>Check In</th><th>Check Out</th><th>IP</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($attendances as $att)
                <tr>
                    <td>{{ $att->date->format('d M Y') }}</td>
                    <td>{{ $att->guardRecord->user->name ?? '—' }}</td>
                    <td>{{ $att->site->name ?? '—' }}</td>
                    <td>{{ $att->shift->name ?? '—' }}</td>
                    <td>{{ $att->check_in_at?->format('H:i:s') ?? '—' }}</td>
                    <td>{{ $att->check_out_at?->format('H:i:s') ?? '—' }}</td>
                    <td class="small text-muted">{{ $att->ip_address ?? '—' }}</td>
                    <td>
                        @php $c=['on_time'=>'success','late'=>'warning','early'=>'info','missed'=>'danger']; @endphp
                        <span class="badge bg-{{ $c[$att->punch_status] ?? 'secondary' }}">
                            {{ str_replace('_',' ',$att->punch_status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($attendances->hasPages())
        <div class="card-footer bg-white">{{ $attendances->links() }}</div>
    @endif
</div>
@endsection
