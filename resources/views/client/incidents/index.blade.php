@extends('layouts.client')
@section('title', 'Incidents')

@section('content')
<h5 class="fw-bold mb-4">Incidents</h5>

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
        <select name="severity" class="form-select form-select-sm">
            <option value="">All Severity</option>
            <option value="low" @selected(request('severity')=='low')>Low</option>
            <option value="medium" @selected(request('severity')=='medium')>Medium</option>
            <option value="high" @selected(request('severity')=='high')>High</option>
        </select>
    </div>
    <div class="col-auto">
        <select name="status" class="form-select form-select-sm">
            <option value="">All Status</option>
            <option value="open" @selected(request('status')=='open')>Open</option>
            <option value="resolved" @selected(request('status')=='resolved')>Resolved</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary btn-sm">Filter</button>
        <a href="{{ route('client.incidents.index', $currentOrg->slug) }}" class="btn btn-outline-secondary btn-sm">Clear</a>
    </div>
</form>

<div class="list-group">
    @forelse($incidents as $incident)
    <div class="list-group-item border rounded mb-2">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <div class="fw-semibold">{{ $incident->title }}</div>
                <div class="text-muted small">
                    {{ $incident->site->name }} &bull;
                    {{ $incident->guardRecord->user->name }} &bull;
                    {{ \Carbon\Carbon::parse($incident->occurred_at)->format('d M Y H:i') }}
                </div>
            </div>
            <div class="d-flex flex-column align-items-end gap-1">
                @php $sc = match($incident->severity) { 'high'=>'bg-danger','medium'=>'bg-warning text-dark',default=>'bg-secondary' }; @endphp
                <span class="badge {{ $sc }}">{{ ucfirst($incident->severity) }}</span>
                <span class="badge {{ $incident->status === 'open' ? 'bg-danger' : 'bg-success' }}">
                    {{ ucfirst($incident->status) }}
                </span>
            </div>
        </div>
        <p class="small text-muted mb-0 mt-1">{{ Str::limit($incident->description, 120) }}</p>
    </div>
    @empty
    <p class="text-muted">No incidents found.</p>
    @endforelse
</div>
<div class="mt-3">{{ $incidents->withQueryString()->links() }}</div>
@endsection
