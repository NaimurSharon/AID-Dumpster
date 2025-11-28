@extends('layouts.app')

@section('title', 'Contact Leads Management')

@section('content')
<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title">Contact Leads</h1>
            <p class="welcome-message">Manage and review all contact form submissions</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact Leads</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="luxury-card">
            <div class="card-header">
                <h3 class="card-title-text">Contact Leads ({{ $leads->total() }})</h3>
                <div class="header-actions">
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => '']) }}">All Leads</a>
                            <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'new']) }}">New</a>
                            <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'contacted']) }}">Contacted</a>
                            <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'quoted']) }}">Quoted</a>
                            <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'closed']) }}">Closed</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if($leads->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No contact leads yet</h4>
                    <p class="text-muted">Contact form submissions will appear here.</p>
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Project Type</th>
                                <th>Status</th>
                                <th>Received</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leads as $lead)
                            <tr class="lead-row" data-lead-id="{{ $lead->id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary text-white">
                                            {{ strtoupper(substr($lead->name, 0, 1)) }}
                                        </div>
                                        <div class="ms-3">
                                            <div class="fw-semibold">{{ $lead->name }}</div>
                                            @if($lead->phone)
                                            <small class="text-muted">{{ $lead->phone }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $lead->email }}</td>
                                <td>{{ Str::limit($lead->subject, 30) }}</td>
                                <td>
                                    @if($lead->project_type)
                                    <span class="badge bg-info">{{ $lead->getProjectTypes()[$lead->project_type] ?? $lead->project_type }}</span>
                                    @else
                                    <span class="text-muted">Not specified</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge status-badge status-{{ $lead->status }}">
                                        {{ ucfirst($lead->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted" title="{{ $lead->created_at->format('M j, Y g:i A') }}">
                                        {{ $lead->created_at->diffForHumans() }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-primary view-lead" data-bs-toggle="tooltip" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-lead" data-bs-toggle="tooltip" title="Delete Lead">
                                            <i class="fas fa-trash"></i>
                                        </button>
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
                        Showing {{ $leads->firstItem() }} to {{ $leads->lastItem() }} of {{ $leads->total() }} entries
                    </div>
                    <nav>
                        {{ $leads->links() }}
                    </nav>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- View Lead Modal -->
<div class="modal fade" id="viewLeadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Lead Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="leadDetails">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteLeadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this lead? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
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
    justify-content: between;
    align-items: center;
}

.card-title-text {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 0.5rem;
}

.card-body {
    padding: 1.5rem;
}

/* Table Styles */
.table {
    margin-bottom: 0;
}

.table th {
    font-weight: 600;
    color: #374151;
    border-top: none;
    border-bottom: 2px solid #e2e8f0;
    padding: 1rem 0.75rem;
}

.table td {
    padding: 1rem 0.75rem;
    vertical-align: middle;
    border-bottom: 1px solid #e2e8f0;
}

.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1rem;
}

.lead-row:hover {
    background-color: #f8fafc;
}

/* Status Badges */
.status-badge {
    padding: 0.35rem 0.65rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-new {
    background-color: #dbeafe;
    color: #1e40af;
}

.status-contacted {
    background-color: #fef3c7;
    color: #92400e;
}

.status-quoted {
    background-color: #dcfce7;
    color: #166534;
}

.status-closed {
    background-color: #f3f4f6;
    color: #374151;
}

/* Modal Styles */
.modal-content {
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

.modal-header {
    border-bottom: 1px solid #e2e8f0;
    padding: 1.5rem;
}

.modal-title {
    font-weight: 600;
    color: #1e293b;
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    border-top: 1px solid #e2e8f0;
    padding: 1rem 1.5rem;
}

/* Lead Details Styles */
.lead-detail-item {
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #f1f5f9;
}

.lead-detail-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.lead-detail-label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 0.25rem;
    font-size: 0.875rem;
}

.lead-detail-value {
    color: #6b7280;
}

.lead-message {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid #4361ee;
}

/* Pagination Styles */
.pagination {
    margin-bottom: 0;
}

.page-link {
    border: 1px solid #e2e8f0;
    color: #64748b;
    padding: 0.5rem 0.75rem;
}

.page-link:hover {
    background-color: #f1f5f9;
    color: #4361ee;
}

.page-item.active .page-link {
    background-color: #4361ee;
    border-color: #4361ee;
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }
    
    .card-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .header-actions {
        width: 100%;
        justify-content: flex-end;
    }
    
    .table {
        font-size: 0.875rem;
    }
    
    .avatar-circle {
        width: 32px;
        height: 32px;
        font-size: 0.875rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewLeadModal = new bootstrap.Modal(document.getElementById('viewLeadModal'));
    const deleteLeadModal = new bootstrap.Modal(document.getElementById('deleteLeadModal'));
    let currentLeadId = null;

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // View Lead Details
    document.querySelectorAll('.view-lead').forEach(button => {
        button.addEventListener('click', function() {
            const leadId = this.closest('.lead-row').getAttribute('data-lead-id');
            loadLeadDetails(leadId);
        });
    });

    // Delete Lead
    document.querySelectorAll('.delete-lead').forEach(button => {
        button.addEventListener('click', function() {
            currentLeadId = this.closest('.lead-row').getAttribute('data-lead-id');
            deleteLeadModal.show();
        });
    });

    // Confirm Delete
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (currentLeadId) {
            deleteLead(currentLeadId);
        }
    });

    // Load lead details via AJAX
    function loadLeadDetails(leadId) {
        fetch(`{{ route('admin.contact-leads.show', ':id') }}`.replace(':id', leadId))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayLeadDetails(data.lead);
                    viewLeadModal.show();
                }
            })
            .catch(error => {
                console.error('Error loading lead details:', error);
                alert('Error loading lead details');
            });
    }

    // Display lead details in modal
    function displayLeadDetails(lead) {
        const leadDetails = document.getElementById('leadDetails');
        
        const statusOptions = {
            'new': 'New',
            'contacted': 'Contacted',
            'quoted': 'Quoted',
            'closed': 'Closed'
        };

        leadDetails.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <div class="lead-detail-item">
                        <div class="lead-detail-label">Name</div>
                        <div class="lead-detail-value">${lead.name}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="lead-detail-item">
                        <div class="lead-detail-label">Email</div>
                        <div class="lead-detail-value"><a href="mailto:${lead.email}">${lead.email}</a></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="lead-detail-item">
                        <div class="lead-detail-label">Phone</div>
                        <div class="lead-detail-value">${lead.phone || 'Not provided'}</div>
                    </div>
                </div>
            </div>



            <div class="lead-detail-item">
                <div class="lead-detail-label">Status</div>
                <div class="lead-detail-value">
                    <select class="form-select form-select-sm status-select" style="width: 150px;">
                        ${Object.entries(statusOptions).map(([value, label]) => `
                            <option value="${value}" ${lead.status === value ? 'selected' : ''}>${label}</option>
                        `).join('')}
                    </select>
                </div>
            </div>

            <div class="lead-detail-item">
                <div class="lead-detail-label">Message</div>
                <div class="lead-message">${lead.message}</div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="lead-detail-item">
                        <div class="lead-detail-label">Submitted</div>
                        <div class="lead-detail-value">${new Date(lead.created_at).toLocaleString()}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="lead-detail-item">
                        <div class="lead-detail-label">Last Updated</div>
                        <div class="lead-detail-value">${new Date(lead.updated_at).toLocaleString()}</div>
                    </div>
                </div>
            </div>
        `;

        // Add event listener for status change
        const statusSelect = leadDetails.querySelector('.status-select');
        statusSelect.addEventListener('change', function() {
            updateLeadStatus(lead.id, this.value);
        });
    }

    // Update lead status
    function updateLeadStatus(leadId, status) {
        fetch(`{{ route('admin.contact-leads.update-status', ':id') }}`.replace(':id', leadId), {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the status badge in the table
                const statusBadge = document.querySelector(`.lead-row[data-lead-id="${leadId}"] .status-badge`);
                if (statusBadge) {
                    statusBadge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
                    statusBadge.className = `badge status-badge status-${status}`;
                }
            }
        })
        .catch(error => {
            console.error('Error updating status:', error);
            alert('Error updating status');
        });
    }

    // Delete lead
    function deleteLead(leadId) {
        fetch(`{{ route('admin.contact-leads.destroy', ':id') }}`.replace(':id', leadId), {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the row from the table
                const row = document.querySelector(`.lead-row[data-lead-id="${leadId}"]`);
                if (row) {
                    row.remove();
                }
                deleteLeadModal.hide();
                // Show success message or refresh page if needed
                alert('Lead deleted successfully');
            }
        })
        .catch(error => {
            console.error('Error deleting lead:', error);
            alert('Error deleting lead');
        });
    }
});
</script>

@endsection