<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header text-white" style="background-color: var(--dark-grey); border-bottom: 2px solid var(--taupe);">
                    @if($booking->payment_status === 'pending')
                        <h4 class="mb-0"><i class="fas fa-clock me-2"></i>Booking is pending for Payment</h4>
                    @elseif($booking->payment_status === 'deposit_paid')
                        <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i>Deposit Paid - Booking Confirmed</h4>
                    @elseif($booking->payment_status === 'fully_paid')
                        <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i>Booking Confirmed</h4>
                    @else
                        <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Booking Status</h4>
                    @endif
                </div>
                
                <div class="card-body" style="background-color: var(--cream-4);">
                    @if($booking->payment_status === 'pending')
                        <div class="alert" style="background-color: #fff8e6; border-left: 4px solid #ffc107; color: #5a4a00;">
                            <i class="fas fa-exclamation-triangle me-2" style="color: #ff9800;"></i> 
                            <span style="font-weight: 500;">Your booking is pending payment. Please complete your payment to confirm your reservation.</span>
                        </div>
                    @elseif($booking->payment_status === 'deposit_paid')
                        <div class="alert" style="background-color: #e3f2fd; border-left: 4px solid #2196f3; color: #0d47a1;">
                            <i class="fas fa-info-circle me-2" style="color: #1565c0;"></i> 
                            <span style="font-weight: 500;">Your deposit has been paid. Please pay the remaining balance before the service date.</span>
                        </div>
                    @elseif($booking->payment_status === 'failed')
                        <div class="alert" style="background-color: #ffebee; border-left: 4px solid #f44336; color: #b71c1c;">
                            <i class="fas fa-times-circle me-2" style="color: #d32f2f;"></i> 
                            <span style="font-weight: 500;">Payment failed. Please try again or contact support.</span>
                        </div>
                    @elseif($booking->payment_status === 'refunded')
                        <div class="alert" style="background-color: var(--cream-2); border-left: 4px solid var(--taupe); color: var(--dark-grey);">
                            <i class="fas fa-check-circle me-2" style="color: var(--dark-grey);"></i> 
                            <span>Your payment has been refunded.</span>
                        </div>
                    @else
                        <div class="alert" style="background-color: #e8f5e9; border-left: 4px solid #4caf50; color: #1b5e20;">
                            <i class="fas fa-check-circle me-2" style="color: #2e7d32;"></i> 
                            <span style="font-weight: 500;">Your booking has been confirmed! Thank you for your payment.</span>
                        </div>
                    @endif
                    
                    <div class="booking-details" style="background-color: var(--cream-1); box-shadow: 0 2px 8px rgba(0,0,0,0.08); border: 1px solid rgba(0,0,0,0.1); color: var(--dark-grey);">
                        <h5 class="mb-4" style="color: var(--dark-grey); border-bottom: 1px solid var(--cream-2); padding-bottom: 10px;">
                            <i class="fas fa-calendar-alt me-2" style="color: var(--taupe);"></i>Booking Details
                        </h5>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Booking Reference:</strong></p>
                                <p style="color: var(--taupe); font-weight: 500; background-color: var(--cream-1); padding: 8px 12px; border-radius: 4px; display: inline-block;">
                                    {{ $booking->booking_reference }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Status:</strong></p>
                                @if(in_array($booking->status, ['cancelled', 'rejected']))
                                    <span class="badge" style="background-color: #ffebee; color: #d32f2f; border: 1px solid #f44336;">
                                        <i class="fas fa-times-circle me-1"></i>{{ ucfirst($booking->status) }}
                                    </span>
                                @elseif($booking->status === 'pending')
                                    <span class="badge" style="background-color: #fff8e6; color: #ff9800; border: 1px solid #ffc107;">
                                        <i class="fas fa-clock me-1"></i>{{ ucfirst($booking->status) }}
                                    </span>
                                @elseif($booking->status === 'completed')
                                    <span class="badge" style="background-color: #e8f5e9; color: #2e7d32; border: 1px solid #4caf50;">
                                        <i class="fas fa-check-circle me-1"></i>{{ ucfirst($booking->status) }}
                                    </span>
                                @elseif($booking->status === 'confirmed')
                                    <span class="badge" style="background-color: #e3f2fd; color: #1565c0; border: 1px solid #2196f3;">
                                        <i class="fas fa-check-circle me-1"></i>{{ ucfirst($booking->status) }}
                                    </span>
                                @else
                                    <span class="badge" style="background-color: var(--cream-1); color: var(--dark-grey); border: 1px solid var(--cream-2);">
                                        <i class="fas fa-info-circle me-1"></i>{{ ucfirst($booking->status) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Service:</strong></p>
                                <p style="color: var(--taupe); font-weight: 500; background-color: var(--cream-1); padding: 8px 12px; border-radius: 4px;">
                                    {{ $booking->service->name }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Total Price:</strong></p>
                                <p style="color: var(--taupe); font-weight: 500; background-color: var(--cream-1); padding: 8px 12px; border-radius: 4px;">
                                    ${{ number_format($booking->total_price, 2) }}
                                </p>
                            </div>
                        </div>

                        @if($booking->payment_status === 'deposit_paid')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Deposit Paid:</strong></p>
                                <p style="color: var(--taupe); font-weight: 500; background-color: var(--cream-1); padding: 8px 12px; border-radius: 4px;">
                                    ${{ number_format($booking->deposit_amount, 2) }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Remaining Balance:</strong></p>
                                <p style="color: var(--taupe); font-weight: 500; background-color: var(--cream-1); padding: 8px 12px; border-radius: 4px;">
                                    ${{ number_format($booking->remaining_amount, 2) }}
                                </p>
                            </div>
                        </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Date:</strong></p>
                                <p style="color: var(--taupe); font-weight: 500; background-color: var(--cream-1); padding: 8px 12px; border-radius: 4px;">
                                    {{ $booking->start_date->format('l, F j, Y') }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Time:</strong></p>
                                <p style="color: var(--taupe); font-weight: 500; background-color: var(--cream-1); padding: 8px 12px; border-radius: 4px;">
                                    <i class="far fa-clock me-1"></i>
                                    {{ $booking->start_date->format('g:i A') }} - 
                                    {{ $booking->end_date->format('g:i A') }}
                                </p>
                            </div>
                        </div>

                        @if($booking->payment_status === 'deposit_paid' || $booking->payment_status === 'fully_paid')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Payment Status:</strong></p>
                                <span class="badge" style="background-color: {{ $booking->payment_status === 'fully_paid' ? 'var(--taupe)' : '#2196f3' }}; color: white;">
                                    <i class="fas fa-credit-card me-1"></i>
                                    {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <p><strong style="color: var(--dark-grey);">Payment Method:</strong></p>
                                <p style="color: var(--taupe); font-weight: 500; background-color: var(--cream-1); padding: 8px 12px; border-radius: 4px;">
                                    {{ $booking->payment_method ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                        @endif

                        @if($booking->special_requests)
                        <div class="row mb-3">
                            <div class="col-12">
                                <p><strong style="color: var(--dark-grey);">Special Requests:</strong></p>
                                <div style="background-color: var(--cream-1); padding: 12px; border-radius: 4px; border-left: 3px solid var(--taupe);">
                                    <p style="color: var(--taupe); margin-bottom: 0;">{{ $booking->special_requests }}</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <!--<a href="{{ route('home') }}" class="btn" style="background-color: var(--dark-grey); color: white; border: 1px solid var(--dark-grey);">-->
                        <!--    <i class="fas fa-home me-2"></i> Return Home-->
                        <!--</a>-->
                        @if(auth()->user()?->role === 'consumer')
                            @if($booking->payment_status === 'pending')
                            <a data-bs-toggle="modal" data-bs-target="#paymentOptionsModal" onclick="setBookingForPayment({{ $booking->id }}, {{ $booking->payment_status === 'deposit_paid' ? $booking->remaining_amount : $booking->total_price }})" class="btn" style="background-color: var(--taupe); color: white; border: 1px solid var(--taupe);">
                                <i class="fas fa-credit-card me-2"></i> Complete Payment
                            </a>
                            @elseif($booking->payment_status === 'deposit_paid')
                            <a href="#" class="btn" style="background-color: var(--taupe); color: white; border: 1px solid var(--taupe);">
                                <i class="fas fa-credit-card me-2"></i> Pay Remaining Balance
                            </a>
                            @endif
                        @endif
                        
                        <button class="btn ms-auto" style="background-color: var(--cream-1); border: 1px solid var(--taupe); color: var(--taupe);">
                            <i class="fas fa-print me-2"></i> Print Details
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --dark-grey: #2c3e50;       /* Deep charcoal tone for strong contrast */
    --taupe: #8e735b;           /* Elegant soft brown for accent elements */
    --cream-1: #fdfaf6;         /* Very light cream for card backgrounds */
    --cream-2: #f3ede7;         /* Slightly darker cream for separators */
    --cream-4: #f8f6f2;         /* Soft neutral background for card body */
}

    .booking-details {
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .card {
        border-radius: 10px;
        overflow: hidden;
        border: none;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        font-size: 0.85rem;
    }

    .btn {
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        text-decoration: none;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .btn:active {
        transform: translateY(0);
    }

    .alert {
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }
    
    .card-header {
        padding: 15px 20px;
    }
    
    .card-header h4 {
        display: flex;
        align-items: center;
        font-weight: 600;
    }
    
    @media (max-width: 768px) {
        .btn {
            width: 100%;
            margin-bottom: 10px;
            justify-content: center;
        }
        
        .d-flex.flex-wrap {
            gap: 10px !important;
        }
        
        .ms-auto {
            margin-left: 0 !important;
            margin-right: auto;
        }
    }
</style>
