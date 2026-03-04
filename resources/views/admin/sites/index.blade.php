@extends('layouts.admin')
@section('title', 'Sites')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Sites</h4>
    <a href="{{ route('admin.sites.create', $currentOrg->slug) }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Site
    </a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search site name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="client_id" class="form-select form-select-sm">
                    <option value="">All Clients</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" @selected(request('client_id') == $c->id)>{{ $c->company_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="active" @selected(request('status')==='active')>Active</option>
                    <option value="inactive" @selected(request('status')==='inactive')>Inactive</option>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-secondary">Filter</button>
                <a href="{{ route('admin.sites.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Site Name</th><th>Client</th><th>Supervisor</th><th>Guards</th><th>Required</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($sites as $site)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $site->name }}</div>
                        <div class="text-muted small">{{ $site->address }}</div>
                    </td>
                    <td>{{ $site->client->company_name ?? '—' }}</td>
                    <td>{{ $site->supervisor->name ?? '—' }}</td>
                    <td><span class="badge bg-info text-dark">{{ $site->guards_count }}</span></td>
                    <td>{{ $site->required_guards_count }}</td>
                    <td><span class="badge bg-{{ $site->status === 'active' ? 'success' : 'secondary' }}">{{ $site->status }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.sites.edit', [$currentOrg->slug, $site]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.sites.destroy', [$currentOrg->slug, $site]) }}" class="d-inline"
                              onsubmit="return confirm('Delete this site?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No sites found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($sites->hasPages())<div class="card-footer bg-white">{{ $sites->links() }}</div>@endif
</div>
@endsection
