@extends('frontend.layout.user-app')

@section('title', 'My Bookings')

@section('content')
<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header bg-white rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-3 mb-md-0">
                <h1 class="page-title fw-bold mb-1">My Bookings</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Bookings</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-3 d-none d-md-block">
                    <div class="stats-badge bg-primary-light text-primary rounded-pill px-3 py-2">
                        <span class="fw-bold">{{ $bookings->total() }}</span> Total Bookings
                    </div>
                </div>
                <a href="{{ route('services.index') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Book a Service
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
                            <a class="nav-link @if(request('status') === null) active @endif" href="{{ route('user.bookings.index') }}">All</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'in_progress') active @endif" href="{{ route('user.bookings.index', ['status' => 'in_progress']) }}">In Progress</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request('status') === 'confirmed') active @endif" href="{{ route('user.bookings.index', ['status' => 'confirmed']) }}">Confirmed</a>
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
    <div class="bookings-list">
        @forelse($bookings as $booking)
        <div class="card border-0 shadow-sm mb-4 rounded-4 booking-card booking-{{ str_replace('_', '-', $booking->status) }}">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row">
                    <!-- Service Image -->
                    <div class="flex-shrink-0 me-4 mb-3 mb-md-0">
                        <img src="{{ optional($booking->service->detail)->main_image ?? asset('images/default-service.jpg') }}" alt="{{ $booking->service->name }}" class="rounded-3" width="120">
                    </div>
                    
                    <!-- Booking Details -->
                    <div class="flex-grow-1 me-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h4 class="mb-1">{{ $booking->service->name }}</h4>
                                <div class="d-flex flex-wrap align-items-center mb-2">
                                    <span class="badge rounded-pill bg-{{ $booking->status_badge }} me-2 mb-1">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span>
                                    @if($booking->payment_status === 'fully_paid')
                                    <span class="badge rounded-pill bg-success-light text-success me-2 mb-1">Paid</span>
                                    @elseif($booking->payment_status === 'deposit_paid')
                                    <span class="badge rounded-pill bg-warning-light text-warning me-2 mb-1">Deposit Paid</span>
                                    @else
                                    <span class="badge rounded-pill bg-danger-light text-danger me-2 mb-1">Payment Pending</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-end d-none d-md-block">
                                <h4 class="text-primary mb-0">${{ number_format($booking->total_price, 2) }}</h4>
                                <small class="text-muted">Total</small>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-calendar-alt text-muted me-2"></i>
                                    <div>
                                        <small class="text-muted">Date</small>
                                        <div>{{ $booking->start_date->format('l, F j, Y') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-clock text-muted me-2"></i>
                                    <div>
                                        <small class="text-muted">Time</small>
                                        <div>{{ $booking->start_date->format('g:i A') }} - {{ $booking->end_date->format('g:i A') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-user-tie text-muted me-2"></i>
                            <div>
                                <small class="text-muted">Contractor</small>
                                <div class="d-flex align-items-center">
                                    <img src="{{ optional($booking->contractor->profile)->profile_picture ?? asset('images/default-avatar.jpg') }}" alt="{{ $booking->contractor->name }}" class="rounded-circle me-2" width="24">
                                    <span>{{ $booking->contractor->name }}</span>
                                </div>
                            </div>
                        </div>
                        
                        @if($booking->special_requests)
                        <div class="alert alert-light mb-0">
                            <small class="text-muted">Your Special Requests:</small>
                            <p class="mb-0">{{ $booking->special_requests }}</p>
                        </div>
                        @endif
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex-shrink-0 text-end" style="min-width: 150px;">
                        <div class="d-flex flex-column h-100">
                            <div class="mb-3 d-md-none">
                                <h4 class="text-primary mb-0">${{ number_format($booking->total_price, 2) }}</h4>
                                <small class="text-muted">Total</small>
                            </div>
                            
                            <div class="mt-auto">
                                <a href="#" class="btn btn-sm btn-outline-primary mb-2 w-100" data-bs-toggle="modal" data-bs-target="#bookingDetailModal" onclick="loadBookingDetails({{ $booking->id }})">
                                    <i class="fas fa-eye me-1"></i> View Details
                                </a>
                                
                                @if($booking->canBeCancelled())
                                <form action="{{ route('user.bookings.cancel', $booking->id) }}" method="POST" class="mb-2">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </button>
                                </form>
                                @endif
                                
                                @if($booking->payment_status !== 'fully_paid')
                                <a href="#" class="btn btn-sm btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#paymentOptionsModal" onclick="setBookingForPayment({{ $booking->id }}, {{ $booking->payment_status === 'deposit_paid' ? $booking->remaining_amount : $booking->total_price }})">
                                    <i class="fas fa-credit-card me-1"></i> Pay Now
                                </a>
                                @endif
                                
                                <!--<a href="#" class="btn btn-sm btn-outline-secondary w-100">-->
                                <!--    <i class="fas fa-envelope me-1"></i> Message-->
                                <!--</a>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state bg-white rounded-4 shadow-sm p-5 text-center">
            <div class="empty-state-icon mb-4">
                <i class="fas fa-calendar-times fa-4x text-muted opacity-25"></i>
            </div>
            <h3 class="empty-state-title fw-bold mb-3">No Bookings Found</h3>
            <p class="empty-state-text text-muted mb-4">
                @if(request('status'))
                    You don't have any {{ request('status') }} bookings.
                @else
                    You haven't made any bookings yet.
                @endif
            </p>
            <a href="{{ route('services.index') }}" class="btn btn-primary px-4">
                <i class="fas fa-search me-2"></i>Find Services
            </a>
        </div>
        @endforelse
    </div>

    @if($bookings->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $bookings->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- Booking Detail Modal -->
<div class="modal fade" id="bookingDetailModal" tabindex="-1" aria-labelledby="bookingDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="bookingDetailModalLabel">Booking Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="bookingDetailContent">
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

<!-- Payment Options Modal -->
<div class="modal fade" id="paymentOptionsModal" tabindex="-1" aria-labelledby="paymentOptionsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="paymentOptionsModalLabel" >Complete Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="currentBookingId">
                <div class="text-center mb-4">
                    <h4 id="paymentAmountDisplay" class="fw-bold"></h4>
                    <p class="text-muted">Choose your payment method</p>
                </div>
                
                <div class="payment-options">
                    <!-- Stripe Option -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <i class="fab fa-cc-stripe fa-4x text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Credit/Debit Card</h6>
                                    <p class="small text-muted mb-0">Secure payment via Stripe</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="#" id="stripePaymentLink" class="btn btn-sm btn-primary">
                                        Pay Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- PayPal Option -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <img src="{{ asset('public/uploads/paypal.webp') }}" alt="PayPal" height="70">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">PayPal</h6>
                                    <p class="small text-muted mb-0">Safe and easy payment</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="#" id="paypalPaymentLink" class="btn btn-sm btn-paypal">
                                        Pay Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Reschedule Modal -->
<div class="modal fade" id="rescheduleModal" tabindex="-1" aria-labelledby="rescheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="rescheduleModalLabel">Reschedule Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rescheduleForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="newStartDate" class="form-label">New Date & Time</label>
                        <input type="datetime-local" class="form-control" id="newStartDate" name="start_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="rescheduleReason" class="form-label">Reason for Rescheduling</label>
                        <textarea class="form-control" id="rescheduleReason" name="reason" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Request Reschedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

<script>
// Add these functions to your @push('scripts') section
function setBookingForPayment(bookingId, amount) {
    document.getElementById('currentBookingId').value = bookingId;
    document.getElementById('paymentAmountDisplay').textContent = '$' + amount.toFixed(2);
    
    // Set up payment links
    const stripeLink = document.getElementById('stripePaymentLink');
    const paypalLink = document.getElementById('paypalPaymentLink');
    
    stripeLink.href = `/bookings/${bookingId}/checkout`;
    paypalLink.href = `/bookings/${bookingId}/paypal-checkout`;
    
    // Close modal when clicking payment options
    stripeLink.addEventListener('click', () => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('paymentOptionsModal'));
        modal.hide();
    });
    
    paypalLink.addEventListener('click', () => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('paymentOptionsModal'));
        modal.hide();
    });
}
</script>

@push('scripts')
<script>
    function loadBookingDetails(bookingId) {
        const url = `{{ route('user.bookings.modalView', ':id') }}`.replace(':id', bookingId);
        
        fetch(url)
            .then(response => response.text())
            .then(html => {
                document.getElementById('bookingDetailContent').innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('bookingDetailContent').innerHTML = `
                    <div class="alert alert-danger m-4">
                        Failed to load booking details. Please try again.
                    </div>
                `;
            });
    }

    function openRescheduleModal(bookingId, currentStartDate) {
        // Set up the form action
        document.getElementById('rescheduleForm').action = `{{ route('user.bookings.reschedule', ':id') }}`.replace(':id', bookingId);
        
        // Set the current date as the default value
        const dateInput = document.getElementById('newStartDate');
        const date = new Date(currentStartDate);
        const formattedDate = date.toISOString().slice(0, 16);
        dateInput.value = formattedDate;
        dateInput.min = new Date().toISOString().slice(0, 16);
        
        // Show the modal
        const modal = new bootstrap.Modal(document.getElementById('rescheduleModal'));
        modal.show();
    }

    // Search functionality
    document.getElementById('bookingSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const bookingCards = document.querySelectorAll('.booking-card');
        
        bookingCards.forEach(card => {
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
    .booking-card {
        transition: all 0.3s ease;
    }
    
    .booking-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    }
    
    .booking-upcoming {
        border-left: 4px solid var(--primary);
    }
    
    .booking-confirmed {
        border-left: 4px solid var(--info);
    }
    
    .booking-completed {
        border-left: 4px solid var(--success);
    }
    
    .booking-cancelled {
        border-left: 4px solid var(--danger);
    }
    
    .badge-bg-primary-light {
        background-color: rgba(13, 110, 253, 0.1);
        color: var(--primary);
    }
    
    .badge-bg-success-light {
        background-color: rgba(25, 135, 84, 0.1);
        color: var(--success);
    }
    
    .badge-bg-warning-light {
        background-color: rgba(255, 193, 7, 0.1);
        color: var(--warning);
    }
    
    .badge-bg-danger-light {
        background-color: rgba(220, 53, 69, 0.1);
        color: var(--danger);
    }
    
    .stats-badge {
        font-size: 0.875rem;
    }
    
    .empty-state-icon {
        opacity: 0.3;
    }
</style>
@endpush