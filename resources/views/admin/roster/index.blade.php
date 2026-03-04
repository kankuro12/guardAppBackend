@extends('layouts.admin')
@section('title', 'Roster')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Roster</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.roster.create', $currentOrg->slug) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add Entry
        </a>
        <form method="POST" action="{{ route('admin.roster.copy-week', $currentOrg->slug) }}" class="d-inline">
            @csrf
            <input type="hidden" name="from_date" value="{{ $date->toDateString() }}">
            <button type="submit" class="btn btn-sm btn-outline-secondary"
                    onclick="return confirm('Copy this week\'s roster to next week?')">
                <i class="bi bi-calendar-plus me-1"></i>Copy to Next Week
            </button>
        </form>
    </div>
</div>

{{-- Date Navigation --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small mb-1">Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ $date->toDateString() }}">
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
            <div class="col-auto">
                <label class="form-label small mb-1 d-block">&nbsp;</label>
                <button class="btn btn-sm btn-secondary">View</button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold py-3">
        Roster for {{ $date->format('l, d M Y') }}
        <span class="badge bg-secondary ms-2">{{ $rosters->count() }} entries</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Guard</th><th>Site</th><th>Shift</th><th>Time</th><th>Status</th><th>Attendance</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($rosters as $roster)
                <tr>
                    <td>{{ $roster->guardRecord->user->name ?? '—' }}</td>
                    <td>{{ $roster->site->name ?? '—' }}</td>
                    <td>{{ $roster->shift->name ?? '—' }}</td>
                    <td class="small text-muted">{{ $roster->shift->start_time ?? '' }} – {{ $roster->shift->end_time ?? '' }}</td>
                    <td>
                        <span class="badge bg-{{ $roster->status === 'scheduled' ? 'primary' : 'secondary' }}">{{ $roster->status }}</span>
                    </td>
                    <td>
                        @if($roster->attendance)
                            @php $c=['on_time'=>'success','late'=>'warning','early'=>'info','missed'=>'danger']; @endphp
                            <span class="badge bg-{{ $c[$roster->attendance->punch_status] ?? 'secondary' }}">
                                {{ str_replace('_',' ',$roster->attendance->punch_status) }}
                            </span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.roster.destroy', [$currentOrg->slug, $roster]) }}" class="d-inline"
                              onsubmit="return confirm('Remove this roster entry?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No roster entries for this date.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
