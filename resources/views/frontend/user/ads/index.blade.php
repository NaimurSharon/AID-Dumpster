@extends('frontend.layout.user-app')

@section('title', 'My Ads')

@section('content')
<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-3 mb-md-0">
                <h1 class="page-title fw-bold mb-1">My Ads</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Ads</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-3 d-none d-md-block">
                    <div class="stats-badge bg-primary-light text-primary rounded-pill px-3 py-2">
                        <span class="fw-bold">{{ $ads->total() }}</span> Total Ads
                    </div>
                </div>
                <a href="{{ route('user.ads.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Create New Ad
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="mb-2 mb-md-0">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === null) active @endif" href="{{ route('user.ads.index') }}">All</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'pending') active @endif" href="{{ route('user.ads.index', ['status' => 'pending']) }}">Pending</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'approved') active @endif" href="{{ route('user.ads.index', ['status' => 'approved']) }}">Approved</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'rejected') active @endif" href="{{ route('user.ads.index', ['status' => 'rejected']) }}">Rejected</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search ads..." id="adSearch">
                        <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ads List -->
    <div class="ads-list">
        @forelse($ads as $ad)
        <div class="card border-0 shadow-sm mb-4 rounded-4 ad-card ad-{{ $ad->status }}">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row">
                    <!-- Ad Image -->
                    <div class="flex-shrink-0 me-4 mb-3 mb-md-0">
                        <img src="{{ asset('public/storage/' . $ad->image) }}" alt="{{ $ad->title }}" class="rounded-3" width="120">
                    </div>
                    
                    <!-- Ad Details -->
                    <div class="flex-grow-1 me-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h4 class="mb-1">{{ $ad->title }}</h4>
                                <div class="d-flex flex-wrap align-items-center mb-2">
                                    <span class="badge rounded-pill bg-{{ $ad->status === 'approved' ? 'success' : ($ad->status === 'rejected' ? 'danger' : 'warning') }} me-2 mb-1">
                                        {{ ucfirst($ad->status) }}
                                    </span>
                                    @if($ad->is_featured)
                                    <span class="badge rounded-pill bg-primary me-2 mb-1">Featured</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-end d-none d-md-block">
                                <h6 class="text-muted mb-0">
                                    {{ $ad->start_date->format('M d, Y') }} - {{ $ad->end_date->format('M d, Y') }}
                                </h6>
                                <small class="text-muted">Duration</small>
                            </div>
                        </div>
                        
                        <p class="mb-3">{{ $ad->description }}</p>
                        
                        @if($ad->status === 'rejected' && $ad->rejection_reason)
                        <div class="alert alert-danger mb-0">
                            <small class="text-muted">Rejection Reason:</small>
                            <p class="mb-0">{{ $ad->rejection_reason }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex-shrink-0 text-end" style="min-width: 150px;">
                        <div class="d-flex flex-column h-100">
                            <div class="mb-3 d-md-none">
                                <h6 class="text-muted mb-0">
                                    {{ $ad->start_date->format('M d, Y') }} - {{ $ad->end_date->format('M d, Y') }}
                                </h6>
                                <small class="text-muted">Duration</small>
                            </div>
                            
                            <div class="mt-auto">
                                <a href="{{ $ad->target_url }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2 w-100">
                                    <i class="fas fa-external-link-alt me-1"></i> View Ad
                                </a>
                                
                                @if($ad->status !== 'approved')
                                <a href="{{ route('user.ads.edit', $ad->id) }}" class="btn btn-sm btn-outline-secondary mb-2 w-100">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                @endif
                                
                                <form action="{{ route('user.ads.destroy', $ad->id) }}" method="POST" class="mb-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state bg-white rounded-4 shadow-sm p-5 text-center">
            <div class="empty-state-icon mb-4">
                <i class="fas fa-ad fa-4x text-muted opacity-25"></i>
            </div>
            <h3 class="empty-state-title fw-bold mb-3">No Ads Found</h3>
            <p class="empty-state-text text-muted mb-4">
                @if(request('status'))
                    You don't have any {{ request('status') }} ads.
                @else
                    You haven't created any ads yet.
                @endif
            </p>
            <a href="{{ route('user.ads.create') }}" class="btn btn-primary px-4">
                <i class="fas fa-plus me-2"></i>Create Your First Ad
            </a>
        </div>
        @endforelse
    </div>

    @if($ads->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $ads->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Search functionality
    document.getElementById('adSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const adCards = document.querySelectorAll('.ad-card');
        
        adCards.forEach(card => {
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
    .ad-card {
        transition: all 0.3s ease;
    }
    
    .ad-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }
    
    .ad-pending {
        border-left: 4px solid var(--warning);
    }
    
    .ad-approved {
        border-left: 4px solid var(--success);
    }
    
    .ad-rejected {
        border-left: 4px solid var(--danger);
    }
    
    .badge-bg-primary-light {
        background-color: rgba(13, 110, 253, 0.1);
        color: var(--primary);
    }
    
    .stats-badge {
        font-size: 0.875rem;
    }
    
    .empty-state-icon {
        opacity: 0.3;
    }
</style>
@endpush