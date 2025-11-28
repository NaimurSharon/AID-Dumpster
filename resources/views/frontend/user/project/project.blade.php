@extends('frontend.layout.user-app')

@section('title', $project->title)

@section('content')
<!-- Main Content Container -->
<div class="dashboard-container container-fluid px-4 pt-4">
    <!-- Project Header Section -->
    <div class="project-header bg-white rounded-3 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-3 mb-md-0">
                <h1 class="page-title fw-bold mb-1">{{ $project->title }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user.project.index') }}">Projects</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($project->title, 20) }}</li>
                    </ol>
                </nav>
            </div>
            <div>
                <span class="badge @if($project->status === 'active') bg-primary-light text-primary @elseif($project->status === 'completed') bg-success-light text-success @endif">
                    <i class="fas fa-circle me-1 small"></i>{{ ucfirst($project->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Project Content Section -->
    <div class="row g-4">
        <!-- Main Project Content -->
        <div class="col-lg-8">
            <!-- Description Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="fas fa-align-left text-muted me-2"></i>Project Description
                    </h5>
                    <div class="project-description">
                        {!! nl2br(e($project->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="fas fa-info-circle text-muted me-2"></i>Project Details
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="detail-item mb-3">
                                <h6 class="detail-label text-muted small mb-1">Category</h6>
                                <p class="detail-value fw-bold">{{ $project->category->name ?? 'Not specified' }}</p>
                            </div>
                            <div class="detail-item mb-3">
                                <h6 class="detail-label text-muted small mb-1">Timeline</h6>
                                <p class="detail-value fw-bold">{{ $project->timeline }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item mb-3">
                                <h6 class="detail-label text-muted small mb-1">Budget</h6>
                                <p class="detail-value fw-bold">${{ number_format($project->budget, 2) }}</p>
                            </div>
                            <div class="detail-item mb-3">
                                <h6 class="detail-label text-muted small mb-1">Experience Level</h6>
                                <p class="detail-value fw-bold">{{ ucfirst($project->experience_level) }}</p>
                            </div>
                        </div>
                        @if($project->location_type)
                        <div class="col-md-6">
                            <div class="detail-item mb-3">
                                <h6 class="detail-label text-muted small mb-1">Location Type</h6>
                                <p class="detail-value fw-bold">{{ ucfirst(str_replace('_', ' ', $project->location_type)) }}</p>
                            </div>
                        </div>
                        @endif
                        @if($project->address)
                        <div class="col-md-6">
                            <div class="detail-item mb-3">
                                <h6 class="detail-label text-muted small mb-1">Location</h6>
                                <p class="detail-value fw-bold">
                                    {{ $project->address }}<br>
                                    {{ $project->city }}, {{ $project->state }} {{ $project->zip_code }}
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Documents Card -->
            @if($project->documents->count() > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="fas fa-paperclip text-muted me-2"></i>Attached Documents
                    </h5>
                    <div class="row g-3">
                        @foreach($project->documents as $document)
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
            </div>
            @endif
        </div>

        <!-- Project Sidebar -->
        <div class="col-lg-4">
            <!-- Stats Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="fas fa-chart-bar text-muted me-2"></i>Project Stats
                    </h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Posted</span>
                            <span class="fw-bold">{{ $project->created_at->diffForHumans() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Proposals</span>
                            <span class="fw-bold">{{ $project->bids_count ?? $project->bids()->count() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Last Proposal</span>
                            <span class="fw-bold">{{ $project->created_at->diffForHumans() }}</span>
                        </li>
                        @if($project->completed_at)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Completed</span>
                            <span class="fw-bold">{{ $project->completed_at->diffForHumans() }}</span>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Actions Card -->
            @if($project->status === 'active')
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="fas fa-cog text-muted me-2"></i>Project Actions
                    </h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('user.project.edit', $project->id) }}" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-edit me-2"></i>Edit Project
                        </a>
                        <a href="{{ route('user.project.proposals', $project->id) }}" 
                           class="btn btn-primary">
                            <i class="fas fa-list me-2"></i>View Proposals ({{ $project->bids_count ?? $project->bids()->count() }})
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Contractor Card -->
            @if($project->assigned_contractor_id)
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="fas fa-user-tie text-muted me-2"></i>Assigned Contractor
                    </h5>
                    <div class="contractor-info d-flex align-items-center mb-3">
                        <div class="avatar me-3">
                            <img src="{{ optional($project->assignedContractor->user)->profile->profile_picture ?? asset('public/images/default-avatar.jpg') }}" 
                                 alt="{{ optional($project->assignedContractor->user)->name ?? 'Contractor' }}" 
                                 class="rounded-circle" width="60">
                        </div>
                        <div class="contractor-details">
                            <h6 class="mb-1">{{ optional($project->assignedContractor->user)->name ?? 'N/A' }}</h6>
                            @if($project->assignedContractor->rating)
                            <div class="rating-stars small">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($project->assignedContractor->rating))
                                        <i class="fas fa-star text-warning"></i>
                                    @elseif($i - 0.5 <= $project->assignedContractor->rating)
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                                <span class="ms-1">{{ number_format($project->assignedContractor->rating, 1) }}</span>
                            </div>
                            @endif
                            <small class="text-muted">
                                {{ $project->assignedContractor->completedBookings()->count() }} projects completed
                            </small>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="#" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-envelope me-2"></i>Message Contractor
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Project Header Styles */
    .project-header {
        border-left: 4px solid var(--primary);
    }

    .page-title {
        font-size: 1.75rem;
    }

    /* Card Styles */
    .card {
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .card-title {
        font-size: 1.1rem;
        position: relative;
        padding-bottom: 0.75rem;
    }

    .card-title:after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 40px;
        height: 3px;
        background-color: var(--primary);
    }

    /* Detail Item Styles */
    .detail-item {
        padding: 0.5rem;
        border-radius: 0.25rem;
    }

    .detail-item:hover {
        background-color: #f8f9fa;
    }

    .detail-label {
        letter-spacing: 0.5px;
    }

    /* Document Card Styles */
    .document-card {
        transition: all 0.3s ease;
    }

    .document-card:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
    }

    .document-name {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Contractor Info Styles */
    .contractor-info {
        padding: 0.75rem;
        background-color: #f8f9fa;
        border-radius: 0.5rem;
    }

    .avatar img {
        width: 60px;
        height: 60px;
        object-fit: cover;
    }

    /* Badge Styles */
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }

    .bg-primary-light {
        background-color: rgba(61, 100, 255, 0.1);
    }

    .bg-success-light {
        background-color: rgba(29, 191, 115, 0.1);
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .page-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .document-card {
            flex-direction: column;
            text-align: center;
        }

        .document-icon {
            margin-bottom: 1rem;
        }

        .document-actions {
            margin-top: 1rem;
            width: 100%;
        }
    }
</style>
@endpush