@extends('layouts.app')

@section('title', 'Projects Management')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Projects Management</h1>
            <p class="welcome-message">Manage all completed and ongoing projects</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Projects</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">All Projects</h3>
                <div class="header-actions">
                    <div class="search-box">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" placeholder="Search projects..." id="projectSearch" class="search-input">
                    </div>
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Add New Project
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="luxury-table">
                        <thead>
                            <tr>
                                <th>Project</th>
                                <th>Slug</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Featured</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($projects as $project)
                            <tr>
                                <td>
                                    <div class="project-info">
                                        <div class="project-name">{{ $project->title }}</div>
                                        <small class="text-muted">{{ $project->slug }}</small>
                                    </div>
                                </td>
                                <td>
                                    {{ $project->slug ?? 'N/A' }}
                                </td>
                                <td>
                                    {{ $project->location ?? 'N/A' }}
                                </td>
                                <td>
                                    <span class="status-badge status-{{ str_replace('_', '-', $project->status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $project->is_featured ? 'featured' : 'not-featured' }}">
                                        {{ $project->is_featured ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td>
                                    {{ $project->completion_date ? \Carbon\Carbon::parse($project->completion_date)->format('M d, Y') : 'N/A' }}
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('projects.show', $project->slug) }}" target="_blank" class="action-btn view-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.projects.edit', $project->id) }}" class="action-btn edit-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.projects.toggle-featured', $project->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="action-btn featured-btn" title="{{ $project->is_featured ? 'Unfeature' : 'Feature' }}">
                                                <i class="fas {{ $project->is_featured ? 'fa-star' : 'fa-star-o' }}"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this project?')">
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
                                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                        <h4>No Projects Found</h4>
                                        <p class="text-muted">Get started by creating your first project.</p>
                                        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i> Create Project
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($projects->hasPages())
                <div class="pagination-container mt-4">
                    {{ $projects->links() }}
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

.project-info {
    display: flex;
    flex-direction: column;
}

.project-name {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.25rem;
}

.text-muted {
    color: #64748b !important;
    font-size: 0.875rem;
}

.status-badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
}

.status-completed {
    background: rgba(34, 197, 94, 0.1);
    color: #16a34a;
}

.status-in-progress {
    background: rgba(249, 115, 22, 0.1);
    color: #f97316;
}

.status-upcoming {
    background: rgba(59, 130, 246, 0.1);
    color: #3b82f6;
}

.status-featured {
    background: rgba(234, 179, 8, 0.1);
    color: #ca8a04;
}

.status-not-featured {
    background: rgba(100, 116, 139, 0.1);
    color: #64748b;
}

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

.delete-btn {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.delete-btn:hover {
    background: rgba(239, 68, 68, 0.2);
}

.empty-state {
    text-align: center;
    padding: 2rem;
}

.empty-state h4 {
    color: #64748b;
    margin: 1rem 0 0.5rem 0;
}

.pagination-container {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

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
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('projectSearch');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim().toLowerCase();
                const rows = document.querySelectorAll('.luxury-table tbody tr');
                
                rows.forEach(row => {
                    const projectName = row.querySelector('.project-name').textContent.toLowerCase();
                    const projectSlug = row.querySelector('.text-muted').textContent.toLowerCase();
                    const location = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    
                    if (projectName.includes(searchTerm) || projectSlug.includes(searchTerm) || location.includes(searchTerm)) {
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