@extends('layouts.app')

@section('title', 'Estimator Leads')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Estimator Leads</h1>
            <p class="welcome-message">Manage cost estimator submissions and track lead progress</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Estimator Leads</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="luxury-card stats-card bg-primary text-white">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title">Total Leads</h5>
                                <h2 class="card-number">{{ $stats['total'] }}</h2>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="luxury-card stats-card bg-info text-white">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title">New Leads</h5>
                                <h2 class="card-number">{{ $stats['new'] }}</h2>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-star fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="luxury-card stats-card bg-warning text-white">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title">Contacted</h5>
                                <h2 class="card-number">{{ $stats['contacted'] }}</h2>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-phone fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="luxury-card stats-card bg-success text-white">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="card-title">Converted</h5>
                                <h2 class="card-number">{{ $stats['converted'] }}</h2>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="luxury-card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Status Filter</label>
                                <select name="status" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Statuses</option>
                                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                                    <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
                                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date Range</label>
                                <select name="date_range" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Time</option>
                                    <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today</option>
                                    <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>This Week</option>
                                    <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>This Month</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Sort By</label>
                                <select name="sort" class="form-select" onchange="this.form.submit()">
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4">
                        <form method="GET" class="d-flex">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search by email or zip code..." value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request()->has('search') || request()->has('status') || request()->has('date_range'))
                                <a href="{{ route('admin.estimator-leads.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Leads Table -->
        <div class="luxury-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title-text">All Leads ({{ $leads->total() }})</h3>
                <div class="export-actions">
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#exportModal">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                </div>
            </div>
            <div class="card-body">
                @if($leads->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h4>No leads found</h4>
                    <p class="text-muted">No estimator leads match your current filters.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>Location</th>
                                <th>Project Details</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                            <tr class="lead-row" data-status="{{ $lead->status }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary text-white me-3">
                                            {{ strtoupper(substr($lead->email, 0, 1)) }}
                                        </div>
                                        <div>
                                            <strong>{{ $lead->email }}</strong>
                                            @if($lead->notes)
                                            <div class="text-muted small mt-1" title="{{ $lead->notes }}">
                                                <i class="fas fa-sticky-note me-1"></i> {{ Str::limit($lead->notes, 30) }}
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($lead->zip_code)
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-map-marker-alt me-1"></i> {{ $lead->zip_code }}
                                    </span>
                                    @else
                                    <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($lead->roof_size || $lead->roof_type)
                                    <div class="small">
                                        @if($lead->roof_size)<div><strong>Size:</strong> {{ $lead->roof_size }}</div>@endif
                                        @if($lead->roof_type)<div><strong>Type:</strong> {{ $lead->roof_type }}</div>@endif
                                    </div>
                                    @else
                                    <span class="text-muted">No details</span>
                                    @endif
                                </td>
                                <td>
                                    {!! $lead->status_badge !!}
                                </td>
                                <td>
                                    <div class="small">
                                        <div>{{ $lead->created_at->format('M j, Y') }}</div>
                                        <div class="text-muted">{{ $lead->created_at->format('g:i A') }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.estimator-leads.show', $lead) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="mailto:{{ $lead->email }}" class="btn btn-sm btn-outline-info" title="Send Email">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                        <form action="{{ route('admin.estimator-leads.destroy', $lead) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Lead" onclick="return confirm('Are you sure you want to delete this lead?')">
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
                
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Showing {{ $leads->firstItem() }} to {{ $leads->lastItem() }} of {{ $leads->total() }} results
                    </div>
                    <div>
                        {{ $leads->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Leads</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST" id="exportForm">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="form-label">Format</label>
                        <select name="format" class="form-select" required>
                            <option value="csv">CSV</option>
                            <option value="excel">Excel</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Date Range</label>
                        <select name="export_date_range" class="form-select">
                            <option value="all">All Time</option>
                            <option value="today">Today</option>
                            <option value="week">This Week</option>
                            <option value="month">This Month</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Status</label>
                        <select name="export_status" class="form-select">
                            <option value="all">All Statuses</option>
                            <option value="new">New</option>
                            <option value="contacted">Contacted</option>
                            <option value="converted">Converted</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="exportForm" class="btn btn-primary">Export</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.stats-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
}
.stats-card:hover {
    transform: translateY(-3px);
}
.stats-card .card-title {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}
.stats-card .card-number {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0;
}
.stats-icon {
    opacity: 0.8;
}
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}
.lead-row:hover {
    background-color: #f8f9fa;
}
.btn-group .btn {
    border-radius: 6px;
    margin-right: 4px;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add active class to filter dropdowns based on current selection
    const filters = document.querySelectorAll('select[name="status"], select[name="date_range"]');
    filters.forEach(select => {
        if (select.value) {
            select.classList.add('filter-active');
        }
    });
});
</script>
@endpush