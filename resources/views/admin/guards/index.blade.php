@extends('layouts.admin')
@section('title', 'Guards')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Guards</h4>
    <a href="{{ route('admin.guards.create', $currentOrg->slug) }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Guard
    </a>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search by name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['active','inactive','terminated'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-sm btn-secondary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('admin.guards.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Guard</th><th>Employee Code</th><th>Phone</th>
                    <th>Sites</th><th>Joining Date</th><th>Status</th><th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($guards as $guard)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($guard->user->photo)
                                <img src="{{ Storage::url($guard->user->photo) }}" class="rounded-circle" width="36" height="36" style="object-fit:cover">
                            @else
                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width:36px;height:36px;font-size:.8rem">
                                    {{ strtoupper(substr($guard->user->name ?? 'G', 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $guard->user->name ?? '—' }}</div>
                                <div class="text-muted small">{{ $guard->user->email ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $guard->employee_code ?? '—' }}</td>
                    <td>{{ $guard->user->phone ?? '—' }}</td>
                    <td><span class="badge bg-info text-dark">{{ $guard->sites->count() }} sites</span></td>
                    <td>{{ $guard->joining_date?->format('d M Y') ?? '—' }}</td>
                    <td>
                        @php $sc=['active'=>'success','inactive'=>'warning','terminated'=>'danger']; @endphp
                        <span class="badge bg-{{ $sc[$guard->status] ?? 'secondary' }}">{{ $guard->status }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.guards.show', [$currentOrg->slug, $guard]) }}" class="btn btn-sm btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.guards.edit', [$currentOrg->slug, $guard]) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.guards.destroy', [$currentOrg->slug, $guard]) }}" class="d-inline"
                              onsubmit="return confirm('Delete this guard?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No guards found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($guards->hasPages())
        <div class="card-footer bg-white">{{ $guards->links() }}</div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Make Storage facade available to blade (it's server-side, this push is just for future JS)
</script>
@endpush
