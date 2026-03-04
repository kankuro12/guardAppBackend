@extends('layouts.client')
@section('title', 'My Sites')

@section('content')
<h5 class="fw-bold mb-4">My Sites</h5>

@if($sites->isEmpty())
    <p class="text-muted">No sites assigned yet.</p>
@else
    <div class="row g-3">
        @foreach($sites as $site)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0">{{ $site->name }}</h6>
                        <span class="badge {{ $site->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($site->status) }}</span>
                    </div>
                    <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $site->address }}</p>
                    <p class="text-muted small mb-0"><i class="bi bi-people me-1"></i>{{ $site->guards_count }} guard(s) assigned</p>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0">
                    <a href="{{ route('client.sites.show', [$currentOrg->slug, $site->id]) }}" class="btn btn-sm btn-outline-primary w-100">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-3">{{ $sites->links() }}</div>
@endif
@endsection
