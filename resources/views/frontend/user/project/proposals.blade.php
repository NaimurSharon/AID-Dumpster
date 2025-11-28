@extends('frontend.layout.user-app')

@section('title', 'Project Proposals - ' . $project->title)

@section('content')
<div class="dashboard-container container-fluid px-4 pt-4">
    <!-- Header Section with Stats -->
    <div class="proposals-header bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <!-- Left: Title and Breadcrumb -->
            <div>
                <div class="d-flex align-items-center flex-wrap mb-2 gap-2">
                    <h1 class="page-title fw-bold mb-0">Proposals for "{{ $project->title }}"</h1>
                    <span class="badge bg-primary rounded-pill fs-6 px-3 py-1">
                        {{ $proposals->total() }}
                    </span>
                </div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('user.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('user.project.index') }}">My Projects</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Proposals</li>
                    </ol>
                </nav>
            </div>
    
            <!-- Right: Accepted Count & Back Button -->
            <div class="d-flex align-items-center flex-wrap gap-3">
                <div class="text-end d-none d-md-block">
                    <div class="fs-5 fw-bold text-dark">
                        {{ $proposals->where('is_accepted', true)->count() }}
                    </div>
                    <div class="small text-muted">Accepted</div>
                </div>
                <a href="{{ route('user.project.show', $project->id) }}" class="btn btn-outline-primary rounded-pill">
                    <i class="fas fa-arrow-left me-1"></i> Back to Project
                </a>
            </div>
        </div>
    </div>

    <!-- Project Summary Card with Progress -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="d-flex flex-column flex-md-row">
                <div class="p-4 flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="fw-bold mb-2">{{ $project->title }}</h3>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge rounded-pill bg-primary-light text-primary">
                                    <i class="fas fa-circle me-1 small"></i>{{ ucfirst($project->status) }}
                                </span>
                                <span class="badge rounded-pill bg-secondary-light text-secondary">
                                    <i class="fas fa-dollar-sign me-1"></i> ${{ number_format($project->budget, 2) }}
                                </span>
                                <span class="badge rounded-pill bg-info-light text-info">
                                    <i class="fas fa-briefcase me-1"></i> {{ ucfirst($project->experience_level) }}
                                </span>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle rounded-pill" type="button" id="projectActions" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="projectActions">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-edit me-2"></i>Edit Project</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-share me-2"></i>Share Project</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-trash me-2"></i>Delete Project</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <p class="text-muted mb-4">{{ Str::limit($project->description, 200) }}</p>
                    
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ ($proposals->count() / max($proposals->total(), 1)) * 100 }}%" 
                             aria-valuenow="{{ $proposals->count() }}" 
                             aria-valuemin="0" 
                             aria-valuemax="{{ $proposals->total() }}">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between small text-muted">
                        <span>{{ $proposals->count() }} of {{ $proposals->total() }} proposals loaded</span>
                        <span>Updated {{ $project->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
                <div class="bg-light p-4 border-start-md" style="min-width: 280px;">
                    <h6 class="fw-bold mb-3 text-muted">PROJECT STATS</h6>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 bg-white rounded-3 text-center">
                                <div class="fs-4 fw-bold text-primary">{{ $proposals->total() }}</div>
                                <div class="small text-muted">Total Proposals</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white rounded-3 text-center">
                                <div class="fs-4 fw-bold text-success">{{ $proposals->where('is_accepted', true)->count() }}</div>
                                <div class="small text-muted">Accepted</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white rounded-3 text-center">
                                <div class="fs-4 fw-bold text-warning">{{ $proposals->where('is_featured', true)->count() }}</div>
                                <div class="small text-muted">Featured</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white rounded-3 text-center">
                                <div class="fs-4 fw-bold text-danger">{{ $proposals->where('is_rejected', true)->count() }}</div>
                                <div class="small text-muted">Rejected</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter and Sort Bar -->
    <!--<div class="card border-0 shadow-sm rounded-4 mb-4">-->
    <!--    <div class="card-body py-3">-->
    <!--        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">-->
    <!--            <div class="mb-2 mb-md-0">-->
    <!--                <div class="input-group input-group-sm" style="width: 250px;">-->
    <!--                    <span class="input-group-text bg-transparent"><i class="fas fa-search"></i></span>-->
    <!--                    <input type="text" class="form-control" placeholder="Search proposals..." id="proposalSearch">-->
    <!--                    <button class="btn btn-outline-secondary" type="button">Filter</button>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="d-flex">-->
    <!--                <div class="dropdown me-2">-->
    <!--                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle rounded-pill" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">-->
    <!--                        <i class="fas fa-sort me-1"></i> Sort By-->
    <!--                    </button>-->
    <!--                    <ul class="dropdown-menu" aria-labelledby="sortDropdown">-->
    <!--                        <li><a class="dropdown-item" href="#"><i class="fas fa-sort-numeric-down me-2"></i>Newest First</a></li>-->
    <!--                        <li><a class="dropdown-item" href="#"><i class="fas fa-sort-amount-down me-2"></i>Highest Bid</a></li>-->
    <!--                        <li><a class="dropdown-item" href="#"><i class="fas fa-sort-amount-up me-2"></i>Lowest Bid</a></li>-->
    <!--                        <li><a class="dropdown-item" href="#"><i class="fas fa-crown me-2"></i>Featured First</a></li>-->
    <!--                    </ul>-->
    <!--                </div>-->
    <!--                <div class="dropdown">-->
    <!--                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle rounded-pill" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">-->
    <!--                        <i class="fas fa-filter me-1"></i> Status-->
    <!--                    </button>-->
    <!--                    <ul class="dropdown-menu" aria-labelledby="filterDropdown">-->
    <!--                        <li><a class="dropdown-item" href="{{ route('user.project.proposals', $project->id) }}">All Proposals</a></li>-->
    <!--                        <li><a class="dropdown-item" href="{{ route('user.project.proposals', ['project' => $project->id, 'status' => 'pending']) }}">Pending</a></li>-->
    <!--                        <li><a class="dropdown-item" href="{{ route('user.project.proposals', ['project' => $project->id, 'status' => 'accepted']) }}">Accepted</a></li>-->
    <!--                        <li><a class="dropdown-item" href="{{ route('user.project.proposals', ['project' => $project->id, 'status' => 'rejected']) }}">Rejected</a></li>-->
    <!--                    </ul>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Proposals List -->
    <div class="proposals-list">
        @forelse($proposals as $proposal)
        <div class="card border-0 shadow-sm mb-4 rounded-4 proposal-card 
            @if($proposal->is_accepted) border-start border-3 border-success 
            @elseif($proposal->is_rejected) border-start border-3 border-danger 
            @elseif($proposal->is_featured) border-start border-3 border-warning @endif">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-lg-row">
                    <!-- Contractor Info -->
                    <div class="contractor-info d-flex align-items-center mb-3 mb-lg-0 me-lg-4" style="min-width: 250px;">
                        <div class="position-relative me-3">
                            <img src="{{ optional($proposal->contractor->user->profile)->profile_picture ?? asset('public/images/default-avatar.jpg') }}" 
                                 alt="{{ optional($proposal->contractor->user)->name ?? 'Contractor' }}" 
                                 class="rounded-circle" width="60" height="60">
                            @if($proposal->contractor->is_verified)
                            <span class="position-absolute bottom-0 end-0 bg-success rounded-circle p-1" title="Verified Contractor">
                                <i class="fas fa-check text-white" style="font-size: 10px;"></i>
                            </span>
                            @endif
                        </div>
                        <div>
                            <h5 class="mb-1">{{ optional($proposal->contractor->user)->name ?? 'N/A' }}</h5>
                            <div class="d-flex align-items-center mb-1">
                                <div class="text-warning small me-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= optional($proposal->contractor)->rating ? '' : '-empty' }}"></i>
                                    @endfor
                                </div>
                                <small class="text-muted">({{ optional($proposal->contractor)->reviews_count ?? 0 }})</small>
                            </div>
                            <span class="badge bg-secondary-light text-secondary rounded-pill small">
                                <i class="fas fa-briefcase me-1"></i> 
                                {{ optional($proposal->contractor->category)->name ?? 'N/A' }}
                            </span>
                        </div>
                    </div>

                    <!-- Proposal Details -->
                    <!-- Proposal Details -->
                    <div class="proposal-details flex-grow-1 mt-3 mt-lg-0">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <div class="d-flex align-items-baseline mb-1">
                                    <h5 class="mb-0 me-3 text-dark fw-semibold">
                                        Estimated Time: {{ $proposal->estimated_time }} day{{ $proposal->estimated_time > 1 ? 's' : '' }}
                                    </h5>
                                    <small class="text-muted">Connects Used: {{ $proposal->connects_used }}</small>
                                </div>
                                <div class="text-muted small">
                                    <span class="me-3">
                                        <i class="fas fa-clock me-1"></i> {{ \Carbon\Carbon::parse($proposal->created_at)->diffForHumans() }}
                                    </span>
                                    @if($proposal->is_featured)
                                        <span class="badge bg-warning-light text-warning rounded-pill">
                                            <i class="fas fa-crown me-1"></i>Featured
                                        </span>
                                    @endif
                                    <span class="badge bg-secondary-light text-capitalize text-secondary rounded-pill ms-2">
                                        Status: {{ $proposal->status }}
                                    </span>
                                </div>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary rounded-circle" type="button" id="proposalActions" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="proposalActions">
                                    <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#proposalModal" onclick="loadProposalDetails({{ $proposal->id }})">
                                        <i class="fas fa-eye me-2"></i>View Details
                                    </button></li>
                                    @if(!$proposal->is_accepted && !$proposal->is_rejected)
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('user.proposal.accept', ['project' => $project->id, 'bid' => $proposal->id]) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-success">
                                                <i class="fas fa-check me-2"></i>Accept Proposal
                                            </button>
                                        </form>
                                        </li>
                                        <li>
                                        <form action="{{ route('user.proposal.reject', ['project' => $project->id, 'bid' => $proposal->id]) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-times me-2"></i>Reject Proposal
                                            </button>
                                        </form>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    
                        <div class="proposal-excerpt mb-3">
                            @php
                                $uniqueLines = collect(explode("\n", trim($proposal->proposal)))
                                                ->unique()
                                                ->filter()
                                                ->map(fn($line) => trim($line));
                            @endphp
                            <ul class="mb-0 ps-3 small text-muted">
                                @foreach($uniqueLines->take(3) as $line)
                                    <li><a href="{{ $line }}" target="_blank">{{ Str::limit($line, 60) }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="mb-2 mb-md-0">
                                @if($proposal->documents->count() > 0)
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-paperclip text-muted me-2"></i>
                                    <small class="text-muted">{{ $proposal->documents->count() }} attachment(s)</small>
                                </div>
                                @endif
                            </div>
                            <div class="proposal-actions d-flex">
                                <button type="button" 
                                        class="btn btn-sm btn-outline-primary rounded-pill me-2" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#proposalModal"
                                        onclick="loadProposalDetails({{ $proposal->id }})">
                                    <i class="fas fa-eye me-1"></i> View Details
                                </button>
                                @if(!$proposal->is_accepted && !$proposal->is_rejected)
                                <div class="btn-group">
                                    <form action="{{ route('user.proposal.accept', ['project' => $project->id, 'bid' => $proposal->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill rounded-end-0">
                                            <i class="fas fa-check me-1"></i> Accept
                                        </button>
                                    </form>
                                    <form action="{{ route('user.proposal.reject', ['project' => $project->id, 'bid' => $proposal->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill rounded-start-0">
                                            <i class="fas fa-times me-1"></i> Reject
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
        <div class="empty-state bg-white rounded-4 shadow-sm p-5 text-center">
            <div class="empty-state-icon mb-4">
                <i class="fas fa-file-alt fa-4x text-muted opacity-25"></i>
            </div>
            <h3 class="empty-state-title fw-bold mb-3">No Proposals Found</h3>
            <p class="empty-state-text text-muted mb-4">
                @if(request()->has('status'))
                    You don't have any {{ request('status') }} proposals for this project.
                @else
                    This project doesn't have any proposals yet. Check back later or consider adjusting your project details.
                @endif
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('user.project.edit', $project->id) }}" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-edit me-2"></i>Edit Project
                </a>
                <a href="#" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="fas fa-share me-2"></i>Share Project
                </a>
            </div>
        </div>
        @endforelse
    </div>

    @if($proposals->hasPages())
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Proposals pagination">
            {{ $proposals->onEachSide(1)->links() }}
        </nav>
    </div>
    @endif
</div>

<!-- Proposal Modal -->
<div class="modal fade" id="proposalModal" tabindex="-1" aria-labelledby="proposalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 overflow-hidden">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold" id="proposalModalLabel">Proposal Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" id="proposalModalBody">
                <!-- Content will be loaded via AJAX -->
                <div class="text-center py-5 my-4">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading proposal details...</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function loadProposalDetails(proposalId) {
        const url = `{{ route('user.proposal.show', ':id') }}`.replace(':id', proposalId);
        const modalBody = document.getElementById('proposalModalBody');
        
        // Show loading state
        modalBody.innerHTML = `
            <div class="text-center py-5 my-4">
                <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Loading proposal details...</p>
            </div>
        `;
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(html => {
                modalBody.innerHTML = html;
                // Initialize any tooltips in the loaded content
                const tooltipTriggerList = [].slice.call(modalBody.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                modalBody.innerHTML = `
                    <div class="alert alert-danger m-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-3"></i>
                            <div>
                                <h5 class="alert-heading mb-2">Failed to load proposal details</h5>
                                <p class="mb-0">Please try again later or contact support if the problem persists.</p>
                            </div>
                        </div>
                    </div>
                `;
            });
    }

    // Search functionality
    document.getElementById('proposalSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const proposalCards = document.querySelectorAll('.proposal-card');
        
        proposalCards.forEach(card => {
            const text = card.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    /* Custom Variables */
    :root {
        --primary-light: rgba(61, 100, 255, 0.1);
        --secondary-light: rgba(108, 117, 125, 0.1);
        --success-light: rgba(29, 191, 115, 0.1);
        --danger-light: rgba(220, 53, 69, 0.1);
        --warning-light: rgba(255, 193, 7, 0.1);
        --info-light: rgba(23, 162, 184, 0.1);
    }
    
    /* Proposal Card Styles */
    .proposal-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .proposal-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }
    
    .proposal-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
    }
    
    .proposal-excerpt {
        line-height: 1.7;
        color: #555;
    }
    
    /* Contractor Info Styles */
    .contractor-info {
        min-width: 250px;
        position: relative;
    }
    
    .contractor-info .avatar img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    /* Badge Styles */
    .badge.bg-primary-light {
        background-color: var(--primary-light);
        color: var(--primary);
    }
    
    .badge.bg-secondary-light {
        background-color: var(--secondary-light);
        color: var(--secondary);
    }
    
    .badge.bg-success-light {
        background-color: var(--success-light);
        color: var(--success);
    }
    
    .badge.bg-danger-light {
        background-color: var(--danger-light);
        color: var(--danger);
    }
    
    .badge.bg-warning-light {
        background-color: var(--warning-light);
        color: var(--warning);
    }
    
    .badge.bg-info-light {
        background-color: var(--info-light);
        color: var(--info);
    }
    
    /* Empty State Styles */
    .empty-state {
        padding: 3rem 2rem;
    }
    
    .empty-state-icon {
        opacity: 0.3;
    }
    
    .empty-state-title {
        font-size: 1.75rem;
    }
    
    .empty-state-text {
        max-width: 500px;
        margin: 0 auto 1.5rem;
        font-size: 1.1rem;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .proposal-details {
            margin-top: 1.5rem;
            border-top: 1px solid #eee;
            padding-top: 1.5rem;
        }
    }
    
    @media (max-width: 768px) {
        .proposal-actions {
            width: 100%;
            margin-top: 1rem;
        }
        
        .proposal-actions .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .empty-state {
            padding: 2rem 1rem;
        }
        
        .empty-state-title {
            font-size: 1.5rem;
        }
    }
    
    /* Custom rounded corners */
    .rounded-4 {
        border-radius: 0.75rem !important;
    }
    
    /* Progress bar */
    .progress {
        background-color: #f1f3f5;
    }
</style>
@endpush