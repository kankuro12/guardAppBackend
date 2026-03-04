@extends('layouts.admin')
@section('title', 'Clients')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Clients</h4>
    <a href="{{ route('admin.clients.create', $currentOrg->slug) }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Client
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search company..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="active" @selected(request('status')==='active')>Active</option>
                    <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-secondary">Filter</button>
                <a href="{{ route('admin.clients.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Company</th><th>Contact Person</th><th>Phone</th><th>Email</th><th>Sites</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($clients as $client)
                <tr>
                    <td class="fw-semibold">{{ $client->company_name }}</td>
                    <td>{{ $client->contact_person ?? '—' }}</td>
                    <td>{{ $client->phone ?? '—' }}</td>
                    <td>{{ $client->email ?? '—' }}</td>
                    <td><span class="badge bg-info text-dark">{{ $client->sites_count }} sites</span></td>
                    <td>
                        <span class="badge bg-{{ $client->status === 'active' ? 'success' : 'secondary' }}">{{ $client->status }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.clients.edit', [$currentOrg->slug, $client]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.clients.destroy', [$currentOrg->slug, $client]) }}" class="d-inline"
                              onsubmit="return confirm('Delete this client?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No clients found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($clients->hasPages())
        <div class="card-footer bg-white">{{ $clients->links() }}</div>
    @endif
</div>
@endsection
