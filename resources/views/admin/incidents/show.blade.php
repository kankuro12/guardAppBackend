@extends('layouts.admin')
@section('title', 'Incident Detail')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.incidents.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Incident Detail</h4>
    @if($incident->status === 'open')
        <form method="POST" action="{{ route('admin.incidents.resolve', [$currentOrg->slug, $incident]) }}" class="ms-auto">
            @csrf @method('PATCH')
            <button class="btn btn-sm btn-success fw-semibold">
                <i class="bi bi-check-circle me-1"></i>Mark Resolved
            </button>
        </form>
    @else
        <span class="badge bg-secondary ms-auto">Resolved</span>
    @endif
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex gap-3 mb-3">
                    @php $sc=['low'=>'success','medium'=>'warning','high'=>'danger']; @endphp
                    <span class="badge bg-{{ $sc[$incident->severity] }} px-3 py-2 fs-6">{{ strtoupper($incident->severity) }}</span>
                    <span class="badge bg-{{ $incident->status === 'open' ? 'primary' : 'secondary' }} px-3 py-2 fs-6">{{ strtoupper($incident->status) }}</span>
                </div>
                <h5 class="fw-bold">{{ $incident->title }}</h5>
                <p class="text-muted mb-3">{{ $incident->description }}</p>
                <div class="row g-2 small text-muted">
                    <div class="col-sm-6"><i class="bi bi-geo-alt me-1"></i><strong>Site:</strong> {{ $incident->site->name ?? '—' }}</div>
                    <div class="col-sm-6"><i class="bi bi-person me-1"></i><strong>Guard:</strong> {{ $incident->guardRecord->user->name ?? '—' }}</div>
                    <div class="col-sm-6"><i class="bi bi-clock me-1"></i><strong>Occurred:</strong> {{ $incident->occurred_at->format('d M Y H:i') }}</div>
                    <div class="col-sm-6"><i class="bi bi-calendar me-1"></i><strong>Reported:</strong> {{ $incident->created_at->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>

        @if($incident->photos->isNotEmpty())
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold py-3">Photos ({{ $incident->photos->count() }})</div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach($incident->photos as $photo)
                        <div class="col-4">
                            <a href="{{ Storage::url($photo->photo_path) }}" target="_blank">
                                <img src="{{ Storage::url($photo->photo_path) }}" class="img-fluid rounded" style="max-height:180px;object-fit:cover;width:100%">
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Comments --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">Comments ({{ $incident->comments->count() }})</div>
            <div class="card-body">
                @forelse($incident->comments as $comment)
                    <div class="d-flex gap-3 mb-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center text-primary fw-bold flex-shrink-0"
                             style="width:40px;height:40px">
                            {{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold small">{{ $comment->user->name ?? '—' }}
                                <span class="text-muted fw-normal ms-2">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="mt-1">{{ $comment->comment }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small">No comments yet.</p>
                @endforelse

                <hr>
                <form method="POST" action="{{ route('admin.incidents.comment', [$currentOrg->slug, $incident]) }}">
                    @csrf
                    <div class="mb-2">
                        <textarea name="comment" class="form-control @error('comment') is-invalid @enderror"
                                  rows="3" placeholder="Add a comment or note..."></textarea>
                        @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-send me-1"></i>Add Comment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
