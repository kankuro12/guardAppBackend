@extends('layouts.admin')
@section('title', 'Edit Shift')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.shifts.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Edit Shift — {{ $shift->name }}</h4>
</div>
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="card border-0 shadow-sm" style="max-width:500px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.shifts.update', [$currentOrg->slug, $shift]) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Shift Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $shift->name) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Start Time</label>
                <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $shift->start_time) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">End Time</label>
                <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $shift->end_time) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Grace Period (minutes)</label>
                <input type="number" name="grace_minutes" class="form-control" value="{{ old('grace_minutes', $shift->grace_minutes) }}" min="0">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="bi bi-check-lg me-2"></i>Save Changes</button>
        </div>
        </form>
    </div>
</div>
@endsection
