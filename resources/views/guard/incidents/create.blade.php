@extends('layouts.guard')
@section('title', 'Report Incident')

@section('content')
<div class="d-flex align-items-center mb-3 gap-2">
    <a href="{{ route('guard.dashboard', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Report Incident</h5>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('guard.incidents.store', $currentOrg->slug) }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Site <span class="text-danger">*</span></label>
                <select name="site_id" class="form-select @error('site_id') is-invalid @enderror" required>
                    <option value="">Select site…</option>
                    @foreach($sites as $site)
                        <option value="{{ $site->id }}" @selected(old('site_id')==$site->id)>{{ $site->name }}</option>
                    @endforeach
                </select>
                @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}" required placeholder="Brief summary of incident">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description <span class="text-danger">*</span></label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                          required placeholder="Describe what happened…">{{ old('description') }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label">Occurred At <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="occurred_at"
                           class="form-control @error('occurred_at') is-invalid @enderror"
                           value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}" required>
                    @error('occurred_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-6">
                    <label class="form-label">Severity <span class="text-danger">*</span></label>
                    <select name="severity" class="form-select @error('severity') is-invalid @enderror" required>
                        <option value="">Select…</option>
                        <option value="low" @selected(old('severity')=='low')>Low</option>
                        <option value="medium" @selected(old('severity')=='medium')>Medium</option>
                        <option value="high" @selected(old('severity')=='high')>High</option>
                    </select>
                    @error('severity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Photos <small class="text-muted">(up to 3, max 4MB each)</small></label>
                <input type="file" name="photos[]" class="form-control @error('photos.*') is-invalid @enderror"
                       accept="image/*" multiple>
                @error('photos.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-send me-1"></i>Submit Report
            </button>
        </form>
    </div>
</div>
@endsection
