@extends('layouts.admin')
@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<h4 class="fw-bold mb-4">Dashboard</h4>

{{-- KPI Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                    <i class="bi bi-person-badge fs-4 text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Active Guards</div>
                    <div class="fs-3 fw-bold">{{ $totalActiveGuards }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 p-3">
                    <i class="bi bi-check-circle fs-4 text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">On Duty Now</div>
                    <div class="fs-3 fw-bold">{{ $onDutyNow }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                    <i class="bi bi-exclamation-circle fs-4 text-warning"></i>
                </div>
                <div>
                    <div class="text-muted small">Sites Missing Attendance</div>
                    <div class="fs-3 fw-bold">{{ $missingSites }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                    <i class="bi bi-exclamation-triangle fs-4 text-danger"></i>
                </div>
                <div>
                    <div class="text-muted small">Open Incidents</div>
                    <div class="fs-3 fw-bold">{{ $openIncidents }}</div>
                </div>
            </div>
        </div>
    </div>

{{-- Shareable organization login links --}}
<div class="row g-3 mb-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                @php
                    $scheme = request()->getScheme();
                    $baseDomain = config('app.base_domain') ?? parse_url(config('app.url'), PHP_URL_HOST);
                    $subdomainUrl = $scheme . '://' . $currentOrg->slug . '.' . $baseDomain . '/login';
                    $pathUrl = rtrim(config('app.url'), '/') . '/' . $currentOrg->slug . '/login';
                @endphp

                <div class="flex-grow-1">
                    <div class="fw-semibold">Shareable Login Links</div>
                    <div class="text-muted small">Provide these links to users so they can sign in to this organization.</div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 w-100 w-md-auto">
                    <div class="input-group">
                        <input id="orgSubdomainLink" class="form-control form-control-sm" value="{{ $subdomainUrl }}" readonly>
                        <button class="btn btn-sm btn-outline-secondary" type="button" onclick="copyLink('orgSubdomainLink')"><i class="bi bi-clipboard"></i></button>
                        <a href="{{ $subdomainUrl }}" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                    </div>

                    <div class="input-group">
                        <input id="orgPathLink" class="form-control form-control-sm" value="{{ $pathUrl }}" readonly>
                        <button class="btn btn-sm btn-outline-secondary" type="button" onclick="copyLink('orgPathLink')"><i class="bi bi-clipboard"></i></button>
                        <a href="{{ $pathUrl }}" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyLink(id){
    const input = document.getElementById(id);
    if(!input) return;
    input.select();
    input.setSelectionRange(0, 99999);
    try{
        navigator.clipboard.writeText(input.value);
        const orig = input.value;
        const btn = event?.currentTarget;
        if(btn) btn.innerHTML = '<i class="bi bi-check2"></i>';
        setTimeout(()=>{ if(btn) btn.innerHTML = '<i class="bi bi-clipboard"></i>'; }, 1200);
    }catch(e){
        document.execCommand('copy');
    }
}
</script>
@endpush

<div class="row g-3">
    {{-- Today's Attendance --}}
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-bottom py-3">
                <i class="bi bi-clock-history me-2 text-primary"></i>Today's Attendance
            </div>
            <div class="card-body p-0">
                @if($todayAttendance->isEmpty())
                    <p class="text-muted text-center py-4">No attendance records today.</p>
                @else
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Guard</th><th>Site</th><th>Shift</th>
                                <th>In</th><th>Out</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($todayAttendance as $att)
                            <tr>
                                <td>{{ $att->guardRecord->user->name ?? '—' }}</td>
                                <td>{{ $att->site->name ?? '—' }}</td>
                                <td>{{ $att->shift->name ?? '—' }}</td>
                                <td>{{ $att->check_in_at?->format('H:i') ?? '—' }}</td>
                                <td>{{ $att->check_out_at?->format('H:i') ?? '—' }}</td>
                                <td>
                                    @php $colours = ['on_time'=>'success','late'=>'warning','early'=>'info','missed'=>'danger']; @endphp
                                    <span class="badge bg-{{ $colours[$att->punch_status] ?? 'secondary' }}">
                                        {{ str_replace('_', ' ', $att->punch_status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Incidents --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-bottom py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Recent Incidents</span>
                <a href="{{ route('admin.incidents.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="card-body p-0">
                @if($recentIncidents->isEmpty())
                    <p class="text-muted text-center py-4">No incidents reported.</p>
                @else
                <ul class="list-group list-group-flush">
                    @foreach($recentIncidents as $inc)
                    <li class="list-group-item px-3 py-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold small">{{ $inc->title }}</span>
                            @php $sc = ['low'=>'success','medium'=>'warning','high'=>'danger']; @endphp
                            <span class="badge bg-{{ $sc[$inc->severity] ?? 'secondary' }}">{{ $inc->severity }}</span>
                        </div>
                        <div class="text-muted small">{{ $inc->site->name ?? '' }} · {{ $inc->occurred_at->diffForHumans() }}</div>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
