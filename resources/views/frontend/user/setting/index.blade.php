@extends('frontend.layout.user-app')

@section('title', 'Settings')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="dashboard-card">
            <h5 class="card-title">Account Settings</h5>
            <ul class="list-group list-group-flush">
                <a href="/user/settings/profile" class="list-group-item list-group-item-action @if(Request::is('user/settings/profile')) active @endif">
                    <i class="fas fa-user me-2"></i> Profile Information
                </a>
                <a href="/user/settings/security" class="list-group-item list-group-item-action @if(Request::is('user/settings/security')) active @endif">
                    <i class="fas fa-lock me-2"></i> Security
                </a>
                <a href="/user/settings/notifications" class="list-group-item list-group-item-action @if(Request::is('user/settings/notifications')) active @endif">
                    <i class="fas fa-bell me-2"></i> Notifications
                </a>
                <a href="/user/settings/privacy" class="list-group-item list-group-item-action @if(Request::is('user/settings/privacy')) active @endif">
                    <i class="fas fa-shield-alt me-2"></i> Privacy
                </a>
                <a href="/user/settings/billing" class="list-group-item list-group-item-action @if(Request::is('user/settings/billing')) active @endif">
                    <i class="fas fa-credit-card me-2"></i> Billing & Payments
                </a>
                <a href="/user/settings/taxes" class="list-group-item list-group-item-action @if(Request::is('user/settings/taxes')) active @endif">
                    <i class="fas fa-receipt me-2"></i> Tax Information
                </a>
            </ul>
        </div>
    </div>
    
    <div class="col-md-8">
        @if(Request::is('user/settings/profile'))
        <div class="dashboard-card">
            <h3 class="card-title">Profile Information</h3>
            
            <form>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" value="{{ auth()->user()->profile->first_name ?? '' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control" value="{{ auth()->user()->profile->last_name ?? '' }}">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Profile Picture</label>
                    <input type="file" class="form-control">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Bio</label>
                    <textarea class="form-control" rows="3">{{ auth()->user()->profile->bio ?? '' }}</textarea>
                </div>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
        @elseif(Request::is('user/settings/security'))
        <div class="dashboard-card">
            <h3 class="card-title">Security Settings</h3>
            
            <form>
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" class="form-control">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" class="form-control">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control">
                </div>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
            
            <hr class="my-4">
            
            <h5 class="mb-3">Two-Factor Authentication</h5>
            <div class="alert alert-warning">
                Two-factor authentication adds an extra layer of security to your account.
            </div>
            <button class="btn btn-outline-primary">Set Up Two-Factor Auth</button>
        </div>
        @elseif(Request::is('user/settings/notifications'))
        <div class="dashboard-card">
            <h3 class="card-title">Notification Settings</h3>
            
            <form>
                <h5 class="mb-3">Email Notifications</h5>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="emailMessages" checked>
                    <label class="form-check-label" for="emailMessages">New messages</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="emailProposals" checked>
                    <label class="form-check-label" for="emailProposals">New proposals</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="emailBookingUpdates" checked>
                    <label class="form-check-label" for="emailBookingUpdates">Booking updates</label>
                </div>
                
                <h5 class="mb-3 mt-4">Push Notifications</h5>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="pushMessages" checked>
                    <label class="form-check-label" for="pushMessages">New messages</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="pushProposals" checked>
                    <label class="form-check-label" for="pushProposals">New proposals</label>
                </div>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Save Preferences</button>
                </div>
            </form>
        </div>
        @elseif(Request::is('user/settings/privacy'))
        <div class="dashboard-card">
            <h3 class="card-title">Privacy Settings</h3>
            
            <form>
                <div class="mb-3">
                    <label class="form-label">Profile Visibility</label>
                    <select class="form-select">
                        <option value="public">Public</option>
                        <option value="private">Private</option>
                    </select>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="showLastName" checked>
                    <label class="form-check-label" for="showLastName">Show my last name on profile</label>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="showLocation" checked>
                    <label class="form-check-label" for="showLocation">Show my location</label>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="showProjects" checked>
                    <label class="form-check-label" for="showProjects">Show my projects</label>
                </div>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Save Preferences</button>
                </div>
            </form>
        </div>
        @elseif(Request::is('user/settings/billing'))
        <div class="dashboard-card">
            <h3 class="card-title">Billing & Payments</h3>
            
            <div class="mb-4">
                <h5 class="mb-3">Payment Methods</h5>
                <div class="row">
                    @foreach($paymentMethods as $method)
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">
                                        @if($method->type === 'card')
                                        <i class="far fa-credit-card me-2"></i> Credit Card
                                        @elseif($method->type === 'paypal')
                                        <i class="fab fa-paypal me-2"></i> PayPal
                                        @endif
                                    </h6>
                                    @if($method->is_default)
                                    <span class="badge bg-primary">Default</span>
                                    @endif
                                </div>
                                
                                @if($method->type === 'card')
                                <p class="mb-1">**** **** **** {{ $method->last_four }}</p>
                                <p class="text-muted small">Expires {{ $method->exp_month }}/{{ $method->exp_year }}</p>
                                @elseif($method->type === 'paypal')
                                <p class="mb-1">{{ $method->email }}</p>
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
                </div>
            </div>
            
            <div class="mb-4">
                <h5 class="mb-3">Billing History</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Invoice</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($billingHistory as $item)
                            <tr>
                                <td>{{ $item->created_at->format('M j, Y') }}</td>
                                <td>{{ $item->description }}</td>
                                <td>${{ number_format($item->amount, 2) }}</td>
                                <td><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @elseif(Request::is('user/settings/taxes'))
        <div class="dashboard-card">
            <h3 class="card-title">Tax Information</h3>
            
            <div class="alert alert-info">
                Please provide your tax information for billing purposes. This information is kept secure and confidential.
            </div>
            
            <form>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tax ID / SSN</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <select class="form-select">
                            <option>United States</option>
                            <option>Canada</option>
                            <option>United Kingdom</option>
                            <!-- Add more countries as needed -->
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-control">
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">State/Province</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ZIP/Postal Code</label>
                        <input type="text" class="form-control">
                    </div>
                </div>
                
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Save Tax Information</button>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection