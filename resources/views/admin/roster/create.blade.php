@extends('layouts.admin')
@section('title', 'Add Roster Entry')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.roster.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Add Roster Entry</h4>
</div>
@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="card border-0 shadow-sm" style="max-width:560px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.roster.store', $currentOrg->slug) }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Guard <span class="text-danger">*</span></label>
                <select name="guard_id" class="form-select @error('guard_id') is-invalid @enderror">
                    <option value="">Select guard...</option>
                    @foreach($guards as $g)
                        <option value="{{ $g->id }}" @selected(old('guard_id') == $g->id)>{{ $g->user->name ?? '—' }}</option>
                    @endforeach
                </select>
                @error('guard_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Site <span class="text-danger">*</span></label>
                <select name="site_id" class="form-select @error('site_id') is-invalid @enderror">
                    <option value="">Select site...</option>
                    @foreach($sites as $s)
                        <option value="{{ $s->id }}" @selected(old('site_id') == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
                @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Shift <span class="text-danger">*</span></label>
                <select name="shift_id" class="form-select @error('shift_id') is-invalid @enderror">
                    <option value="">Select shift...</option>
                    @foreach($shifts as $sh)
                        <option value="{{ $sh->id }}" @selected(old('shift_id') == $sh->id)>{{ $sh->name }} ({{ $sh->start_time }}–{{ $sh->end_time }})</option>
                    @endforeach
                </select>
                @error('shift_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', now()->toDateString()) }}">
                @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="scheduled" @selected(old('status','scheduled')==='scheduled')>Scheduled</option>
                    <option value="cancelled" @selected(old('status')==='cancelled')>Cancelled</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="bi bi-check-lg me-2"></i>Add to Roster</button>
        </div>
        </form>
    </div>
</div>
@endsection
