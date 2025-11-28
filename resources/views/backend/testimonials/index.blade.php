@extends('layouts.app')

@section('title', 'Manage Testimonials')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Testimonials Management</h1>
            <p class="welcome-message">View and manage customer testimonials</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Testimonials</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon bg-primary">
                        <i class="fas fa-comment"></i>
                    </div>
                    <div class="stats-info">
                        <h3>{{ $testimonials->total() }}</h3>
                        <p>Total Testimonials</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon bg-success">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stats-info">
                        <h3>{{ \App\Models\Testimonial::featured()->count() }}</h3>
                        <p>Featured</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon bg-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stats-info">
                        <h3>{{ \App\Models\Testimonial::where('is_approved', false)->count() }}</h3>
                        <p>Pending Approval</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="stats-card">
                    <div class="stats-icon bg-info">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-info">
                        <h3>{{ \App\Models\Testimonial::approved()->count() }}</h3>
                        <p>Approved</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">All Testimonials</h3>
                <div class="header-actions">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" placeholder="Search testimonials..." id="testimonialSearch" class="search-input">
                    </div>
                    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Add New Testimonial
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="luxury-table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Rating</th>
                                <th>Content</th>
                                <th>Project Type</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($testimonials as $testimonial)
                            <tr>
                                <td>
                                    <div class="client-info">
                                        @if($testimonial->featured_image)
                                        <img src="{{ asset('public/storage/' . $testimonial->featured_image) }}" alt="{{ $testimonial->client_name }}" class="client-avatar">
                                        @else
                                        <div class="client-avatar-placeholder">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        @endif
                                        <div class="client-details">
                                            <div class="client-name">{{ $testimonial->client_name }}</div>
                                            @if($testimonial->client_company)
                                            <small class="text-muted">{{ $testimonial->client_company }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="rating">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td>
                                    <p class="testimonial-content">{{ Str::limit($testimonial->content, 80) }}</p>
                                </td>
                                <td>
                                    @if($testimonial->project_type)
                                    <span class="project-type-badge">{{ $testimonial->project_type }}</span>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="status-container">
                                        <span class="status-badge status-{{ $testimonial->is_featured ? 'featured' : 'not-featured' }}">
                                            {{ $testimonial->is_featured ? 'Featured' : 'Not Featured' }}
                                        </span>
                                        <span class="status-badge status-{{ $testimonial->is_approved ? 'approved' : 'pending' }}">
                                            {{ $testimonial->is_approved ? 'Approved' : 'Pending' }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $testimonial->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('testimonials.show', $testimonial) }}" target="_blank" class="action-btn view-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="action-btn edit-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.testimonials.toggle-featured', $testimonial) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="action-btn featured-btn" title="{{ $testimonial->is_featured ? 'Unfeature' : 'Feature' }}">
                                                <i class="fas {{ $testimonial->is_featured ? 'fa-star' : 'fa-star-o' }}"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.testimonials.toggle-approval', $testimonial) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="action-btn approval-btn" title="{{ $testimonial->is_approved ? 'Unapprove' : 'Approve' }}">
                                                <i class="fas {{ $testimonial->is_approved ? 'fa-check-circle' : 'fa-clock' }}"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this testimonial?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                                        <h4>No Testimonials Found</h4>
                                        <p class="text-muted">Get started by adding your first testimonial.</p>
                                        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i> Add Testimonial
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($testimonials->hasPages())
                <div class="pagination-container mt-4">
                    {{ $testimonials->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-container {
    padding: 1.5rem;
    min-height: 100vh;
    background-color: #f8fafc;
}

.dashboard-header {
    margin-bottom: 2rem;
}

.page-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.5rem 0;
}

.welcome-message {
    color: #64748b;
    margin: 0;
}

.luxury-breadcrumb {
    background-color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.breadcrumb {
    margin: 0;
    padding: 0;
    display: flex;
    list-style: none;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    padding: 0 0.5rem;
    color: #94a3b8;
}

.breadcrumb-item a {
    color: #64748b;
    text-decoration: none;
}

.breadcrumb-item.active {
    color: #1e293b;
}

/* Stats Cards */
.row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -0.75rem;
    margin-left: -0.75rem;
}

.col-xl-3, .col-md-6 {
    padding-right: 0.75rem;
    padding-left: 0.75rem;
    margin-bottom: 1.5rem;
}

.stats-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    gap: 1rem;
    height: 100%;
}

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.bg-primary { background: #4361ee; }
.bg-success { background: #10b981; }
.bg-warning { background: #f59e0b; }
.bg-info { background: #06b6d4; }

.stats-info h3 {
    margin: 0;
    font-size: 1.75rem;
    font-weight: 700;
    color: #1e293b;
}

.stats-info p {
    margin: 0;
    color: #64748b;
    font-size: 0.9rem;
}

/* Luxury Card */
.luxury-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.card-title-text {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.search-box {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #64748b;
}

.search-input {
    padding: 0.5rem 1rem 0.5rem 2.5rem;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    min-width: 250px;
}

.btn {
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary {
    background: #4361ee;
    color: white;
}

.btn-primary:hover {
    background: #3a56d4;
    transform: translateY(-1px);
}

.card-body {
    padding: 1.5rem;
}

.table-responsive {
    overflow-x: auto;
}

.luxury-table {
    width: 100%;
    border-collapse: collapse;
}

.luxury-table th {
    background: #f8fafc;
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #64748b;
    border-bottom: 1px solid #e2e8f0;
}

.luxury-table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

/* Client Info */
.client-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.client-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e2e8f0;
}

.client-avatar-placeholder {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94a3b8;
    border: 2px solid #e2e8f0;
}

.client-details {
    display: flex;
    flex-direction: column;
}

.client-name {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.25rem;
}

.text-muted {
    color: #64748b !important;
    font-size: 0.875rem;
}

/* Rating */
.rating {
    font-size: 0.9rem;
}

.text-warning {
    color: #f59e0b !important;
}

/* Testimonial Content */
.testimonial-content {
    margin: 0;
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Project Type Badge */
.project-type-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    background: rgba(139, 92, 246, 0.1);
    color: #8b5cf6;
}

/* Status */
.status-container {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.status-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
}

.status-featured {
    background: rgba(234, 179, 8, 0.1);
    color: #ca8a04;
}

.status-not-featured {
    background: rgba(100, 116, 139, 0.1);
    color: #64748b;
}

.status-approved {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
}

.status-pending {
    background: rgba(249, 115, 22, 0.1);
    color: #f97316;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.view-btn {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.view-btn:hover {
    background: rgba(59, 130, 246, 0.2);
}

.edit-btn {
    background: rgba(139, 92, 246, 0.1);
    color: #8b5cf6;
}

.edit-btn:hover {
    background: rgba(139, 92, 246, 0.2);
}

.featured-btn {
    background: rgba(234, 179, 8, 0.1);
    color: #ca8a04;
}

.featured-btn:hover {
    background: rgba(234, 179, 8, 0.2);
}

.approval-btn {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
}

.approval-btn:hover {
    background: rgba(34, 197, 94, 0.2);
}

.delete-btn {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.delete-btn:hover {
    background: rgba(239, 68, 68, 0.2);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 2rem;
}

.empty-state h4 {
    color: #64748b;
    margin: 1rem 0 0.5rem 0;
}

/* Pagination */
.pagination-container {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }
    
    .card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .header-actions {
        width: 100%;
        justify-content: space-between;
    }
    
    .search-input {
        min-width: 200px;
    }
    
    .luxury-table {
        display: block;
    }
    
    .luxury-table th,
    .luxury-table td {
        padding: 0.75rem;
    }
    
    .action-buttons {
        flex-wrap: wrap;
    }
    
    .stats-card {
        margin-bottom: 1rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('testimonialSearch');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim().toLowerCase();
                const rows = document.querySelectorAll('.luxury-table tbody tr');
                
                rows.forEach(row => {
                    const clientName = row.querySelector('.client-name').textContent.toLowerCase();
                    const clientCompany = row.querySelector('.client-details .text-muted')?.textContent.toLowerCase() || '';
                    const content = row.querySelector('.testimonial-content').textContent.toLowerCase();
                    const projectType = row.querySelector('.project-type-badge')?.textContent.toLowerCase() || '';
                    
                    if (clientName.includes(searchTerm) || clientCompany.includes(searchTerm) || 
                        content.includes(searchTerm) || projectType.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
        });
    }
});
</script>
@endsection