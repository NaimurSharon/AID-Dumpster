<div class="proposal-details">
    <!-- Project Info -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3">
                <i class="fas fa-project-diagram text-muted me-2"></i>Project Details
            </h5>
            <div class="d-flex align-items-center mb-4">
                <div class="avatar me-3">
                    <img src="{{ optional($proposal->project->user->profile)->profile_picture ?? asset('public/images/default-avatar.jpg') }}" 
                         alt="{{ optional($proposal->project->user)->name ?? 'Client' }}" 
                         class="rounded-circle" width="60">
                </div>
                <div>
                    <h6 class="mb-1">{{ $proposal->project->title }}</h6>
                    <p class="text-muted mb-0">{{ $proposal->project->category->name ?? 'N/A' }}</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="detail-item mb-3">
                        <h6 class="detail-label text-muted small mb-1">Budget Range</h6>
                        <p class="detail-value fw-bold">${{ number_format($proposal->project->budget, 2) }}</p>
                    </div>
                    <div class="detail-item mb-3">
                        <h6 class="detail-label text-muted small mb-1">Timeline</h6>
                        <p class="detail-value fw-bold">{{ $proposal->project->timeline }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-item mb-3">
                        <h6 class="detail-label text-muted small mb-1">Experience Level</h6>
                        <p class="detail-value fw-bold">{{ ucfirst($proposal->project->experience_level) }}</p>
                    </div>
                    <div class="detail-item mb-3">
                        <h6 class="detail-label text-muted small mb-1">Status</h6>
                        <p class="detail-value fw-bold">{{ ucfirst($proposal->project->status) }}</p>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('projects.show', $proposal->project) }}" 
                   class="btn btn-sm btn-outline-primary">
                    View Project
                </a>
            </div>
        </div>
    </div>

    <!-- Proposal Content -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3">
                <i class="fas fa-file-alt text-muted me-2"></i>Your Proposal
            </h5>
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="detail-item mb-3">
                        <h6 class="detail-label text-muted small mb-1">Proposed Amount</h6>
                        <p class="detail-value fw-bold">${{ number_format($proposal->amount, 2) }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-item mb-3">
                        <h6 class="detail-label text-muted small mb-1">Estimated Time</h6>
                        <p class="detail-value fw-bold">{{ $proposal->estimated_time }} days</p>
                    </div>
                </div>
            </div>
            
            <div class="proposal-content mb-4">
                <h6 class="text-muted mb-3">Proposal Text</h6>
                <div class="border rounded p-3 bg-light">
                    {!! nl2br(e($proposal->proposal)) !!}
                </div>
            </div>
            
            @if($proposal->documents->count() > 0)
            <div class="proposal-documents">
                <h6 class="text-muted mb-3">Attachments</h6>
                <div class="row g-3">
                    @foreach($proposal->documents as $document)
                    <div class="col-md-6">
                        <div class="document-card border rounded p-3 d-flex align-items-center">
                            <div class="document-icon me-3">
                                @if(Str::endsWith($document->name, ['.pdf', '.PDF']))
                                <i class="fas fa-file-pdf text-danger fa-2x"></i>
                                @elseif(Str::endsWith($document->name, ['.doc', '.docx', '.DOC', '.DOCX']))
                                <i class="fas fa-file-word text-primary fa-2x"></i>
                                @elseif(Str::endsWith($document->name, ['.xls', '.xlsx', '.XLS', '.XLSX']))
                                <i class="fas fa-file-excel text-success fa-2x"></i>
                                @elseif(Str::endsWith($document->name, ['.jpg', '.jpeg', '.png', '.gif', '.JPG', '.JPEG', '.PNG', '.GIF']))
                                <i class="fas fa-file-image text-info fa-2x"></i>
                                @else
                                <i class="fas fa-file-alt fa-2x"></i>
                                @endif
                            </div>
                            <div class="document-info flex-grow-1">
                                <h6 class="document-name mb-1">{{ Str::limit($document->name, 30) }}</h6>
                                <small class="text-muted">{{ $document->created_at->diffForHumans() }}</small>
                            </div>
                            <div class="document-actions">
                                <a href="{{ Storage::url($document->path) }}" 
                                   target="_blank" 
                                   class="btn btn-sm btn-outline-primary"
                                   title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Status Actions -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3">
                <i class="fas fa-cog text-muted me-2"></i>Proposal Status
            </h5>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge 
                        @if($proposal->status === 'pending') bg-secondary 
                        @elseif($proposal->status === 'accepted') bg-success 
                        @elseif($proposal->status === 'rejected') bg-danger 
                        @endif">
                        {{ ucfirst($proposal->status) }}
                    </span>
                    <small class="text-muted ms-2">
                        Submitted {{ $proposal->created_at->format('M j, Y') }}
                    </small>
                </div>
                @if($proposal->status === 'pending')
                <div class="btn-group">
                    <form action="{{ route('user.proposal.accept', $proposal) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-success">
                            <i class="fas fa-check me-1"></i>Accept
                        </button>
                    </form>
                    <form action="{{ route('user.proposal.reject', $proposal) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-times me-1"></i>Reject
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>