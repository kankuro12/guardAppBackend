@extends('layouts.admin')
@section('title', 'Guard Profile')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.guards.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Guard Profile</h4>
    <div class="ms-auto">
        <a href="{{ route('admin.guards.edit', [$currentOrg->slug, $guard]) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-4">
                @if($guard->user->photo)
                    <img src="{{ Storage::url($guard->user->photo) }}" class="rounded-circle mb-3" width="100" height="100" style="object-fit:cover">
                @else
                    <div class="rounded-circle bg-primary bg-opacity-20 d-flex align-items-center justify-content-center text-primary fw-bold mx-auto mb-3"
                         style="width:100px;height:100px;font-size:2rem">
                        {{ strtoupper(substr($guard->user->name ?? 'G', 0, 1)) }}
                    </div>
                @endif
                <h5 class="fw-bold mb-1">{{ $guard->user->name }}</h5>
                <div class="text-muted small mb-2">{{ $guard->user->email }}</div>
                @php $sc=['active'=>'success','inactive'=>'warning','terminated'=>'danger']; @endphp
                <span class="badge bg-{{ $sc[$guard->status] ?? 'secondary' }} mb-3">{{ $guard->status }}</span>
                <table class="table table-sm text-start">
                    <tr><th class="text-muted fw-normal">Employee Code</th><td>{{ $guard->employee_code ?? '—' }}</td></tr>
                    <tr><th class="text-muted fw-normal">Phone</th><td>{{ $guard->user->phone ?? '—' }}</td></tr>
                    <tr><th class="text-muted fw-normal">Joined</th><td>{{ $guard->joining_date?->format('d M Y') ?? '—' }}</td></tr>
                    <tr><th class="text-muted fw-normal">ID Proof</th><td>{{ $guard->id_proof_type ? $guard->id_proof_type . ': ' . $guard->id_proof_number : '—' }}</td></tr>
                    <tr><th class="text-muted fw-normal">Emergency</th><td>{{ $guard->emergency_contact ?? '—' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold py-3">Assigned Sites ({{ $guard->sites->count() }})</div>
            <ul class="list-group list-group-flush">
                @forelse($guard->sites as $site)
                    <li class="list-group-item small">
                        <div class="fw-semibold">{{ $site->name }}</div>
                        <div class="text-muted">{{ $site->client->company_name ?? '' }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted small">No sites assigned.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold py-3">Recent Attendance (last 10)</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Date</th><th>Site</th><th>Shift</th><th>In</th><th>Out</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($guard->attendances as $att)
                        <tr>
                            <td>{{ $att->date->format('d M') }}</td>
                            <td>{{ $att->site->name ?? '—' }}</td>
                            <td>{{ $att->shift->name ?? '—' }}</td>
                            <td>{{ $att->check_in_at?->format('H:i') ?? '—' }}</td>
                            <td>{{ $att->check_out_at?->format('H:i') ?? '—' }}</td>
                            <td>
                                @php $c=['on_time'=>'success','late'=>'warning','early'=>'info','missed'=>'danger']; @endphp
                                <span class="badge bg-{{ $c[$att->punch_status] ?? 'secondary' }}">{{ str_replace('_',' ',$att->punch_status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted text-center py-3">No attendance records.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">Incidents Reported ({{ $guard->incidents->count() }})</div>
            <ul class="list-group list-group-flush">
                @forelse($guard->incidents->take(5) as $inc)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.incidents.show', [$currentOrg->slug, $inc]) }}" class="fw-semibold text-decoration-none">{{ $inc->title }}</a>
                            @php $sc=['low'=>'success','medium'=>'warning','high'=>'danger']; @endphp
                            <span class="badge bg-{{ $sc[$inc->severity] }}">{{ $inc->severity }}</span>
                        </div>
                        <div class="text-muted small">{{ $inc->occurred_at->format('d M Y H:i') }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted small">No incidents.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
