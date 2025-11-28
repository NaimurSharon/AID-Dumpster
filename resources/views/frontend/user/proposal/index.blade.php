@extends('frontend.layout.user-app')

@section('title', 'My Proposals')

@section('content')
<div class="dashboard-container container-fluid px-4 pt-4">
    <!-- Header Section -->
    <div class="proposals-header bg-white rounded-3 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-3 mb-md-0">
                <h1 class="page-title fw-bold mb-1">My Proposals</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Proposals</li>
                    </ol>
                </nav>
            </div>
            <div>
                <span class="badge bg-primary">
                    {{ $proposals->total() }} Proposals
                </span>
            </div>
        </div>
    </div>

    <!-- Filter/Sort Section -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <ul class="nav nav-pills gap-2">
                        <li class="nav-item">
                            <a class="nav-link px-4 py-2 @if(!$status) active @endif" 
                               href="{{ route('user.proposal.index') }}">All</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-4 py-2 @if($status === 'pending') active @endif" 
                               href="{{ route('user.proposal.index', ['status' => 'pending']) }}">Pending</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-4 py-2 @if($status === 'accepted') active @endif" 
                               href="{{ route('user.proposal.index', ['status' => 'accepted']) }}">Accepted</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-4 py-2 @if($status === 'rejected') active @endif" 
                               href="{{ route('user.proposal.index', ['status' => 'rejected']) }}">Rejected</a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-6">
                    <div class="d-flex justify-content-md-end">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-sort me-2"></i>
                                @if($sort === 'newest') Newest First @endif
                                @if($sort === 'featured') Featured First @endif
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="sortDropdown">
                                <li><a class="dropdown-item @if($sort === 'newest') active @endif" 
                                    href="{{ route('user.proposal.index', ['sort' => 'newest']) }}">Newest First</a></li>
                                <li><a class="dropdown-item @if($sort === 'featured') active @endif" 
                                    href="{{ route('user.proposal.index', ['sort' => 'featured']) }}">Featured First</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Proposals List -->
    <div class="proposals-list">
        @forelse($proposals as $proposal)
        <div class="card border-0 shadow-sm mb-4 proposal-card @if($proposal->is_featured) border-start border-3 border-primary @endif">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row">
                    <!-- Project Info -->
                    <div class="project-info d-flex align-items-center mb-3 mb-md-0 me-md-4">
                        <div class="avatar me-3">
                            <img src="{{ optional($proposal->project->user)->profile->profile_picture ?? asset('public/images/default-avatar.jpg') }}" 
                                 alt="{{ optional($proposal->project->user)->name ?? 'Client' }}" 
                                 class="rounded-circle" width="60">
                        </div>
                        <div>
                            <h5 class="mb-1">{{ $proposal->project->title }}</h5>
                            <div class="text-muted small">
                                <span class="me-2">
                                    <i class="fas fa-user me-1"></i> {{ optional($proposal->project->user)->name ?? 'N/A' }}
                                </span>
                                <span>
                                    <i class="fas fa-tag me-1"></i> {{ $proposal->project->category->name ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Proposal Details -->
                    <div class="proposal-details flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h4 class="proposal-amount mb-0">
                                    ${{ number_format($proposal->amount, 2) }}
                                    <small class="text-muted">for {{ $proposal->estimated_time }} days</small>
                                </h4>
                            </div>
                            <span class="badge 
                                @if($proposal->status === 'pending') bg-secondary 
                                @elseif($proposal->status === 'accepted') bg-success 
                                @elseif($proposal->status === 'rejected') bg-danger 
                                @endif">
                                {{ ucfirst($proposal->status) }}
                            </span>
                        </div>
                        
                        <p class="proposal-text mb-3">{{ Str::limit($proposal->proposal, 200) }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Submitted {{ $proposal->created_at->diffForHumans() }}
                                @if($proposal->is_featured)
                                <span class="badge bg-primary ms-2">
                                    <i class="fas fa-crown me-1"></i>Featured
                                </span>
                                @endif
                            </small>
                            <div class="proposal-actions">
                                <button type="button" 
                                        class="btn btn-sm btn-outline-primary me-2" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#proposalModal"
                                        onclick="loadProposalDetails({{ $proposal->id }})">
                                    View Details
                                </button>
                                @if($proposal->status === 'pending')
                                <div class="btn-group">
                                    <form action="{{ route('user.proposal.accept', ['project' => $project->id, 'bid' => $proposal->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            Accept
                                        </button>
                                    </form>
                                    <form action="{{ route('user.proposal.reject', ['project' => $project->id, 'bid' => $proposal->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state bg-white rounded-3 shadow-sm p-5 text-center">
            <div class="empty-state-icon mb-4">
                <i class="fas fa-file-alt fa-4x text-muted opacity-25"></i>
            </div>
            <h3 class="empty-state-title fw-bold mb-3">No Proposals Found</h3>
            <p class="empty-state-text text-muted mb-4">
                @if($status)
                    You don't have any {{ $status }} proposals.
                @else
                    You haven't submitted any proposals yet.
                @endif
            </p>
            <a href="{{ route('projects.index') }}" class="btn btn-primary px-4">
                <i class="fas fa-search me-2"></i>Find Projects
            </a>
        </div>
        @endforelse
    </div>

    @if($proposals->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $proposals->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Proposal Modal -->
<div class="modal fade" id="proposalModal" tabindex="-1" aria-labelledby="proposalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="proposalModalLabel">Proposal Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="proposalModalBody">
                <!-- Content will be loaded via AJAX -->
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function loadProposalDetails(proposalId) {
        const url = `{{ route('user.proposal.show', ':id') }}`.replace(':id', proposalId);
        
        fetch(url)
            .then(response => response.text())
            .then(html => {
                document.getElementById('proposalModalBody').innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('proposalModalBody').innerHTML = `
                    <div class="alert alert-danger">
                        Failed to load proposal details. Please try again.
                    </div>
                `;
            });
    }
</script>
@endpush

@push('styles')
<style>
    /* Proposal Card Styles */
    .proposal-card {
        transition: all 0.3s ease;
    }

    .proposal-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .proposal-amount {
        font-size: 1.25rem;
        font-weight: 600;
    }

    .proposal-text {
        line-height: 1.6;
    }

    /* Project Info Styles */
    .project-info {
        min-width: 250px;
    }

    .avatar img {
        width: 60px;
        height: 60px;
        object-fit: cover;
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

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .proposal-details {
            margin-top: 1rem;
        }

        .proposal-actions {
            width: 100%;
            margin-top: 1rem;
        }

        .proposal-actions .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush