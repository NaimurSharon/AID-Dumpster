@extends('frontend.layout.user-app')

@section('title', 'My Bookings')

@section('content')
<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-3 mb-md-0">
                <div class="d-flex align-items-center">
                    <h1 class="page-title fw-bold mb-0 me-3">My Bookings</h1>
                    <span class="badge bg-primary rounded-pill fs-6 px-3 py-2">{{ $bookings->total() }} Bookings</span>
                </div>
                <nav aria-label="breadcrumb" class="mt-2">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Bookings</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-primary rounded-pill px-4 dropdown-toggle" type="button" id="addBookingDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-plus me-2"></i>New Booking
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="addBookingDropdown">
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#createBookingModal">
                            <i class="fas fa-calendar-plus me-2 text-primary"></i>Manual Booking
                        </a></li>
                        <li><a class="dropdown-item" href="#">
                            <i class="fas fa-sync-alt me-2 text-primary"></i>Import from Calendar
                        </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Upcoming</h6>
                            <h3 class="fw-bold mb-0">{{ $upcomingCount }}</h3>
                            <small class="text-success"><i class="fas fa-arrow-up me-1"></i> 5% from last month</small>
                        </div>
                        <div class="bg-primary-light rounded-3 p-3">
                            <i class="fas fa-calendar-check text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">In Progress</h6>
                            <h3 class="fw-bold mb-0">{{ $inProgressCount }}</h3>
                            <small class="text-danger"><i class="fas fa-arrow-down me-1"></i> 2% from last month</small>
                        </div>
                        <div class="bg-warning-light rounded-3 p-3">
                            <i class="fas fa-tasks text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Completed</h6>
                            <h3 class="fw-bold mb-0">{{ $completedCount }}</h3>
                            <small class="text-success"><i class="fas fa-arrow-up me-1"></i> 12% from last month</small>
                        </div>
                        <div class="bg-success-light rounded-3 p-3">
                            <i class="fas fa-check-circle text-success fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Revenue</h6>
                            <h3 class="fw-bold mb-0">${{ number_format($totalRevenue, 2) }}</h3>
                            <small class="text-success"><i class="fas fa-arrow-up me-1"></i> 8% from last month</small>
                        </div>
                        <div class="bg-info-light rounded-3 p-3">
                            <i class="fas fa-dollar-sign text-info fs-4"></i>
                        </div>
                    </div>
                </div>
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
                            <a class="nav-link @if(request('status') === null) active @endif" href="{{ route('user.bookings.index') }}">All</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'pending') active @endif" href="{{ route('user.bookings.index', ['status' => 'pending']) }}">Pending</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'in_progress') active @endif" href="{{ route('user.bookings.index', ['status' => 'in_progress']) }}">In Progress</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'completed') active @endif" href="{{ route('user.bookings.index', ['status' => 'completed']) }}">Completed</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'cancelled') active @endif" href="{{ route('user.bookings.index', ['status' => 'cancelled']) }}">Cancelled</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search bookings..." id="bookingSearch">
                        <button class="btn btn-outline-secondary" type="button"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings List -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 fw-semibold">Booking #</th>
                            <th class="fw-semibold">Service</th>
                            <th class="fw-semibold">Client</th>
                            <th class="fw-semibold">Date & Time</th>
                            <th class="fw-semibold">Amount</th>
                            <th class="fw-semibold">Status</th>
                            <th class="text-end pe-4 fw-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                        <tr class="booking-row">
                            <td class="ps-4">
                                <a href="#" class="text-dark fw-semibold text-decoration-none" data-bs-toggle="modal" data-bs-target="#bookingDetailModal" onclick="loadBookingDetails({{ $booking->id }})">
                                    #{{ $booking->booking_reference }}
                                </a>
                                <div class="text-muted small mt-1">{{ $booking->created_at->diffForHumans() }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <img src="{{ optional($booking->service->detail)->main_image ?? asset('images/default-service.jpg') }}" 
                                             alt="{{ $booking->service->name }}" 
                                             class="rounded-3" width="48" height="48">
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $booking->service->name }}</h6>
                                        <small class="text-muted">{{ $booking->service->category->name ?? 'Uncategorized' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-2">
                                        <img src="{{ optional($booking->user->profile)->profile_picture ?? asset('images/default-avatar.jpg') }}" 
                                             alt="{{ $booking->user->name }}" 
                                             class="rounded-circle" width="36" height="36">
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $booking->user->name }}</h6>
                                        <small class="text-muted">{{ $booking->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold">{{ $booking->start_date->format('M j, Y') }}</span>
                                    <small class="text-muted">{{ $booking->start_date->format('g:i A') }} - {{ $booking->end_date->format('g:i A') }}</small>
                                </div>
                            </td>
                            <td class="fw-semibold">${{ number_format($booking->total_price, 2) }}</td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="badge rounded-pill bg-{{ $booking->status_badge }} mb-1">
                                        {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                    <span class="badge rounded-pill 
                                        @if($booking->payment_status === 'fully_paid') bg-success-light text-success
                                        @elseif($booking->payment_status === 'deposit_paid') bg-warning-light text-warning
                                        @else bg-danger-light text-danger @endif">
                                        @if($booking->payment_status === 'fully_paid') Paid
                                        @elseif($booking->payment_status === 'deposit_paid') Deposit
                                        @else Unpaid @endif
                                    </span>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary rounded-circle" type="button" style="padding: 7px 15px; border: none;" id="bookingActions" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bookingActions">
                                        <li>
                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#bookingDetailModal" onclick="loadBookingDetails({{ $booking->id }})">
                                                <i class="fas fa-eye me-2 text-primary"></i>View Details
                                            </a>
                                        </li>
                                        @if($booking->canBeCancelled())
                                        <li>
                                            <form action="{{ route('user.bookings.cancel', $booking->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-times-circle me-2 text-danger"></i>Cancel Booking
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @if($booking->status === 'confirmed' && $booking->start_date <= now())
                                        <li>
                                            <form action="{{ route('user.bookings.start', $booking->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-play-circle me-2 text-primary"></i>Start Service
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        @if($booking->status === 'in_progress')
                                        <li>
                                            <form action="{{ route('user.bookings.complete', $booking->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-check-circle me-2 text-success"></i>Mark Complete
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <!--<li>-->
                                        <!--    <a class="dropdown-item" href="#">-->
                                        <!--        <i class="fas fa-envelope me-2 text-info"></i>Message Client-->
                                        <!--    </a>-->
                                        <!--</li>-->
                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="fas fa-file-invoice me-2 text-secondary"></i>Generate Invoice
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon bg-primary-light rounded-circle p-4 mb-4">
                                        <i class="fas fa-calendar-times fa-2x text-primary"></i>
                                    </div>
                                    <h4 class="empty-state-title fw-bold mb-3">No Bookings Found</h4>
                                    <p class="empty-state-text text-muted mb-4">
                                        @if(request('status'))
                                            You don't have any {{ str_replace('_', ' ', request('status')) }} bookings.
                                        @else
                                            You don't have any bookings yet.
                                        @endif
                                    </p>
                                    <a href="#" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#createBookingModal">
                                        <i class="fas fa-plus me-2"></i>Create Booking
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($bookings->hasPages())
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Bookings pagination">
            {{ $bookings->onEachSide(1)->links() }}
        </nav>
    </div>
    @endif
</div>

<!-- Booking Detail Modal -->
<div class="modal fade" id="bookingDetailModal" tabindex="-1" aria-labelledby="bookingDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-body p-0" id="bookingDetailContent">
                <!-- Content will be loaded via AJAX -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Create Booking Modal -->
<div class="modal fade" id="createBookingModal" tabindex="-1" aria-labelledby="createBookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="createBookingModalLabel">Create New Booking</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.bookings.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="service_id" class="form-label">Service</label>
                            <select class="form-select" id="service_id" name="service_id" required>
                                <option value="">Select Service</option>
                                @foreach($services as $service)
                                <option value="{{ $service->id }}" data-price="{{ $service->base_price }}">
                                    {{ $service->name }} (${{ number_format($service->base_price, 2) }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="client_id" class="form-label">Client</label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">Start Date & Time</label>
                            <div class="input-group">
                                <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="duration" class="form-label">Duration</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="duration" name="duration" min="15" step="15" value="60" required>
                                <span class="input-group-text">minutes</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="special_requests" class="form-label">Special Requests</label>
                            <textarea class="form-control" id="special_requests" name="special_requests" rows="3" placeholder="Any special instructions or requirements..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="total_price" class="form-label">Total Price</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="total_price" name="total_price" min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="payment_status" class="form-label">Payment Status</label>
                            <select class="form-select" id="payment_status" name="payment_status">
                                <option value="pending">Pending</option>
                                <option value="deposit_paid">Deposit Paid</option>
                                <option value="fully_paid">Fully Paid</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-save me-2"></i>Create Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function loadBookingDetails(bookingId) {
        const url = `{{ route('user.bookings.modalView', ':id') }}`.replace(':id', bookingId);
        const modalBody = document.getElementById('bookingDetailContent');
        
        // Show loading state
        modalBody.innerHTML = `
            <div class="text-center py-5 my-4">
                <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Loading booking details...</p>
            </div>
        `;
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(html => {
                modalBody.innerHTML = html;
                // Initialize any tooltips in the loaded content
                const tooltipTriggerList = [].slice.call(modalBody.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                modalBody.innerHTML = `
                    <div class="alert alert-danger m-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-3"></i>
                            <div>
                                <h5 class="alert-heading mb-2">Failed to load booking details</h5>
                                <p class="mb-0">Please try again later or contact support if the problem persists.</p>
                            </div>
                        </div>
                    </div>
                `;
            });
    }

    // Update price when service changes
    document.getElementById('service_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            const price = selectedOption.getAttribute('data-price');
            document.getElementById('total_price').value = price;
        }
    });

    // Search functionality
    document.getElementById('bookingSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('.booking-row');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>
@endpush

@push('styles')
<style>
    /* Custom Variables */
    :root {
        --primary-light: rgba(13, 110, 253, 0.1);
        --secondary-light: rgba(108, 117, 125, 0.1);
        --success-light: rgba(25, 135, 84, 0.1);
        --danger-light: rgba(220, 53, 69, 0.1);
        --warning-light: rgba(255, 193, 7, 0.1);
        --info-light: rgba(23, 162, 184, 0.1);
    }
    
    /* Stat Cards */
    .stat-card {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .stat-card:nth-child(1) {
        border-left-color: var(--primary);
    }
    
    .stat-card:nth-child(2) {
        border-left-color: var(--warning);
    }
    
    .stat-card:nth-child(3) {
        border-left-color: var(--success);
    }
    
    .stat-card:nth-child(4) {
        border-left-color: var(--info);
    }
    
    /* Table Styles */
    .table-responsive {
    overflow-x: unset !important;
    }
    
    .table {
        --bs-table-hover-bg: rgba(13, 110, 253, 0.03);
    }
    
    .table th {
        border-bottom-width: 1px;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    
    .table td {
        vertical-align: middle;
        padding-top: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f1f3f5;
    }
    
    /* Badge Styles */
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    
    .bg-primary-light {
        background-color: var(--primary-light);
    }
    
    .bg-success-light {
        background-color: var(--success-light);
    }
    
    .bg-danger-light {
        background-color: var(--danger-light);
    }
    
    .bg-warning-light {
        background-color: var(--warning-light);
    }
    
    .bg-info-light {
        background-color: var(--info-light);
    }
    
    /* Empty State */
    .empty-state {
        padding: 2rem;
    }
    
    .empty-state-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
    }
    
    .empty-state-title {
        font-size: 1.5rem;
    }
    
    /* Modal Styles */
    .modal-content {
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .modal-header {
        padding: 1.25rem 1.5rem;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .table-responsive {
            border: none;
        }
        
        .table th, .table td {
            padding: 0.75rem 0.5rem;
        }
        
        .empty-state {
            padding: 1.5rem 1rem;
        }
    }
</style>
@endpush