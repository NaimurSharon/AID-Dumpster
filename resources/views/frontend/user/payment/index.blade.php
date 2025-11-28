@extends('frontend.layout.user-app')

@section('title', 'Payments')

@section('content')
<div class="dashboard-card">
    <h3 class="card-title">
        Payment History
    </h3>
    
    <div class="mb-4">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link @if(Request::get('status') === null) active @endif" href="/user/payments">All</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if(Request::get('status') === 'completed') active @endif" href="/user/payments?status=completed">Completed</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if(Request::get('status') === 'pending') active @endif" href="/user/payments?status=pending">Pending</a>
            </li>
            <li class="nav-item">
                <a class="nav-link @if(Request::get('status') === 'failed') active @endif" href="/user/payments?status=failed">Failed</a>
            </li>
        </ul>
    </div>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Invoice</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $payment->created_at->format('M j, Y') }}</td>
                    <td>
                        {{ $payment->description }}
                        @if($payment->booking)
                        <br><small class="text-muted">Booking #{{ $payment->booking->booking_reference }}</small>
                        @endif
                    </td>
                    <td>${{ number_format($payment->amount, 2) }}</td>
                    <td>
                        @if($payment->status === 'completed')
                        <span class="badge bg-success">Completed</span>
                        @elseif($payment->status === 'pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                        @else
                        <span class="badge bg-danger">Failed</span>
                        @endif
                    </td>
                    <td>
                        <a href="/user/payments/invoice/{{ $payment->id }}" class="btn btn-sm btn-outline-primary">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i class="fas fa-credit-card fa-4x text-muted mb-4"></i>
                        <h4 class="mb-3">No payments found</h4>
                        <p class="text-muted">You haven't made any payments yet</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($payments->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $payments->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<div class="dashboard-card mt-4">
    <h3 class="card-title">
        Payment Methods
    </h3>
    
    <div class="row">
        @foreach($paymentMethods as $method)
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            @if($method->type === 'card')
                            <i class="far fa-credit-card me-2"></i> Credit Card
                            @elseif($method->type === 'paypal')
                            <i class="fab fa-paypal me-2"></i> PayPal
                            @elseif($method->type === 'bank')
                            <i class="fas fa-university me-2"></i> Bank Account
                            @endif
                        </h5>
                        @if($method->is_default)
                        <span class="badge bg-primary">Default</span>
                        @endif
                    </div>
                    
                    @if($method->type === 'card')
                    <p class="mb-1">**** **** **** {{ $method->last_four }}</p>
                    <p class="text-muted small">Expires {{ $method->exp_month }}/{{ $method->exp_year }}</p>
                    @elseif($method->type === 'paypal')
                    <p class="mb-1">{{ $method->email }}</p>
                    @elseif($method->type === 'bank')
                    <p class="mb-1">{{ $method->bank_name }}</p>
                    <p class="text-muted small">Account ending in {{ $method->last_four }}</p>
                    @endif
                    
                    <div class="d-flex mt-3">
                        @if(!$method->is_default)
                        <form method="POST" action="/user/payments/methods/{{ $method->id }}/default" class="me-2">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary">Set as Default</button>
                        </form>
                        @endif
                        <form method="POST" action="/user/payments/methods/{{ $method->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column justify-content-center align-items-center py-5">
                    <i class="fas fa-plus-circle fa-3x text-primary mb-3"></i>
                    <h5>Add Payment Method</h5>
                    <p class="text-muted small mb-4">Add a new credit card or PayPal account</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentMethodModal">
                        Add Payment Method
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Method Modal -->
<div class="modal fade" id="addPaymentMethodModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs mb-4" id="paymentMethodTabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#creditCardTab">Credit Card</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#paypalTab">PayPal</a>
                    </li>
                </ul>
                
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="creditCardTab">
                        <form id="creditCardForm">
                            <div class="mb-3">
                                <label class="form-label">Card Number</label>
                                <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Expiration Date</label>
                                    <input type="text" class="form-control" placeholder="MM/YY">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">CVV</label>
                                    <input type="text" class="form-control" placeholder="123">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Name on Card</label>
                                <input type="text" class="form-control" placeholder="John Doe">
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="setAsDefault">
                                <label class="form-check-label" for="setAsDefault">Set as default payment method</label>
                            </div>
                            <button type="submit" class="btn btn-primary">Add Card</button>
                        </form>
                    </div>
                    
                    <div class="tab-pane fade" id="paypalTab">
                        <div class="text-center py-4">
                            <i class="fab fa-paypal fa-4x text-primary mb-3"></i>
                            <p>You'll be redirected to PayPal to securely add your account</p>
                            <button class="btn btn-primary">Connect PayPal Account</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection