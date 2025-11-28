@extends('layouts.app')

@section('title', 'Blogs Management')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content mb-3">
            <h1 class="page-title px-3">Blog Posts</h1>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Blogs</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <!-- Search Box -->
            <form method="GET" action="{{ route('admin.blogs.index') }}">
                
                    <div class="card-header py-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">  
                        <div class="d-flex flex-column flex-md-row gap-3 w-100 w-md-auto">
                            <div class="search-box w-100">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" placeholder="Search articles..." id="blogSearch" class="search-input w-100">
                            </div>
                            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary add-blog-btn">
                                <i class="fas fa-plus me-2"></i> New Article
                            </a>
                        </div>
                    </div>
                
                <div class='filter-container'>
                    <!-- Status Filter -->
                    <div class="col-12 col-sm-6 col-md-2">
                        <label for="statusFilter" class="form-label small text-muted mb-1">Status</label>
                        <select name="status" id="statusFilter" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
        
                    <!-- Language Filter -->
                    <div class="col-12 col-sm-6 col-md-2">
                        <label for="languageFilter" class="form-label small text-muted mb-1">Language</label>
                        <select name="language" id="languageFilter" class="form-select form-select-sm">
                            <option value="">All Languages</option>
                            <option value="en" {{ request('language') == 'en' ? 'selected' : '' }}>English</option>
                            <option value="esp" {{ request('language') == 'esp' ? 'selected' : '' }}>Spanish</option>
                        </select>
                    </div>
        
                    <!-- Date Range -->
                    <div class="col-12 col-md-3">
                        <label class="form-label small text-muted mb-1">Date Range</label>
                        <div class="input-group input-group-sm">
                            <input type="date" name="date_from" value="{{ request('date_from') }}" 
                                   class="form-control" placeholder="From">
                            <span class="input-group-text">to</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" 
                                   class="form-control" placeholder="To">
                        </div>
                    </div>
        
                    <!-- Sort Options -->
                    <div class="col-12 col-sm-6 col-md-2">
                        <label for="sortFilter" class="form-label small text-muted mb-1">Sort By</label>
                        <select name="sort" id="sortFilter" class="form-select form-select-sm">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest First</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                            <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Title A-Z</option>
                            <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Title Z-A</option>
                        </select>
                    </div>
        
                    <!-- Action Buttons - Will be moved to bottom in mobile -->
                    <div class="col-12 col-sm-6 col-md-3 d-none d-md-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-sm me-2">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-undo me-1"></i> Reset
                        </a>
                    </div>
                </div>
        
                <!-- Mobile Buttons - Only visible on mobile -->
                <div class="row mt-3 d-md-none p-3">
                    <div class="col-12">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                                <i class="fas fa-filter me-1"></i> Apply
                            </button>
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary btn-sm flex-grow-1">
                                <i class="fas fa-undo me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="luxury-table w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="th-article">Article</th>
                                <th class="th-author">Author</th>
                                <th class="th-category">Category</th>
                                <th class="th-status">Status</th>
                                <th class="th-date">Published</th>
                                <th class="th-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($blogs as $blog)
                            <tr class="blog-row">
                                <td class="td-article" data-label="Article">
                                    <div class="article-info">
                                        
                                        <div class="article-details">
                                            <strong class="article-title">{{ Str::limit($blog->title, 50) }}</strong>
                                            <div class="article-meta">
                                                <span class="language-badge">{{ strtoupper($blog->language) }}</span>
                                                <span class="views-count"><i class="fas fa-eye me-1"></i> {{ number_format($blog->views ?? 0) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="td-author" data-label="Author">
                                    <div class="author-info">
                                        <div class="author-name">{{ $blog->author->name ?? 'Unknown' }}</div>
                                        <div class="author-role">Content Writer</div>
                                    </div>
                                </td>
                                <td class="td-category" data-label="Category">
                                    <span class="category-badge">{{ $blog->category ? $blog->category->name : 'Uncategorized' }}</span>
                                </td>
                                <td class="td-status" data-label="Status">
                                    <span class="status-badge status-{{ $blog->status }}">
                                        {{ ucfirst($blog->status) }}
                                    </span>
                                </td>
                                <td class="td-date" data-label="Published">
                                    {{ $blog->published_at ? $blog->published_at->format('M d, Y') : '¡ª' }}
                                </td>
                                <td class="td-actions" data-label="Actions">
                                    <div class="action-buttons">
                                        <a href="{{ $blog->language == 'esp' ? route('esp.blog.show', $blog->slug) : route('blog.show', $blog->slug) }}" class="action-btn view-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="action-btn edit-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination-container mt-4">
                    <nav role="navigation" aria-label="Pagination Navigation" class="luxury-pagination">
                        <div class="pagination-info">
                            <p class="text-sm text-gray-600">
                                Showing <span class="font-medium text-gold">{{ $blogs->firstItem() }}</span> to 
                                <span class="font-medium text-gold">{{ $blogs->lastItem() }}</span> of 
                                <span class="font-medium text-gold">{{ $blogs->total() }}</span> articles
                            </p>
                        </div>
                
                        <div class="pagination-controls">
                            <ul class="pagination-list">
                                <!-- Previous Page Link -->
                                @if ($blogs->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a href="{{ $blogs->previousPageUrl() }}" class="page-link" rel="prev">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif
                
                                <!-- Pagination Elements -->
                                @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                                    @if ($page == $blogs->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach
                
                                <!-- Next Page Link -->
                                @if ($blogs->hasMorePages())
                                    <li class="page-item">
                                        <a href="{{ $blogs->nextPageUrl() }}" class="page-link" rel="next">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-right"></i>
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>

.dashboard-container {
    padding: 0 1rem;
    min-height: 100vh;
    transition: margin-left 0.3s;
    font-family: 'Nunito Sans', sans-serif;
}

.main-content{
    padding:0 1.5rem;
}

.dashboard-header {
    margin-bottom: 1.5rem;
    padding: 0 1.5rem;
}

.page-title {
    
    font-size: 1.75rem;
    color: #323232;
    margin: 0;
    font-weight: 700;
}

.welcome-message {
    color: #b6a08a;
    margin: 0.5rem 0 0;
    font-size: 0.9rem;
    font-weight: 400;
}

.luxury-breadcrumb {
    background-color: #FFFFFF;
    padding: 0.6rem 1.2rem;
    border-radius: 50px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    font-size: 0.85rem;
}

.breadcrumb {
    margin: 0;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    list-style: none;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    padding: 0 0.6rem;
    color: #b6a08a;
}

.breadcrumb-item a {
    color: #777;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: #555;
}

.breadcrumb-item.active {
    color: #323232;
}

.luxury-card {
    background-color: #FFFFFF;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    margin-bottom: 1.5rem;
    border: 1px solid rgba(182, 160, 138, 0.15);
}

.card-header {
    padding: 1.25rem 1rem;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
}

.card-title-text {
    font-family: 'Nunito Sans', sans-serif;
    font-size: 1.25rem;
    color: #323232;
    margin: 0;
    font-weight: 600;
}

.search-box {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 47%;
    transform: translateY(-50%);
    color: #b6a08a;
    font-size: 0.9rem;
}

.search-input {
    padding-left: 2.5rem;
    border: 1px solid #e8e5de;
    border-radius: 50px;
    height: 38px;
    min-width: 200px;
    transition: border-color 0.3s ease;
    font-size: 0.9rem;
}

.search-input:focus {
    border-color: #b6a08a;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(182, 160, 138, 0.25);
}

/* Filters Container */
.filters-container {
    background-color: #f8f9fa;
    padding: 1.25rem;
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.1);
}

/* Form Labels */
.form-label {
    font-weight: 500;
    color: #6c757d;
    margin-bottom: 0.25rem;
}

/* Input Group Text */
.input-group-text {
    background-color: #e9ecef;
    color: #495057;
    font-size: 0.875rem;
}

/* Button Hover Effects */
.btn-primary:hover {
    background-color: #0b5ed7;
    border-color: #0a58ca;
}

.btn-outline-secondary:hover {
    background-color: #f8f9fa;
}
.filter-container{
    display:flex;
    gap:0.5rem;
    padding:0 2rem;
    justify-content:center;
}

/* Mobile specific adjustments */
@media (max-width: 767.98px) {
    .filters-container {
        padding: 1rem;
    }
    
    .filters-container .col-12:not(:last-child) {
        margin-bottom: 0.75rem;
    }
    
    .mobile-buttons {
        margin-top: 1rem;
    }
    .filter-container{
        flex-direction:column;
    }
}
/*end*/
.add-provider-btn {
    background-color: #b6a08a;
    border-color: #b6a08a;
    color: #FFFFFF;
    transition: background-color 0.3s ease, border-color 0.3s ease;
    font-size: 0.9rem;
    padding: 0.6rem 1.2rem;
    border-radius: 50px;
}

.add-provider-btn:hover {
    background-color: #9c8a75;
    border-color: #9c8a75;
}

.luxury-table {
    width: 100%;
    border-collapse: collapse;
}

.luxury-table thead th {
    font-weight: 600;
    color: #b6a08a;
    text-align: left;
    padding: 1rem;
    border-bottom: 1px solid rgba(182, 160, 138, 0.2);
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.7px;
}

.luxury-table tbody td {
    padding: 1rem;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
    color: #323232;
    vertical-align: middle;
    font-size: 0.9rem;
}

.luxury-table tbody tr:last-child td {
    border-bottom: none;
}

.luxury-table tbody tr:hover {
    background-color: rgba(182, 160, 138, 0.03);
}

.provider-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.provider-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

.avatar-placeholder {
    display: inline-flex;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #b6a08a;
    color: white;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1rem;
    line-height: 1;
    flex-shrink: 0;
}

.provider-details {
    display: flex;
    flex-direction: column;
}

.provider-name {
    font-weight: 600;
    color: #323232;
    line-height: 1.2;
}

.provider-joined {
    font-size: 0.8rem;
    color: #777;
}

.provider-email, .provider-phone {
    font-size: 0.85rem;
    color: #555;
    line-height: 1.4;
}

.interests-container {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.interest-badge {
    background-color: #e8e5de;
    color: #323232;
    padding: 0.3rem 0.6rem;
    border-radius: 12px;
    font-size: 0.75rem;
    white-space: nowrap;
}

.interest-more {
    font-size: 0.75rem;
    color: #b6a08a;
    margin-left: 0.3rem;
}

.status-badge {
    display: inline-block;
    padding: 0.3rem 0.6rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-approved {
    background-color: rgba(40, 167, 69, 0.15);
    color: #28a745;
}

.status-pending {
    background-color: rgba(255, 193, 7, 0.15);
    color: #ffc107;
}

.status-rejected {
    background-color: rgba(220, 53, 69, 0.15);
    color: #dc3545;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out, transform 0.2s ease-in-out;
    font-size: 0.8rem;
}

.view-btn {
    background-color: rgba(13, 110, 253, 0.15);
    color: #0d6efd;
}

.edit-btn {
    background-color: rgba(255, 193, 7, 0.15);
    color: #ffc107;
}

.delete-btn {
    background-color: rgba(220, 53, 69, 0.15);
    color: #dc3545;
    border: none;
}

.action-btn:hover {
    transform: translateY(-2px);
}
/* Luxury Pagination Styles */
.luxury-pagination {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}

.pagination-info {
    font-family: 'Nunito Sans', sans-serif;
    color: #b6a08a;
    font-size: 0.85rem;
}

.text-gold {
    color: #b6a08a;
}
.add-blog-btn{
    width:25%;
}

.pagination-controls {
    display: flex;
    justify-content: center;
}

.pagination-list {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 0.5rem;
}

.page-item {
    margin: 0;
}

.page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 50%;
    background-color: transparent;
    border: 1px solid #e8e5de;
    color: #b6a08a;
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.page-link:hover {
    background-color: rgba(182, 160, 138, 0.1);
    border-color: #b6a08a;
    transform: translateY(-1px);
}

.page-item.active .page-link {
    background-color: #b6a08a;
    border-color: #b6a08a;
    color: white;
    box-shadow: 0 2px 8px rgba(182, 160, 138, 0.3);
}

.page-item.disabled .page-link {
    color: #e8e5de;
    cursor: not-allowed;
    opacity: 0.6;
}

.page-link i {
    font-size: 0.8rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .main-content{
        padding:0;
    }
    .luxury-pagination {
        flex-direction: column;
        gap: 1rem;
    }
    
    .pagination-list {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .page-link {
        width: 2.2rem;
        height: 2.2rem;
        font-size: 0.8rem;
    }
}
@media (max-width: 992px) {
    .dashboard-container {
        margin: 0;
        padding:0;
    }
    

    .luxury-table thead {
        display: none;
    }

    .luxury-table, .luxury-table tbody, .luxury-table tr, .luxury-table td {
        display: block;
        width: 100%;
    }

    .luxury-table tr {
        margin-bottom: 1rem;
        border: 1px solid rgba(182, 160, 138, 0.2);
        border-radius: 8px;
        overflow: hidden;
    }

    .luxury-table td {
        padding: 0.75rem;
        text-align: right;
        position: relative;
        border-bottom: 1px solid rgba(182, 160, 138, 0.1);
    }

    .luxury-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        font-weight: 600;
        color: #b6a08a;
        font-size: 0.8rem;
    }

    .luxury-table td .provider-info,
    .luxury-table td .interests-container,
    .luxury-table td .action-buttons {
        justify-content: flex-end;
    }

    .luxury-table td:last-child {
        border-bottom: none;
    }
}

@media (max-width: 768px) {
    .card-header {
        flex-direction: column;
        align-items: flex-start;
        padding:1rem;
    }
    .dashboard-header {
        margin-bottom: 1.5rem;
        padding: 0;
}

    .search-box {
        width: 100%;
        margin-bottom: 1rem;
    }

    .add-provider-btn {
        width: 100%;
    }
    .add-blog-btn{
        width:100%;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('blogSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm.length > 0) {
                    window.location.href = "{{ route('admin.blogs.index') }}?search=" + encodeURIComponent(searchTerm);
                } else {
                    window.location.href = "{{ route('admin.blogs.index') }}";
                }
            }
        });
    }

    // Responsive table adjustments
    const tableCells = document.querySelectorAll('.luxury-table td');
    const headers = ['Article', 'Author', 'Category', 'Status', 'Published', 'Actions'];

    tableCells.forEach((cell, index) => {
        const headerIndex = index % headers.length;
        cell.setAttribute('data-label', headers[headerIndex]);
    });
});
</script>
@endpush