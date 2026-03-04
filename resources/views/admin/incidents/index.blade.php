@extends('layouts.admin')
@section('title', 'Incidents')

@section('content')
<h4 class="fw-bold mb-4">Incidents</h4>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="site_id" class="form-select form-select-sm">
                    <option value="">All Sites</option>
                    @foreach($sites as $s)
                        <option value="{{ $s->id }}" @selected(request('site_id') == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="severity" class="form-select form-select-sm">
                    <option value="">All Severity</option>
                    <option value="low" @selected(request('severity')==='low')>Low</option>
                    <option value="medium" @selected(request('severity')==='medium')>Medium</option>
                    <option value="high" @selected(request('severity')==='high')>High</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="open" @selected(request('status')==='open')>Open</option>
                    <option value="resolved" @selected(request('status')==='resolved')>Resolved</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}" placeholder="From">
            </div>
            <div class="col-md-2">
                <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}" placeholder="To">
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-secondary">Filter</button>
                <a href="{{ route('admin.incidents.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Date/Time</th><th>Title</th><th>Site</th><th>Guard</th><th>Severity</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($incidents as $inc)
                <tr>
                    <td class="small">{{ $inc->occurred_at->format('d M Y H:i') }}</td>
                    <td class="fw-semibold">{{ $inc->title }}</td>
                    <td>{{ $inc->site->name ?? '—' }}</td>
                    <td>{{ $inc->guardRecord->user->name ?? '—' }}</td>
                    <td>
                        @php $sc=['low'=>'success','medium'=>'warning','high'=>'danger']; @endphp
                        <span class="badge bg-{{ $sc[$inc->severity] }}">{{ $inc->severity }}</span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $inc->status === 'open' ? 'primary' : 'secondary' }}">{{ $inc->status }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.incidents.show', [$currentOrg->slug, $inc]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No incidents found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($incidents->hasPages())
        <div class="card-footer bg-white">{{ $incidents->links() }}</div>
    @endif
</div>
@endsection
