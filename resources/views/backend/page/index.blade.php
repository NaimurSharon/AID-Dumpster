@extends('layouts.app')

@section('title', 'Manage Pages')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header px-4">
        <div class="header-content">
            <h1 class="page-title" style="font-family: 'Nunito Sans', sans-serif;">Manage Pages</h1>
            <p class="welcome-message pb-2">View and manage all website pages</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pages</li>
            </ol>
        </nav>
    </div>

    <div class="main-content px-4">
        <div class="luxury-card">
            <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <h3 class="mb-3 mb-md-0 card-title-text" style="font-family: 'Nunito Sans', sans-serif;">All Pages</h3>
                <div class="d-flex flex-column flex-md-row gap-3 w-100 w-md-auto">
                    <div class="search-box w-75">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" placeholder="Search pages..." id="pageSearch" class="search-input w-100">
                    </div>
                    <a href="{{ route('admin.page.create') }}" class="btn btn-primary add-page-btn">
                        <i class="fas fa-plus me-2"></i> Create New
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="luxury-table w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="th-title">Title</th>
                                <th class="th-type">Type</th>
                                <th class="th-slug">Slug</th>
                                <th class="th-date">Created</th>
                                <th class="th-actions">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- About Us Page -->
                            <tr class="page-row">
                                <td class="td-title" data-label="Title">
                                    <div class="page-info">
                                        <div class="icon-placeholder">
                                            <i class="fas fa-info-circle"></i>
                                        </div>
                                        <div class="page-details">
                                            <strong class="page-name">About Us</strong>
                                            <small class="text-muted page-updated">System Page</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="td-type" data-label="Type">
                                    <span class="type-badge">about</span>
                                </td>
                                <td class="td-slug" data-label="Slug">
                                    <code class="slug-code">about</code>
                                </td>
                                <td class="td-date" data-label="Created">
                                    System Page
                                </td>
                                <td class="td-actions" data-label="Actions">
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.about.edit') }}" class="action-btn edit-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Home Page -->
                            @foreach($pages->where('type', 'home')->sortByDesc('created_at') as $page)
                                <tr class="page-row">
                                    <td class="td-title" data-label="Title">
                                        <div class="page-info">
                                            <div class="icon-placeholder">
                                                <i class="fas fa-home"></i>
                                            </div>
                                            <div class="page-details">
                                                <strong class="page-name">Home Page</strong>
                                                <small class="text-muted page-updated">Updated: {{ $page->updated_at->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="td-type" data-label="Type">
                                        <span class="type-badge">home</span>
                                    </td>
                                    <td class="td-slug" data-label="Slug">
                                        <code class="slug-code">home</code>
                                    </td>
                                    <td class="td-date" data-label="Created">
                                        {{ $page->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="td-actions" data-label="Actions">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.home-page.edit', $page->id) }}" class="action-btn edit-btn" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            <!-- Service Pages -->
                            @foreach($pages->where('type', 'service')->sortByDesc('created_at') as $page)
                                <tr class="page-row">
                                    <td class="td-title" data-label="Title">
                                        <div class="page-info">
                                            <div class="icon-placeholder">
                                                <i class="fas fa-concierge-bell"></i>
                                            </div>
                                            <div class="page-details">
                                                <strong class="page-name">Services</strong>
                                                <small class="text-muted page-updated">Updated: {{ $page->updated_at->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="td-type" data-label="Type">
                                        <span class="type-badge">service</span>
                                    </td>
                                    <td class="td-slug" data-label="Slug">
                                        <code class="slug-code">{{ $page->slug }}</code>
                                    </td>
                                    <td class="td-date" data-label="Created">
                                        {{ $page->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="td-actions" data-label="Actions">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.page.edit', $page->id) }}" class="action-btn edit-btn" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            
                            <!-- About Us Page -->
                            <!--<tr class="page-row">-->
                            <!--    <td class="td-title" data-label="Title">-->
                            <!--        <div class="page-info">-->
                            <!--            <div class="icon-placeholder">-->
                            <!--                <i class="fas fa-info-circle"></i>-->
                            <!--            </div>-->
                            <!--            <div class="page-details">-->
                            <!--                <strong class="page-name">Gallery Page</strong>-->
                            <!--                <small class="text-muted page-updated">System Page</small>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </td>-->
                            <!--    <td class="td-type" data-label="Type">-->
                            <!--        <span class="type-badge">Gallery</span>-->
                            <!--    </td>-->
                            <!--    <td class="td-slug" data-label="Slug">-->
                            <!--        <code class="slug-code">Gallery</code>-->
                            <!--    </td>-->
                            <!--    <td class="td-date" data-label="Created">-->
                            <!--        System Page-->
                            <!--    </td>-->
                            <!--    <td class="td-actions" data-label="Actions">-->
                            <!--        <div class="action-buttons">-->
                            <!--            <a href="{{ route('admin.gallery.edit') }}" class="action-btn edit-btn" title="Edit">-->
                            <!--                <i class="fas fa-edit"></i>-->
                            <!--            </a>-->
                            <!--        </div>-->
                            <!--    </td>-->
                            <!--</tr>-->
                            
                            <!-- Project Pages -->
                            @foreach($pages->where('type', 'project')->sortByDesc('created_at') as $page)
                                <tr class="page-row">
                                    <td class="td-title" data-label="Title">
                                        <div class="page-info">
                                            <div class="icon-placeholder">
                                                <i class="fas fa-blog"></i>
                                            </div>
                                            <div class="page-details">
                                                <strong class="page-name">Project Page</strong>
                                                <small class="text-muted page-updated">Updated: {{ $page->updated_at->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="td-type" data-label="Type">
                                        <span class="type-badge">Project</span>
                                    </td>
                                    <td class="td-slug" data-label="Slug">
                                        <code class="slug-code">{{ $page->slug }}</code>
                                    </td>
                                    <td class="td-date" data-label="Created">
                                        {{ $page->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="td-actions" data-label="Actions">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.page.edit', $page->id) }}" class="action-btn edit-btn" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            <!-- Blog Pages -->
                            @foreach($pages->where('type', 'blog')->sortByDesc('created_at') as $page)
                                <tr class="page-row">
                                    <td class="td-title" data-label="Title">
                                        <div class="page-info">
                                            <div class="icon-placeholder">
                                                <i class="fas fa-blog"></i>
                                            </div>
                                            <div class="page-details">
                                                <strong class="page-name">Blog</strong>
                                                <small class="text-muted page-updated">Updated: {{ $page->updated_at->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="td-type" data-label="Type">
                                        <span class="type-badge">blog</span>
                                    </td>
                                    <td class="td-slug" data-label="Slug">
                                        <code class="slug-code">{{ $page->slug }}</code>
                                    </td>
                                    <td class="td-date" data-label="Created">
                                        {{ $page->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="td-actions" data-label="Actions">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.page.edit', $page->id) }}" class="action-btn edit-btn" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            
                            @foreach($pages->where('type', 'contact-us')->sortByDesc('created_at') as $page)
                                <tr class="page-row">
                                    <td class="td-title" data-label="Title">
                                        <div class="page-info">
                                            <div class="icon-placeholder">
                                                <i class="fas fa-blog"></i>
                                            </div>
                                            <div class="page-details">
                                                <strong class="page-name">Contact Page</strong>
                                                <small class="text-muted page-updated">Updated: {{ $page->updated_at->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="td-type" data-label="Type">
                                        <span class="type-badge">Contact</span>
                                    </td>
                                    <td class="td-slug" data-label="Slug">
                                        <code class="slug-code">{{ $page->slug }}</code>
                                    </td>
                                    <td class="td-date" data-label="Created">
                                        {{ $page->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="td-actions" data-label="Actions">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.page.edit', $page->id) }}" class="action-btn edit-btn" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach

                            <!-- Other Pages -->
                            @foreach($pages->whereNotIn('type', ['home', 'service', 'blog', 'about','project','contact-us'])->sortByDesc('created_at') as $page)
                                <tr class="page-row">
                                    <td class="td-title" data-label="Title">
                                        <div class="page-info">
                                            <div class="icon-placeholder">
                                                <i class="fas fa-file-alt"></i>
                                            </div>
                                            <div class="page-details">
                                                <strong class="page-name">{{ $page->title }}</strong>
                                                <small class="text-muted page-updated">Updated: {{ $page->updated_at->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="td-type" data-label="Type">
                                        <span class="type-badge">{{ $page->type }}</span>
                                    </td>
                                    <td class="td-slug" data-label="Slug">
                                        <code class="slug-code">{{ $page->slug }}</code>
                                    </td>
                                    <td class="td-date" data-label="Created">
                                        {{ $page->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="td-actions" data-label="Actions">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.page.edit', $page->id) }}" class="action-btn edit-btn" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.page.destroy', $page->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this page?')">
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

                <div class="luxury-pagination-container">
                    <div class="pagination-info">
                        Showing {{ $pages->firstItem() }} to {{ $pages->lastItem() }} of {{ $pages->total() }} pages
                    </div>
                    
                    <div class="pagination-controls">
                        <ul class="pagination">
                            {{-- Previous Page Link --}}
                            @if ($pages->onFirstPage())
                                <li class="page-item disabled" aria-disabled="true">
                                    <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $pages->previousPageUrl() }}" rel="prev">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                </li>
                            @endif
                
                            {{-- Pagination Elements --}}
                            @foreach ($pages->getUrlRange(1, $pages->lastPage()) as $page => $url)
                                @if ($page == $pages->currentPage())
                                    <li class="page-item active" aria-current="page">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
                
                            {{-- Next Page Link --}}
                            @if ($pages->hasMorePages())
                                <li class="page-item">
                                    <a class="page-link" href="{{ $pages->nextPageUrl() }}" rel="next">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            @else
                                <li class="page-item disabled" aria-disabled="true">
                                    <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('styles')
<style>
.dashboard-container {
    padding: 1.5rem 1rem;
    min-height: 100vh;
    transition: margin-left 0.3s;
    font-family: 'Nunito Sans', sans-serif;
}

.dashboard-header {
    margin-bottom: 1.5rem;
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
    padding: 1.25rem 1.5rem;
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

.add-page-btn {
    background-color: #b6a08a;
    border-color: #b6a08a;
    color: #FFFFFF;
    transition: background-color 0.3s ease, border-color 0.3s ease;
    font-size: 0.9rem;
    padding: 0.6rem 1.2rem;
    border-radius: 50px;
}

.add-page-btn:hover {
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

.page-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.icon-placeholder {
    display: inline-flex;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: rgba(182, 160, 138, 0.1);
    color: #b6a08a;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    line-height: 1;
    flex-shrink: 0;
}

.page-details {
    display: flex;
    flex-direction: column;
}

.page-name {
    font-weight: 600;
    color: #323232;
    line-height: 1.2;
}

.page-updated {
    font-size: 0.8rem;
    color: #777;
}

.type-badge {
    display: inline-block;
    padding: 0.3rem 0.6rem;
    border-radius: 50px;
    background-color: rgba(182, 160, 138, 0.1);
    color: #b6a08a;
    font-size: 0.75rem;
    font-weight: 500;
}

.slug-code {
    background-color: rgba(182, 160, 138, 0.05);
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-family: monospace;
    font-size: 0.85rem;
    color: #555;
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
    border: none;
    cursor: pointer;
}

.edit-btn {
    background-color: rgba(255, 193, 7, 0.15);
    color: #ffc107;
}

.delete-btn {
    background-color: rgba(220, 53, 69, 0.15);
    color: #dc3545;
}

.action-btn:hover {
    transform: translateY(-2px);
}

.luxury-pagination-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
    margin-top: 2rem;
    font-family: 'Nunito Sans', sans-serif;
}

.pagination-info {
    color: #b6a08a;
    font-size: 0.9rem;
}

.pagination-controls {
    display: flex;
    justify-content: center;
}

.pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 0.5rem;
}

.page-item .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 50%;
    background-color: transparent;
    border: 1px solid #e8e5de;
    color: #b6a08a;
    text-decoration: none;
    transition: all 0.3s ease;
}

.page-item .page-link:hover {
    background-color: rgba(182, 160, 138, 0.1);
    border-color: #b6a08a;
}

.page-item.active .page-link {
    background-color: #b6a08a;
    border-color: #b6a08a;
    color: white;
}

.page-item.disabled .page-link {
    color: #e8e5de;
    cursor: not-allowed;
}

.page-link i {
    font-size: 0.8rem;
}

@media (max-width: 768px) {
    .luxury-pagination-container {
        flex-direction: column;
    }
    
    .pagination {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .page-link {
        width: 2.2rem;
        height: 2.2rem;
    }
}

.alert {
    padding: 0.75rem 1.25rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: 0.25rem;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

@media (max-width: 992px) {
    .dashboard-container {
        margin-left: 0;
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

    .luxury-table td .page-info,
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
    }

    .search-box {
        width: 100%;
        margin-bottom: 1rem;
    }

    .add-page-btn {
        width: 100%;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('pageSearch');
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm.length > 0) {
                    window.location.href = "{{ route('admin.page.index') }}?search=" + encodeURIComponent(searchTerm);
                } else {
                    window.location.href = "{{ route('admin.page.index') }}";
                }
            }
        });
    }

    // Responsive table adjustments
    const tableCells = document.querySelectorAll('.luxury-table td');
    const headers = ['ID', 'Title', 'Type', 'Slug', 'Created', 'Actions'];

    tableCells.forEach((cell, index) => {
        const headerIndex = index % headers.length;
        cell.setAttribute('data-label', headers[headerIndex]);
    });
});
</script>
@endpush