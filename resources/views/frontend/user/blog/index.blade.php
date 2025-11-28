@extends('frontend.layout.user-app')

@section('title', 'My Blog Posts')

@section('content')
<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-3 mb-md-0">
                <h1 class="page-title fw-bold mb-1">My Blog Posts</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Blog Posts</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-3 d-none d-md-block">
                    <div class="stats-badge bg-primary-light text-primary rounded-pill px-3 py-2">
                        <span class="fw-bold">{{ $posts->total() }}</span> Total Posts
                    </div>
                </div>
                <a href="{{ route('user.blog.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Create New Post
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
                            <a class="nav-link @if(request('status') === null) active @endif" href="{{ route('user.blog.index') }}">All</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'draft') active @endif" href="{{ route('user.blog.index', ['status' => 'draft']) }}">Drafts</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'published') active @endif" href="{{ route('user.blog.index', ['status' => 'published']) }}">Published</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'pending') active @endif" href="{{ route('user.blog.index', ['status' => 'pending']) }}">Pending Approval</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'rejected') active @endif" href="{{ route('user.blog.index', ['status' => 'rejected']) }}">Rejected</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search posts..." id="postSearch">
                        <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts List -->
    <div class="posts-list">
        @forelse($posts as $post)
        <div class="card border-0 shadow-sm mb-4 rounded-4 post-card post-{{ $post->status }}">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row">
                    <!-- Post Image -->
                    <div class="flex-shrink-0 me-4 mb-3 mb-md-0">
                        <img src="{{ asset('public/storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="rounded-3" width="120">
                    </div>
                    
                    <!-- Post Details -->
                    <div class="flex-grow-1 me-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h4 class="mb-1">{{ $post->title }}</h4>
                                <div class="d-flex flex-wrap align-items-center mb-2">
                                    <span class="badge rounded-pill bg-{{ $post->status === 'published' ? 'primary' : 'secondary' }} me-2 mb-1">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                    @if($post->is_approved)
                                    <span class="badge rounded-pill bg-success me-2 mb-1">Approved</span>
                                    @elseif($post->rejection_reason)
                                    <span class="badge rounded-pill bg-danger me-2 mb-1">Rejected</span>
                                    @elseif($post->status === 'published')
                                    <span class="badge rounded-pill bg-warning me-2 mb-1">Pending Approval</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-end d-none d-md-block">
                                <h6 class="text-muted mb-0">
                                    {{ $post->created_at->format('M d, Y') }}
                                </h6>
                                <small class="text-muted">Created</small>
                            </div>
                        </div>
                        
                        <p class="mb-3">{{ $post->excerpt }}</p>
                        
                        @if($post->category)
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-folder text-muted me-2"></i>
                            <div>
                                <small class="text-muted">Category</small>
                                <div>{{ $post->category->name }}</div>
                            </div>
                        </div>
                        @endif
                        
                        @if($post->rejection_reason)
                        <div class="alert alert-danger mb-0">
                            <small class="text-muted">Rejection Reason:</small>
                            <p class="mb-0">{{ $post->rejection_reason }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex-shrink-0 text-end" style="min-width: 150px;">
                        <div class="d-flex flex-column h-100">
                            <div class="mb-3 d-md-none">
                                <h6 class="text-muted mb-0">
                                    {{ $post->created_at->format('M d, Y') }}
                                </h6>
                                <small class="text-muted">Created</small>
                            </div>
                            
                            <div class="mt-auto">
                                <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-2 w-100">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                                
                                @if(!$post->is_approved)
                                <a href="{{ route('user.blog.edit', $post->id) }}" class="btn btn-sm btn-outline-secondary mb-2 w-100">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>
                                @endif
                                
                                <form action="{{ route('user.blog.destroy', $post->id) }}" method="POST" class="mb-0">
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
                <i class="fas fa-blog fa-4x text-muted opacity-25"></i>
            </div>
            <h3 class="empty-state-title fw-bold mb-3">No Blog Posts Found</h3>
            <p class="empty-state-text text-muted mb-4">
                @if(request('status'))
                    You don't have any {{ request('status') }} posts.
                @else
                    You haven't created any blog posts yet.
                @endif
            </p>
            <a href="{{ route('user.blog.create') }}" class="btn btn-primary px-4">
                <i class="fas fa-plus me-2"></i>Create Your First Post
            </a>
        </div>
        @endforelse
    </div>

    @if($posts->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $posts->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    // Search functionality
    document.getElementById('postSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const postCards = document.querySelectorAll('.post-card');
        
        postCards.forEach(card => {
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
    .post-card {
        transition: all 0.3s ease;
    }
    
    .post-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }
    
    .post-published {
        border-left: 4px solid var(--primary);
    }
    
    .post-draft {
        border-left: 4px solid var(--secondary);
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