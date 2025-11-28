@extends('frontend.layout.user-app')

@section('title', 'Connects')

@section('content')
<div class="dashboard-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="card-title mb-0">
            <i class="fas fa-link me-2 text-primary"></i>My Connects
        </h3>
        <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#connectsGuideModal">
            <i class="fas fa-question-circle me-1"></i> How Connects Work
        </button>
    </div>
    
    <div class="row g-4">
        <!-- Main Content Column -->
        <div class="col-lg-8">
            <!-- Connects Balance Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                        <div class="mb-3 mb-md-0">
                            <h5 class="mb-1">Connects Balance</h5>
                            <p class="text-muted small mb-0">Updated just now</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="display-3 fw-bold text-primary me-3">{{ auth()->user()->connects->balance ?? 0 }}</span>
                            <div class="icon-circle bg-primary-light">
                                <i class="fas fa-coins text-primary"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2 small">
                            <span>0 Connects</span>
                            <span>150 Connects (Max)</span>
                        </div>
                        <div class="progress" style="height: 12px; border-radius: 6px;">
                            <div class="progress-bar bg-primary-gradient" role="progressbar" 
                                 style="width: {{ min(100, ((auth()->user()->connects->balance ?? 0) / 150 * 100)) }}%" 
                                 aria-valuenow="{{ auth()->user()->connects->balance ?? 0 }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="150">
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-light border">
                        <div class="d-flex">
                            <div class="me-3 text-primary">
                                <i class="fas fa-info-circle fa-lg"></i>
                            </div>
                            <div>
                                <p class="mb-1 small"><strong>How connects work:</strong></p>
                                <p class="small mb-0">Each proposal submission costs 2 connects. Earn connects by completing projects or purchase additional connects below.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Connect History Card -->
            <div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Connect History</h5>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="filterDropdown">
                <li>
                    <a class="dropdown-item {{ empty(request('type')) ? 'active' : '' }}" 
                       href="{{ request()->fullUrlWithQuery(['type' => null, 'page' => null]) }}">
                        All Transactions
                    </a>
                </li>
                <li>
                    <a class="dropdown-item {{ request('type') === 'credit' ? 'active' : '' }}" 
                       href="{{ request()->fullUrlWithQuery(['type' => 'credit', 'page' => null]) }}">
                        Credits Only
                    </a>
                </li>
                <li>
                    <a class="dropdown-item {{ request('type') === 'debit' ? 'active' : '' }}" 
                       href="{{ request()->fullUrlWithQuery(['type' => 'debit', 'page' => null]) }}">
                        Debits Only
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" 
                       href="{{ request()->fullUrlWithQuery(['date_range' => now()->subDays(30)->format('Y-m-d').' - '.now()->format('Y-m-d'), 'page' => null]) }}">
                        Last 30 Days
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" 
                       href="{{ request()->fullUrlWithQuery(['date_range' => now()->subDays(90)->format('Y-m-d').' - '.now()->format('Y-m-d'), 'page' => null]) }}">
                        Last 90 Days
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="card-body p-0">
        @if(request('type') || request('date_range'))
        <div class="alert alert-light border-bottom mb-0 rounded-0 small py-2 px-3 d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-filter me-1 text-primary"></i>
                Active filters: 
                @if(request('type'))
                <span class="badge bg-primary me-2">{{ ucfirst(request('type')) }}</span>
                @endif
                @if(request('date_range'))
                <span class="badge bg-primary">{{ request('date_range') }}</span>
                @endif
            </div>
            <a href="{{ request()->url() }}" class="text-danger small">
                <i class="fas fa-times me-1"></i> Clear all
            </a>
        </div>
        @endif
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th class="pe-4 text-end">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex flex-column">
                                <span class="fw-medium">{{ $transaction->created_at->format('M j') }}</span>
                                <small class="text-muted">{{ $transaction->created_at->format('Y') }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-3">
                                    @if($transaction->type === 'credit')
                                    <div class="icon-circle-sm bg-success-light">
                                        <i class="fas fa-plus text-success"></i>
                                    </div>
                                    @else
                                    <div class="icon-circle-sm bg-danger-light">
                                        <i class="fas fa-minus text-danger"></i>
                                    </div>
                                    @endif
                                </div>
                                <span>{{ $transaction->description }}</span>
                            </div>
                        </td>
                        <td class="{{ $transaction->type === 'credit' ? 'text-success' : 'text-danger' }} fw-medium">
                            {{ $transaction->type === 'credit' ? '+' : '-' }}{{ $transaction->amount }}
                        </td>
                        <td class="pe-4 text-end fw-medium">{{ $transaction->running_balance }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="py-4">
                                <i class="fas fa-exchange-alt fa-3x text-muted mb-3 opacity-50"></i>
                                <p class="text-muted mb-2">No connect transactions found</p>
                                @if(request('type') || request('date_range'))
                                <p class="small text-muted">Try adjusting your filters</p>
                                @else
                                <p class="small text-muted">Your connect transactions will appear here</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-white border-top">
        <div class="d-flex justify-content-between align-items-center">
            <div class="small text-muted">
                Showing {{ $transactions->firstItem() }} to {{ $transactions->lastItem() }} of {{ $transactions->total() }} entries
            </div>
            {{ $transactions->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>
        </div>
        
        <!-- Sidebar Column -->
        <div class="col-lg-4">
            <!-- Buy Connects Card -->
            <div class="card border-0 shadow-sm sticky-top" style="top: 90px;">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-shopping-cart me-2 text-primary"></i>Buy Connects
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="mb-3">Choose a package</h6>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item border-0 px-0 py-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="connectPackage" id="package10" checked>
                                        <label class="form-check-label fw-medium" for="package10">10 Connects</label>
                                    </div>
                                    <span class="text-primary fw-bold">$5.00</span>
                                </div>
                                <small class="text-muted px-3 d-block mb-2">Perfect for submitting 5 proposals</small>
                                <div class="d-flex small px-3 text-muted">
                                    <span class="me-3"><i class="fas fa-check-circle text-success me-1"></i> Instant delivery</span>
                                    <span><i class="fas fa-percentage text-info me-1"></i> Standard rate</span>
                                </div>
                            </div>
                            
                            <div class="list-group-item border-0 px-0 py-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="connectPackage" id="package20">
                                        <label class="form-check-label fw-medium" for="package20">20 Connects</label>
                                    </div>
                                    <span class="text-primary fw-bold">$9.00 <small class="text-decoration-line-through text-muted">$10.00</small></span>
                                </div>
                                <small class="text-muted px-3 d-block mb-2">Save 10% - submit 10 proposals</small>
                                <div class="d-flex small px-3 text-muted">
                                    <span class="me-3"><i class="fas fa-check-circle text-success me-1"></i> Instant delivery</span>
                                    <span><i class="fas fa-bolt text-warning me-1"></i> Popular choice</span>
                                </div>
                            </div>
                            
                            <div class="list-group-item border-0 px-0 py-3 bg-primary-light-5">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="connectPackage" id="package50">
                                        <label class="form-check-label fw-medium" for="package50">50 Connects</label>
                                    </div>
                                    <span class="text-primary fw-bold">$20.00 <small class="text-decoration-line-through text-muted">$25.00</small></span>
                                </div>
                                <small class="text-muted px-3 d-block mb-2">Save 20% - submit 25 proposals</small>
                                <div class="d-flex small px-3 text-muted">
                                    <span class="me-3"><i class="fas fa-check-circle text-success me-1"></i> Instant delivery</span>
                                    <span><i class="fas fa-star text-warning me-1"></i> Best value</span>
                                </div>
                            </div>
                            
                            <div class="list-group-item border-0 px-0 py-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="connectPackage" id="package100">
                                        <label class="form-check-label fw-medium" for="package100">100 Connects</label>
                                    </div>
                                    <span class="text-primary fw-bold">$35.00 <small class="text-decoration-line-through text-muted">$50.00</small></span>
                                </div>
                                <small class="text-muted px-3 d-block mb-2">Save 30% - submit 50 proposals</small>
                                <div class="d-flex small px-3 text-muted">
                                    <span class="me-3"><i class="fas fa-check-circle text-success me-1"></i> Instant delivery</span>
                                    <span><i class="fas fa-crown text-warning me-1"></i> Power user</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="mb-3">Payment method</h6>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item border-0 px-0 py-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="paypalMethod" checked>
                                    <label class="form-check-label d-flex align-items-center" for="paypalMethod">
                                        <img src="{{ asset('public/uploads/paypal.png') }}" alt="PayPal" height="20" class="me-2">
                                        PayPal
                                    </label>
                                </div>
                            </div>
                            <div class="list-group-item border-0 px-0 py-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="stripeMethod">
                                    <label class="form-check-label d-flex align-items-center" for="stripeMethod">
                                        <img src="{{ asset('public/uploads/stripe.png') }}" alt="Stripe" height="20" class="me-2">
                                        Stripe
                                    </label>
                                </div>
                            </div>
                            <div class="list-group-item border-0 px-0 py-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="paymentMethod" id="cardMethod">
                                    <label class="form-check-label d-flex align-items-center" for="cardMethod">
                                        <img src="{{ asset('public/uploads/visa.png') }}" alt="Credit Card" height="20" class="me-2">
                                        Credit/Debit Card
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary w-100 py-2 fw-medium">
                        <i class="fas fa-credit-card me-2"></i> Purchase Now
                    </button>
                    
                    <div class="mt-3 small text-muted text-center">
                        <p class="mb-0">All purchases are secure and encrypted</p>
                        <p class="mb-0"><i class="fas fa-lock text-success me-1"></i> SSL secured connection</p>
                    </div>
                </div>
            </div>
            
            <!-- Earn Connects Card -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-gift me-2 text-success"></i>Earn Free Connects
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-circle bg-success-light me-3">
                            <i class="fas fa-check text-success"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Complete Your Profile</h6>
                            <p class="small text-muted mb-0">Earn 5 connects when you complete your profile</p>
                            <a href="#" class="small">Complete Now</a>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-3">
                        <div class="icon-circle bg-success-light me-3">
                            <i class="fas fa-star text-success"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Get Your First Job</h6>
                            <p class="small text-muted mb-0">Earn 10 connects when you complete your first project</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="icon-circle bg-success-light me-3">
                            <i class="fas fa-share-alt text-success"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Refer a Friend</h6>
                            <p class="small text-muted mb-0">Get 5 connects for each friend who joins and verifies</p>
                            <a href="#" class="small">Invite Friends</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Connects Guide Modal -->
<div class="modal fade" id="connectsGuideModal" tabindex="-1" aria-labelledby="connectsGuideModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="connectsGuideModalLabel">How Connects Work</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="icon-circle bg-primary text-white">
                                    <i class="fas fa-question"></i>
                                </div>
                            </div>
                            <div>
                                <h5>What are Connects?</h5>
                                <p class="text-muted">Connects are virtual tokens used to submit proposals to projects. Each proposal submission costs 2 connects.</p>
                            </div>
                        </div>
                        
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="icon-circle bg-primary text-white">
                                    <i class="fas fa-coins"></i>
                                </div>
                            </div>
                            <div>
                                <h5>Earning Connects</h5>
                                <p class="text-muted">You can earn free connects by completing your profile, getting jobs, or referring friends. You can also purchase connects.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="icon-circle bg-primary text-white">
                                    <i class="fas fa-sync-alt"></i>
                                </div>
                            </div>
                            <div>
                                <h5>Connect Refunds</h5>
                                <p class="text-muted">If a client doesn't respond within 14 days or closes the job without hiring, your connects will be refunded.</p>
                            </div>
                        </div>
                        
                        <div class="d-flex">
                            <div class="me-4">
                                <div class="icon-circle bg-primary text-white">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                            <div>
                                <h5>Smart Usage</h5>
                                <p class="text-muted">Use connects strategically on projects that match your skills. Review client history before applying.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Got it!</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .icon-circle-sm {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .bg-primary-light {
        background-color: rgba(13, 110, 253, 0.1);
    }
    
    .bg-success-light {
        background-color: rgba(25, 135, 84, 0.1);
    }
    
    .bg-danger-light {
        background-color: rgba(220, 53, 69, 0.1);
    }
    
    .bg-primary-light-5 {
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    .bg-primary-gradient {
        background: linear-gradient(90deg, #0d6efd 0%, #0b5ed7 100%);
    }
    
    .card-header {
        padding: 1rem 1.25rem;
    }
</style>
@endpush