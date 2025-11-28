@extends('frontend.layout.user-app')

@section('title', 'My Projects')

@section('content')
<!-- Main Content Container -->
<div class="dashboard-container container-fluid px-4 pt-4">
    <!-- Projects Header Section -->
    <div class="projects-header bg-white rounded-3 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-3 mb-md-0">
                <h1 class="page-title fw-bold mb-1">My Projects</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Projects</li>
                    </ol>
                </nav>
            </div>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Post New Project
            </a>
        </div>
    </div>

    <!-- Projects Filter Section -->
    <div class="projects-filter bg-white rounded-3 shadow-sm p-4 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <h4 class="filter-title fw-bold mb-0">{{ $projects->total() }} Projects</h4>
            </div>
            <div class="col-md-6">
                <ul class="nav nav-pills justify-content-md-end">
                    <li class="nav-item">
                        <a class="nav-link @if(Request::get('status') === null) active @endif" 
                           href="{{ route('user.project.index') }}">All</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Request::get('status') === 'active') active @endif" 
                           href="{{ route('user.project.index', ['status' => 'active']) }}">Active</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Request::get('status') === 'completed') active @endif" 
                           href="{{ route('user.project.index', ['status' => 'completed']) }}">Completed</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Projects List Section -->
    <div class="projects-list">
        @forelse($projects as $project)
        <div class="project-card bg-white rounded-3 shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="flex-grow-1 pe-3">
                    <h3 class="project-title fw-bold mb-2">
                        <a href="{{ route('user.project.show', $project->id) }}" class="text-dark">{{ $project->title }}</a>
                    </h3>
                    <div class="project-meta d-flex flex-wrap align-items-center mb-3">
                        <span class="badge bg-primary-light text-primary me-2 mb-1">
                            <i class="fas fa-circle me-1 small"></i>{{ ucfirst($project->status) }}
                        </span>
                        <span class="text-muted me-3 mb-1">
                            <i class="fas fa-calendar me-1"></i> Posted {{ $project->created_at->diffForHumans() }}
                        </span>
                        <span class="text-muted me-3 mb-1">
                            <i class="fas fa-dollar-sign me-1"></i> Budget: ${{ number_format($project->budget, 2) }}
                        </span>
                        <span class="text-muted mb-1">
                            <i class="fas fa-briefcase me-1"></i> {{ ucfirst($project->experience_level) }}
                        </span>
                    </div>
                    <p class="project-description text-muted mb-0">{{ Str::limit($project->description, 300) }}</p>
                </div>
                @if($project->assigned_contractor_id)
                <div class="contractor-badge text-center">
                    <div class="avatar-xs mx-auto mb-1">
                        <img src="{{ optional($project->assignedContractor->user)->profile->profile_picture ?? asset('public/images/default-avatar.jpg') }}" 
                             alt="{{ optional($project->assignedContractor->user)->name ?? 'Contractor' }}" class="rounded-circle">
                    </div>
                    <span class="badge bg-success-light text-success small">Assigned</span>
                </div>
                @endif
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 pt-3 border-top">
                <div class="project-stats d-flex flex-wrap">
                    <div class="stat-item me-4 mb-2">
                        <i class="fas fa-paper-plane text-muted me-1"></i>
                        <span class="text-dark fw-bold">{{ $project->bids_count ?? $project->bids()->count() }}</span>
                        <span class="text-muted">Proposals</span>
                    </div>
                    @if($project->assigned_contractor_id)
                    <div class="stat-item me-4 mb-2">
                        <i class="fas fa-user-tie text-muted me-1"></i>
                        <span class="text-muted">Contractor Assigned</span>
                    </div>
                    @endif
                </div>
                <div class="project-actions">
                    <a href="{{ route('user.project.proposals', $project->id) }}" 
                       class="btn btn-sm btn-outline-primary me-2">
                        <i class="fas fa-eye me-1"></i>View Details
                    </a>
                    <a href="{{ route('user.project.proposals', $project->id) }}" 
                       class="btn btn-sm btn-primary">
                        <i class="fas fa-list me-1"></i>View Proposals
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state bg-white rounded-3 shadow-sm p-5 text-center">
            <div class="empty-state-icon mb-4">
                <i class="fas fa-project-diagram fa-4x text-muted opacity-25"></i>
            </div>
            <h3 class="empty-state-title fw-bold mb-3">No Projects Found</h3>
            <p class="empty-state-text text-muted mb-4">
                @if(Request::get('status'))
                    You don't have any {{ Request::get('status') }} projects.
                @else
                    You haven't posted any projects yet.
                @endif
            </p>
            <a href="{{ route('user.project.create') }}" class="btn btn-primary px-4">
                <i class="fas fa-plus me-2"></i>Post Your First Project
            </a>
        </div>
        @endforelse
    </div>

    @if($projects->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $projects->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    /* Project Card Styles */
    .project-card {
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .project-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .project-title {
        font-size: 1.25rem;
        transition: color 0.2s ease;
    }

    .project-title a:hover {
        color: var(--primary) !important;
        text-decoration: none;
    }

    .project-description {
        line-height: 1.6;
    }

    .project-meta {
        font-size: 0.875rem;
    }

    .project-stats .stat-item {
        font-size: 0.875rem;
    }

    /* Empty State Styles */
    .empty-state {
        padding: 3rem 2rem;
    }

    .empty-state-icon {
        opacity: 0.3;
    }

    .empty-state-title {
        font-size: 1.5rem;
    }

    .empty-state-text {
        max-width: 500px;
        margin: 0 auto 1.5rem;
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

    /* Avatar Styles */
    .avatar-xs {
        width: 32px;
        height: 32px;
    }

    .avatar-xs img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Page Header Styles */
    .page-title {
        font-size: 1.75rem;
    }

    .breadcrumb {
        padding: 0;
        background: transparent;
        font-size: 0.875rem;
    }

    /* Nav Pills */
    .nav-pills .nav-link {
        color: var(--gray);
        padding: 0.5rem 1rem;
        font-weight: 500;
    }

    .nav-pills .nav-link.active {
        background-color: var(--primary);
        color: white;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .project-actions {
            width: 100%;
            margin-top: 1rem;
        }

        .project-actions .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .empty-state {
            padding: 2rem 1rem;
        }

        .empty-state-title {
            font-size: 1.25rem;
        }
    }
</style>
@endpush