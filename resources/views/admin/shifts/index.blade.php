@extends('layouts.admin')
@section('title', 'Shifts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Shifts</h4>
    <a href="{{ route('admin.shifts.create', $currentOrg->slug) }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Add Shift
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Name</th><th>Start Time</th><th>End Time</th><th>Grace (min)</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($shifts as $shift)
                <tr>
                    <td class="fw-semibold">{{ $shift->name }}</td>
                    <td>{{ $shift->start_time }}</td>
                    <td>{{ $shift->end_time }}</td>
                    <td>{{ $shift->grace_minutes }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.shifts.edit', [$currentOrg->slug, $shift]) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.shifts.destroy', [$currentOrg->slug, $shift]) }}" class="d-inline"
                              onsubmit="return confirm('Delete shift?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No shifts defined.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($shifts->hasPages())<div class="card-footer bg-white">{{ $shifts->links() }}</div>@endif
</div>
@endsection
