@extends('layouts.app')

@section('title', 'Admin Dashboard - AID Roofing CMS')

@section('content')
<div class="admin-dashboard">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Content Management Dashboard</h1>
            <p class="subtitle">Welcome back! Here's what's happening with your content today.</p>
            <div class="header-actions">
                <div class="last-updated">
                    <i class="fas fa-sync-alt"></i> Updated just now
                </div>
                <button class="refresh-btn">
                    <i class="fas fa-redo"></i> Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="metrics-grid">
        <!-- Content Overview -->
        <div class="metric-card wide">
            <div class="metric-header">
                <h3><i class="fas fa-chart-pie"></i> Content Overview</h3>
                <div class="time-filter">
                    <select class="form-select">
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                        <option selected>All time</option>
                    </select>
                </div>
            </div>
            <div class="metric-content">
                <div class="metric-row">
                    <div class="metric-item">
                        <div class="metric-value">{{ $totalBlogPosts }}</div>
                        <div class="metric-label">Total Blog Posts</div>
                        <div class="metric-change">
                            <span class="change-badge">{{ $publishedBlogPosts }} published</span>
                        </div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value">{{ $totalProjects }}</div>
                        <div class="metric-label">Projects</div>
                        <div class="metric-change">
                            <span class="change-badge">{{ $featuredProjects }} featured</span>
                        </div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value">{{ $totalServices }}</div>
                        <div class="metric-label">Services</div>
                        <div class="metric-change">
                            <span class="change-badge">{{ $activeServices }} active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Metrics -->
        <div class="metric-card">
            <div class="metric-header">
                <h3><i class="fas fa-users"></i> Users</h3>
                <a href="#" class="view-all">View All</a>
            </div>
            <div class="metric-content">
                <div class="metric-main-value">{{ $totalUsers }}</div>
                <div class="metric-breakdown">
                    <div class="breakdown-item">
                        <span class="indicator admin"></span>
                        <span class="breakdown-label">Admins</span>
                        <span class="breakdown-value">{{ $adminUsers }}</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="indicator active"></span>
                        <span class="breakdown-label">This Month</span>
                        <span class="breakdown-value">{{ $newUsersThisMonth }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Media Metrics -->
        <div class="metric-card">
            <div class="metric-header">
                <h3><i class="fas fa-photo-video"></i> Media & Content</h3>
                <a href="#" class="view-all">View All</a>
            </div>
            <div class="metric-content">
                <div class="metric-main-value">{{ $totalGalleryItems }}</div>
                <div class="metric-breakdown">
                    <div class="breakdown-item">
                        <span class="indicator active"></span>
                        <span class="breakdown-label">Active Gallery</span>
                        <span class="breakdown-value">{{ $activeGalleryItems }}</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="indicator faq"></span>
                        <span class="breakdown-label">FAQs</span>
                        <span class="breakdown-value">{{ $totalFaqs }}</span>
                    </div>
                    <div class="breakdown-item">
                        <span class="indicator areas"></span>
                        <span class="breakdown-label">Service Areas</span>
                        <span class="breakdown-value">{{ $totalServiceAreas }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="activity-section">
        <div class="section-header">
            <h2>Recent Activity</h2>
            <div class="section-tabs">
                <button class="tab-btn active" data-tab="blog">
                    <i class="fas fa-blog"></i> Blog Posts
                </button>
                <button class="tab-btn" data-tab="projects">
                    <i class="fas fa-project-diagram"></i> Projects
                </button>
                <button class="tab-btn" data-tab="services">
                    <i class="fas fa-tools"></i> Services
                </button>
            </div>
        </div>

        <div class="tab-content active" id="blog-tab">
            <div class="activity-table">
                <div class="table-header">
                    <div class="header-item" style="flex:2">Blog Title</div>
                    <div class="header-item">Author</div>
                    <div class="header-item">Category</div>
                    <div class="header-item">Status</div>
                    <div class="header-item">Actions</div>
                </div>
                @foreach($recentBlogPosts as $post)
                <div class="table-row">
                    <div class="table-cell" style="flex:2">
                        <div class="project-title">{{ $post->title }}</div>
                        <div class="project-meta">Posted {{ $post->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="table-cell">
                        {{ $post->author->name ?? 'N/A' }}
                    </div>
                    <div class="table-cell">
                        {{ $post->category->name ?? 'Uncategorized' }}
                    </div>
                    <div class="table-cell">
                        <span class="status-badge {{ strtolower($post->status) }}">
                            {{ ucfirst($post->status) }}
                        </span>
                    </div>
                    <div class="table-cell">
                        <a href="{{ route('admin.blogs.edit', $post->id) }}" class="action-btn">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="table-footer">
                <a href="{{ route('admin.blogs.index') }}" class="view-all-link">
                    View All Blog Posts <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="tab-content" id="projects-tab">
            <div class="activity-table">
                <div class="table-header">
                    <div class="header-item" style="flex:2">Project Title</div>
                    <div class="header-item">Location</div>
                    <div class="header-item">Status</div>
                    <div class="header-item">Featured</div>
                    <div class="header-item">Actions</div>
                </div>
                @foreach($recentProjects as $project)
                <div class="table-row">
                    <div class="table-cell" style="flex:2">
                        <div class="project-title">{{ $project->title }}</div>
                        <div class="project-meta">Created {{ $project->created_at ? $project->created_at->diffForHumans() : 'N/A' }}</div>
                    </div>
                    <div class="table-cell">
                        {{ $project->location ?? 'N/A' }}
                    </div>
                    <div class="table-cell">
                        <span class="status-badge {{ str_replace('_', '-', strtolower($project->status)) }}">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </div>
                    <div class="table-cell">
                        <span class="status-badge {{ $project->is_featured ? 'featured' : 'not-featured' }}">
                            {{ $project->is_featured ? 'Yes' : 'No' }}
                        </span>
                    </div>
                    <div class="table-cell">
                        <a href="{{ route('admin.projects.edit', $project->id) }}" class="action-btn">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="table-footer">
                <a href="{{ route('admin.projects.index') }}" class="view-all-link">
                    View All Projects <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="tab-content" id="services-tab">
            <div class="activity-table">
                <div class="table-header">
                    <div class="header-item" style="flex:2">Service Name</div>
                    <div class="header-item">Parent Service</div>
                    <div class="header-item">Status</div>
                    <div class="header-item">Order</div>
                    <div class="header-item">Actions</div>
                </div>
                @foreach($recentServices as $service)
                <div class="table-row">
                    <div class="table-cell" style="flex:2">
                        <div class="project-title">{{ $service->title }}</div>
                        <div class="project-meta">{{ $service->slug }}</div>
                    </div>
                    <div class="table-cell">
                        {{ $service->parent->title ?? 'Main Service' }}
                    </div>
                    <div class="table-cell">
                        <span class="status-badge {{ $service->is_active ? 'active' : 'inactive' }}">
                            {{ $service->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="table-cell">
                        {{ $service->order }}
                    </div>
                    <div class="table-cell">
                        <a href="{{ route('admin.services.edit', $service->id) }}" class="action-btn">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="table-footer">
                <a href="{{ route('admin.services.index') }}" class="view-all-link">
                    View All Services <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions & System Status -->
    <div class="bottom-section">
        <!-- Quick Actions -->
        <div class="quick-actions-card">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
            <div class="actions-grid">
                <a href="{{ route('admin.blogs.create') }}" class="action-item">
                    <div class="action-icon" style="background: rgba(79, 70, 229, 0.1); color: #4f46e5;">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="action-text">New Blog Post</div>
                </a>
                <a href="{{ route('admin.projects.create') }}" class="action-item">
                    <div class="action-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="action-text">Add Project</div>
                </a>
                <a href="{{ route('admin.services.create') }}" class="action-item">
                    <div class="action-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="action-text">Add Service</div>
                </a>
                <a href="#" class="action-item">
                    <div class="action-icon" style="background: rgba(236, 72, 153, 0.1); color: #ec4899;">
                        <i class="fas fa-image"></i>
                    </div>
                    <div class="action-text">Add to Gallery</div>
                </a>
                <a href="{{ route('admin.faqs.all') }}" class="action-item">
                    <div class="action-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div class="action-text">Add FAQ</div>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="action-item">
                    <div class="action-icon" style="background: rgba(107, 114, 128, 0.1); color: #6b7280;">
                        <i class="fas fa-cog"></i>
                    </div>
                    <div class="action-text">Settings</div>
                </a>
            </div>
        </div>

        <!-- System Status -->
        <div class="system-status-card">
            <h3><i class="fas fa-server"></i> System Status</h3>
            <div class="status-items">
                <div class="status-item">
                    <div class="status-icon success">
                        <i class="fas fa-server"></i>
                    </div>
                    <div class="status-info">
                        <div class="status-title">Application</div>
                        <div class="status-value">Running</div>
                    </div>
                </div>
                <div class="status-item">
                    <div class="status-icon success">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="status-info">
                        <div class="status-title">Database</div>
                        <div class="status-value">Connected</div>
                    </div>
                </div>
                <div class="status-item">
                    <div class="status-icon success">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="status-info">
                        <div class="status-title">Media Storage</div>
                        <div class="status-value">{{ $totalGalleryItems }} items</div>
                    </div>
                </div>
                <div class="status-item">
                    <div class="status-icon success">
                        <i class="fas fa-hdd"></i>
                    </div>
                    <div class="status-info">
                        <div class="status-title">Storage</div>
                        <div class="status-value">{{ number_format(disk_free_space('/') / (1024 * 1024 * 1024), 1) }} GB Free</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.admin-dashboard {
    padding: 2rem;
    max-width: 1800px;
    margin: 0 auto;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    color: #1a1a1a;
    background: #f8fafc;
    min-height: 100vh;
}

.dashboard-header {
    background: linear-gradient(135deg, #4361ee 0%, #3a56d4 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 4px 20px rgba(67, 97, 238, 0.15);
}

.dashboard-header h1 {
    font-size: 2.25rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
    color: white;
}

.dashboard-header .subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin: 0 0 1.5rem 0;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.last-updated {
    font-size: 0.875rem;
    opacity: 0.9;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.refresh-btn {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: background 0.2s;
    backdrop-filter: blur(10px);
}

.refresh-btn:hover {
    background: rgba(255, 255, 255, 0.3);
}

.metrics-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

@media (max-width: 1200px) {
    .metrics-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 768px) {
    .metrics-grid {
        grid-template-columns: 1fr;
    }
}

.metric-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border: 1px solid #e5e7eb;
    transition: transform 0.2s, box-shadow 0.2s;
}

.metric-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.metric-card.wide {
    grid-column: span 2;
}

@media (max-width: 1200px) {
    .metric-card.wide {
        grid-column: span 1;
    }
}

.metric-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f1f5f9;
}

.metric-header h3 {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #1e293b;
}

.time-filter select {
    padding: 0.5rem 2rem 0.5rem 0.75rem;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    font-size: 0.875rem;
    background-color: #fff;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
    background-position: right 0.5rem center;
    background-repeat: no-repeat;
    background-size: 1.5em 1.5em;
    appearance: none;
}

.view-all {
    font-size: 0.875rem;
    color: #4361ee;
    text-decoration: none;
    font-weight: 500;
}

.metric-content {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.metric-row {
    display: flex;
    gap: 1.5rem;
}

.metric-item {
    flex: 1;
    text-align: center;
    padding: 1rem;
    border-radius: 12px;
    background: #f8fafc;
}

.metric-value {
    font-size: 2.25rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 0.5rem;
    color: #1e293b;
}

.metric-label {
    font-size: 0.875rem;
    color: #64748b;
    margin-bottom: 0.5rem;
    font-weight: 500;
}

.change-badge {
    display: inline-block;
    padding: 0.25rem 0.5rem;
    border-radius: 20px;
    font-size: 0.75rem;
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}

.metric-main-value {
    font-size: 2.75rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 1rem;
    text-align: center;
    color: #1e293b;
}

.metric-breakdown {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.breakdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem;
    border-radius: 8px;
    transition: background 0.2s;
}

.breakdown-item:hover {
    background: #f8fafc;
}

.indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.indicator.admin {
    background: #8b5cf6;
}

.indicator.active {
    background: #10b981;
}

.indicator.faq {
    background: #f59e0b;
}

.indicator.areas {
    background: #ec4899;
}

.breakdown-label {
    flex: 1;
    font-size: 0.875rem;
    color: #64748b;
}

.breakdown-value {
    font-weight: 600;
    color: #1e293b;
}

.activity-section {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border: 1px solid #e5e7eb;
    margin-bottom: 1.5rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.section-header h2 {
    font-size: 1.5rem;
    font-weight: 600;
    margin: 0;
    color: #1e293b;
}

.section-tabs {
    display: flex;
    gap: 0.25rem;
    background: #f1f5f9;
    padding: 0.25rem;
    border-radius: 10px;
}

.tab-btn {
    background: none;
    border: none;
    padding: 0.625rem 1.25rem;
    border-radius: 8px;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #64748b;
}

.tab-btn.active {
    background: white;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    color: #4361ee;
    font-weight: 500;
}

.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.activity-table {
    display: flex;
    flex-direction: column;
}

.table-header {
    display: flex;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 10px;
    margin-bottom: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
}

.header-item {
    flex: 1;
}

.table-row {
    display: flex;
    padding: 1rem;
    align-items: center;
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.2s;
}

.table-row:hover {
    background: #f8fafc;
}

.table-cell {
    flex: 1;
    font-size: 0.875rem;
}

.project-title {
    font-weight: 500;
    margin-bottom: 0.25rem;
    color: #1e293b;
}

.project-meta {
    font-size: 0.75rem;
    color: #64748b;
}

.status-badge {
    display: inline-block;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
}

.status-badge.draft {
    background: #e5e7eb;
    color: #4b5563;
}

.status-badge.published {
    background: #dcfce7;
    color: #16a34a;
}

.status-badge.archived {
    background: #fee2e2;
    color: #dc2626;
}

.status-badge.completed {
    background: #ede9fe;
    color: #7c3aed;
}

.status-badge.in-progress {
    background: #fef3c7;
    color: #d97706;
}

.status-badge.upcoming {
    background: #e0e7ff;
    color: #4f46e5;
}

.status-badge.featured {
    background: #dcfce7;
    color: #16a34a;
}

.status-badge.not-featured {
    background: #e5e7eb;
    color: #4b5563;
}

.status-badge.active {
    background: #dcfce7;
    color: #16a34a;
}

.status-badge.inactive {
    background: #fee2e2;
    color: #dc2626;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.875rem;
    background: #f1f5f9;
    border-radius: 8px;
    font-size: 0.75rem;
    color: #475569;
    text-decoration: none;
    transition: all 0.2s;
    font-weight: 500;
}

.action-btn:hover {
    background: #e2e8f0;
    color: #334155;
}

.table-footer {
    display: flex;
    justify-content: flex-end;
    padding-top: 1.5rem;
}

.view-all-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #4361ee;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}

.view-all-link:hover {
    color: #3a56d4;
}

.bottom-section {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.5rem;
}

@media (max-width: 1024px) {
    .bottom-section {
        grid-template-columns: 1fr;
    }
}

.quick-actions-card,
.system-status-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    border: 1px solid #e5e7eb;
}

.quick-actions-card h3,
.system-status-card h3 {
    font-size: 1.25rem;
    font-weight: 600;
    margin: 0 0 1.5rem 0;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #1e293b;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
}

@media (max-width: 1200px) {
    .actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .actions-grid {
        grid-template-columns: 1fr;
    }
}

.action-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1.5rem 1rem;
    background: #f8fafc;
    border-radius: 12px;
    text-decoration: none;
    color: #334155;
    transition: transform 0.2s, box-shadow 0.2s;
}

.action-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.action-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.75rem;
    font-size: 1.25rem;
}

.action-text {
    font-size: 0.875rem;
    font-weight: 500;
    text-align: center;
}

.status-items {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.status-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 12px;
}

.status-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.status-icon.success {
    background: #dcfce7;
    color: #16a34a;
}

.status-info {
    flex: 1;
}

.status-title {
    font-size: 0.875rem;
    color: #64748b;
    margin-bottom: 0.25rem;
}

.status-value {
    font-weight: 600;
    color: #1e293b;
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons and contents
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Show corresponding content
            const tabId = this.getAttribute('data-tab');
            document.getElementById(`${tabId}-tab`).classList.add('active');
        });
    });
    
    // Refresh button functionality
    const refreshBtn = document.querySelector('.refresh-btn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            // Add loading animation
            const originalHtml = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing';
            this.disabled = true;
    
            // Refresh the page after a short delay
            setTimeout(() => {
                location.reload();
            }, 1000);
        });
    }

    // Auto-refresh stats every 60 seconds
    setInterval(() => {
        fetch(window.location.href, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newStats = doc.querySelectorAll('.metric-value, .breakdown-value');
            const currentStats = document.querySelectorAll('.metric-value, .breakdown-value');
            
            currentStats.forEach((stat, index) => {
                if (stat.textContent !== newStats[index].textContent) {
                    stat.textContent = newStats[index].textContent;
                    stat.parentElement.style.animation = 'highlight 0.5s';
                    setTimeout(() => {
                        stat.parentElement.style.animation = '';
                    }, 500);
                }
            });
            
            document.querySelector('.last-updated').innerHTML = 
                '<i class="fas fa-sync-alt"></i> Updated just now';
        });
    }, 60000);
});

// Add highlight animation
const style = document.createElement('style');
style.textContent = `
@keyframes highlight {
    0% { background-color: transparent; }
    50% { background-color: rgba(67, 97, 238, 0.1); }
    100% { background-color: transparent; }
}
`;
document.head.appendChild(style);
</script>
@endpush
@endsection