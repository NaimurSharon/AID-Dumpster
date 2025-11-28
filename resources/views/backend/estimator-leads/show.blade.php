@extends('layouts.app')

@section('title', 'Lead Details - ' . $estimatorLead->email)

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Lead Details</h1>
            <p class="welcome-message">Comprehensive view and management of estimator lead information</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.estimator-leads.index') }}">Estimator Leads</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lead Details</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-md-8">
                <!-- Lead Information Card -->
                <div class="luxury-card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title-text">Lead Information</h3>
                        <span class="badge bg-{{ $estimatorLead->status == 'new' ? 'primary' : ($estimatorLead->status == 'contacted' ? 'warning' : ($estimatorLead->status == 'converted' ? 'success' : 'secondary')) }}">
                            {{ ucfirst($estimatorLead->status) }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">Email Address</label>
                                    <div class="info-value">
                                        <a href="mailto:{{ $estimatorLead->email }}" class="text-primary">
                                            <i class="fas fa-envelope me-2"></i>{{ $estimatorLead->email }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <label class="info-label">Submitted On</label>
                                    <div class="info-value">
                                        <i class="fas fa-calendar me-2"></i>{{ $estimatorLead->created_at->format('F j, Y') }}
                                        <span class="text-muted ms-2">{{ $estimatorLead->created_at->format('g:i A') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="info-item">
                                    <label class="info-label">Zip Code</label>
                                    <div class="info-value">
                                        @if($estimatorLead->zip_code)
                                        <i class="fas fa-map-marker-alt me-2"></i>{{ $estimatorLead->zip_code }}
                                        @else
                                        <span class="text-muted">Not provided</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item">
                                    <label class="info-label">Roof Size</label>
                                    <div class="info-value">
                                        @if($estimatorLead->roof_size)
                                        <i class="fas fa-ruler-combined me-2"></i>{{ $estimatorLead->roof_size }}
                                        @else
                                        <span class="text-muted">Not provided</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item">
                                    <label class="info-label">Roof Type</label>
                                    <div class="info-value">
                                        @if($estimatorLead->roof_type)
                                        <i class="fas fa-home me-2"></i>{{ $estimatorLead->roof_type }}
                                        @else
                                        <span class="text-muted">Not provided</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($estimatorLead->photos)
                        <div class="info-item mb-4">
                            <label class="info-label">Uploaded Photos</label>
                            <div class="info-value">
                                <div class="row mt-2">
                                    @foreach($estimatorLead->photos as $index => $photo)
                                    <div class="col-md-3 mb-3">
                                        <div class="photo-thumbnail">
                                            <a href="{{ asset('storage/' . $photo) }}" data-fancybox="gallery" data-caption="Photo {{ $index + 1 }}">
                                                <img src="{{ asset('public/storage/' . $photo) }}" alt="Lead photo {{ $index + 1 }}" class="img-fluid rounded">
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Update Form -->
                        <form action="{{ route('admin.estimator-leads.update', $estimatorLead) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="new" {{ $estimatorLead->status == 'new' ? 'selected' : '' }}>New</option>
                                            <option value="contacted" {{ $estimatorLead->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                            <option value="converted" {{ $estimatorLead->status == 'converted' ? 'selected' : '' }}>Converted</option>
                                            <option value="closed" {{ $estimatorLead->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Last Updated</label>
                                        <input type="text" class="form-control bg-light" value="{{ $estimatorLead->updated_at->diffForHumans() }}" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="4" placeholder="Add any notes about this lead...">{{ old('notes', $estimatorLead->notes) }}</textarea>
                                <div class="form-text">Add internal notes about this lead. The customer won't see these notes.</div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Update Lead
                                </button>
                                <a href="{{ route('admin.estimator-leads.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Back to List
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Activity Timeline -->
                <div class="luxury-card">
                    <div class="card-header">
                        <h3 class="card-title-text">Activity Timeline</h3>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <h5>Lead Created</h5>
                                    <p class="text-muted">Lead submitted through cost estimator form</p>
                                    <small>{{ $estimatorLead->created_at->format('M j, Y \a\t g:i A') }}</small>
                                </div>
                            </div>
                            @if($estimatorLead->updated_at->gt($estimatorLead->created_at))
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h5>Last Updated</h5>
                                    <p class="text-muted">Lead information was modified</p>
                                    <small>{{ $estimatorLead->updated_at->format('M j, Y \a\t g:i A') }}</small>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Quick Actions -->
                <div class="luxury-card mb-4">
                    <div class="card-header">
                        <h3 class="card-title-text">Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="mailto:{{ $estimatorLead->email }}?subject=Regarding Your Roofing Estimate Inquiry" class="btn btn-primary">
                                <i class="fas fa-envelope me-2"></i> Send Email
                            </a>
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#phoneCallModal">
                                <i class="fas fa-phone me-2"></i> Log Phone Call
                            </button>
                            <button class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                                <i class="fas fa-tasks me-2"></i> Add Follow-up Task
                            </button>
                            <form action="{{ route('admin.estimator-leads.destroy', $estimatorLead) }}" method="POST" class="d-grid">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this lead? This action cannot be undone.')">
                                    <i class="fas fa-trash me-2"></i> Delete Lead
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Lead Status Card -->
                <div class="luxury-card mb-4">
                    <div class="card-header">
                        <h3 class="card-title-text">Lead Status</h3>
                    </div>
                    <div class="card-body text-center">
                        <div class="status-indicator mb-3">
                            <div class="status-icon 
                                @if($estimatorLead->status == 'new') bg-primary
                                @elseif($estimatorLead->status == 'contacted') bg-warning
                                @elseif($estimatorLead->status == 'converted') bg-success
                                @else bg-secondary @endif">
                                <i class="fas 
                                    @if($estimatorLead->status == 'new') fa-star
                                    @elseif($estimatorLead->status == 'contacted') fa-phone
                                    @elseif($estimatorLead->status == 'converted') fa-check-circle
                                    @else fa-times-circle @endif">
                                </i>
                            </div>
                        </div>
                        <h4 class="status-title text-capitalize">{{ $estimatorLead->status }}</h4>
                        <p class="text-muted">Current lead status in the sales pipeline</p>
                        
                        <div class="progress mt-4" style="height: 8px;">
                            <div class="progress-bar 
                                @if($estimatorLead->status == 'new') bg-primary" style="width: 25%"
                                @elseif($estimatorLead->status == 'contacted') bg-warning" style="width: 50%"
                                @elseif($estimatorLead->status == 'converted') bg-success" style="width: 100%"
                                @else bg-secondary" style="width: 75%" @endif>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 small text-muted">
                            <span>New</span>
                            <span>Contacted</span>
                            <span>Converted</span>
                        </div>
                    </div>
                </div>

                <!-- Lead Metrics -->
                <div class="luxury-card">
                    <div class="card-header">
                        <h3 class="card-title-text">Lead Metrics</h3>
                    </div>
                    <div class="card-body">
                        <div class="metric-item">
                            <div class="metric-label">Time Since Submission</div>
                            <div class="metric-value">{{ $estimatorLead->created_at->diffForHumans() }}</div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-label">Days in Current Status</div>
                            <div class="metric-value">{{ $estimatorLead->updated_at->diffInDays() }} days</div>
                        </div>
                        <div class="metric-item">
                            <div class="metric-label">Contact Attempts</div>
                            <div class="metric-value">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="phoneCallModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log Phone Call</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group mb-3">
                        <label class="form-label">Call Outcome</label>
                        <select class="form-select">
                            <option>Left Message</option>
                            <option>Spoke Directly</option>
                            <option>No Answer</option>
                            <option>Wrong Number</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" rows="3" placeholder="Add notes about the call..."></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Follow-up Date</label>
                        <input type="date" class="form-control">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Save Call Log</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Follow-up Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group mb-3">
                        <label class="form-label">Task Type</label>
                        <select class="form-select">
                            <option>Phone Call</option>
                            <option>Email</option>
                            <option>Meeting</option>
                            <option>Quote Preparation</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="datetime-local" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Priority</label>
                        <select class="form-select">
                            <option>Low</option>
                            <option>Medium</option>
                            <option>High</option>
                            <option>Urgent</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" rows="3" placeholder="Add task details..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Create Task</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.info-item {
    margin-bottom: 1.5rem;
}
.info-label {
    font-weight: 600;
    color: #6c757d;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}
.info-value {
    font-size: 1rem;
}
.photo-thumbnail {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    transition: transform 0.2s ease;
}
.photo-thumbnail:hover {
    transform: scale(1.05);
}
.photo-thumbnail img {
    width: 100%;
    height: 100px;
    object-fit: cover;
}
.timeline {
    position: relative;
    padding-left: 2rem;
}
.timeline-item {
    position: relative;
    padding-bottom: 2rem;
}
.timeline-marker {
    position: absolute;
    left: -2rem;
    top: 0;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    z-index: 2;
}
.timeline-content {
    position: relative;
}
.timeline-content::before {
    content: '';
    position: absolute;
    left: -2.4rem;
    top: 10px;
    bottom: -10px;
    width: 2px;
    background-color: #e9ecef;
    z-index: 1;
}
.timeline-item:last-child .timeline-content::before {
    display: none;
}
.status-indicator {
    display: flex;
    justify-content: center;
}
.status-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
}
.status-title {
    margin: 1rem 0 0.5rem;
    font-weight: 600;
}
.metric-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid #f1f3f4;
}
.metric-item:last-child {
    border-bottom: none;
}
.metric-label {
    color: #6c757d;
    font-size: 0.875rem;
}
.metric-value {
    font-weight: 600;
    color: #343a40;
}
</style>
@endpush

@push('scripts')
<!-- Include Fancybox for image gallery -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css">
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize fancybox for image gallery
    Fancybox.bind('[data-fancybox="gallery"]', {
        Thumbs: {
            autoStart: true,
        },
    });
});
</script>
@endpush