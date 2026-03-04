@extends('layouts.client')
@section('title', 'Attendance')

@section('content')
<h5 class="fw-bold mb-4">Attendance Records</h5>

<form method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="site_id" class="form-select form-select-sm">
            <option value="">All Sites</option>
            @foreach($sites as $s)
                <option value="{{ $s->id }}" @selected(request('site_id')==$s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}">
    </div>
    <div class="col-auto">
        <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}">
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary btn-sm">Filter</button>
        <a href="{{ route('client.attendance.index', $currentOrg->slug) }}" class="btn btn-outline-secondary btn-sm">Clear</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Guard</th>
                        <th>Site</th>
                        <th>Date</th>
                        <th>Shift</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                    <tr>
                        <td>{{ $att->guardRecord->user->name }}</td>
                        <td>{{ $att->site->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}</td>
                        <td>{{ $att->shift->name }}</td>
                        <td>{{ $att->check_in_at ? $att->check_in_at->format('H:i') : '—' }}</td>
                        <td>{{ $att->check_out_at ? $att->check_out_at->format('H:i') : '—' }}</td>
                        <td>
                            @php $c = match($att->punch_status) { 'on_time'=>'bg-success','late'=>'bg-warning text-dark','early'=>'bg-info text-dark',default=>'bg-danger' }; @endphp
                            <span class="badge {{ $c }}">{{ ucfirst(str_replace('_',' ',$att->punch_status)) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">{{ $attendances->withQueryString()->links() }}</div>
@endsection
