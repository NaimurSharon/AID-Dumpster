@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="dashboard-container" style="font-family: 'Nunito Sans', sans-serif;">
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="page-title" style="font-family: 'Nunito Sans', sans-serif;">User Details</h1>
            <p class="welcome-message">View and manage user information</p>
        </div>
        <nav aria-label="breadcrumb" class="luxury-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.user.index') }}">Users</a></li>
                <li class="breadcrumb-item active" aria-current="page">Details</li>
            </ol>
        </nav>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-4">
                <div class="luxury-card user-profile-card">
                    <div class="card-body text-center">
                        <img src="{{ $user->profile->profile_picture ?? asset('images/default-avatar.png') }}" 
                             class="user-main-image" 
                             alt="User Profile Image">
                        
                        <h3 class="mt-3" style="font-family: 'Nunito Sans', sans-serif;">{{ $user->name }}</h3>
                        
                        <div class="user-status mb-3">
                            <span class="status-badge role-{{ $user->role }}">
                                {{ ucfirst($user->role) }}
                            </span>
                            <span class="status-badge status-{{ $user->profile->status }}">
                                {{ ucfirst($user->profile->status) }}
                            </span>
                        </div>
                        
                        <div class="user-meta">
                            <div class="meta-item">
                                <i class="fas fa-envelope"></i>
                                <span>{{ $user->email }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-phone"></i>
                                <span>{{ $user->profile->phone ?? 'N/A' }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar-day"></i>
                                <span>Joined {{ $user->created_at->format('M d, Y') }}</span>
                            </div>
                            @if($user->role === 'contractor' && $user->contractorProfile)
                                <div class="meta-item">
                                    <i class="fas fa-building"></i>
                                    <span>{{ $user->contractorProfile->company_name }}</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="user-actions mt-4">
                            <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-outline-primary me-2">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                @if($user->role === 'contractor' && $user->contractorProfile)
                    <div class="luxury-card mt-3">
                        <div class="card-header">
                            <h5>Contractor Documents</h5>
                        </div>
                        <div class="card-body">
                            @if($user->contractorProfile->business_license)
                                <div class="document-item mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fas fa-file-alt text-primary me-2"></i>
                                            <span>Business License</span>
                                        </div>
                                        <a href="{{ $user->contractorProfile->business_license }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </div>
                                </div>
                            @endif
                            
                            @if($user->contractorProfile->insurance_info)
                                <div class="document-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fas fa-file-contract text-success me-2"></i>
                                            <span>Insurance Info</span>
                                        </div>
                                        <a href="{{ $user->contractorProfile->insurance_info }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </div>
                                </div>
                            @endif
                            
                            @if(!$user->contractorProfile->business_license && !$user->contractorProfile->insurance_info)
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">No documents uploaded</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
            
            <div class="col-lg-8">
                <div class="luxury-card">
                    <div class="card-header">
                        <h5>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-group">
                                    <label>Full Name</label>
                                    <p>{{ $user->name }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-group">
                                    <label>Email Address</label>
                                    <p>{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-group">
                                    <label>Phone Number</label>
                                    <p>{{ $user->profile->phone ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-group">
                                    <label>Account Status</label>
                                    <p>
                                        <span class="status-badge status-{{ $user->profile->status }}">
                                            {{ ucfirst($user->profile->status) }}
                                        </span>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="info-group">
                                    <label>Address</label>
                                    <p>
                                        @if($user->profile->address)
                                            {{ $user->profile->address }}, 
                                            {{ $user->profile->city }}, 
                                            {{ $user->profile->state }} 
                                            {{ $user->profile->zip_code }}
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($user->role === 'contractor' && $user->contractorProfile)
                    <div class="luxury-card mt-3">
                        <div class="card-header">
                            <h5>Contractor Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-group">
                                        <label>Company Name</label>
                                        <p>{{ $user->contractorProfile->company_name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-group">
                                        <label>Years of Experience</label>
                                        <p>{{ $user->contractorProfile->years_experience ?? '0' }} years</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-group">
                                        <label>Website</label>
                                        <p>
                                            @if($user->contractorProfile->website)
                                                <a href="{{ $user->contractorProfile->website }}" target="_blank">
                                                    {{ $user->contractorProfile->website }}
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-group">
                                        <label>Service Areas</label>
                                        <p>{{ $user->contractorProfile->service_areas ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="info-group">
                                        <label>About</label>
                                        <p>{{ $user->contractorProfile->about ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="info-group">
                                        <label>Specialties</label>
                                        <p>{{ $user->contractorProfile->specialties ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                
                
                <div class="luxury-card mt-3">
                    <div class="card-header">
                        <h5>Status Management</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.user.update-status', $user->id) }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Change Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" {{ $user->profile->status === 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="pending" {{ $user->profile->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="suspended" {{ $user->profile->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex update-btn">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-save me-1"></i> Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Main Container & Layout */
.dashboard-container {
    padding: 2rem;
    font-family: 'Nunito Sans', sans-serif;
    background-color: #f8f9fa;
    min-height: 100vh;
    transition: all 0.3s ease;
}

.dashboard-header {
    margin-bottom: 2rem;
}

.header-content {
    margin-bottom: 1.5rem;
}

.page-title {
    font-size: 2rem;
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.welcome-message {
    color: #7f8c8d;
    font-size: 1rem;
}

/* Breadcrumb */
.luxury-breadcrumb {
    background-color: #fff;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    display: inline-block;
}

.breadcrumb {
    margin: 0;
    padding: 0;
    list-style: none;
    display: flex;
    align-items: center;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    padding: 0 0.75rem;
    color: #b6a08a;
    font-weight: 600;
}

.breadcrumb-item a {
    color: #7f8c8d;
    text-decoration: none;
    transition: color 0.3s;
}

.breadcrumb-item a:hover {
    color: #b6a08a;
}

.breadcrumb-item.active {
    color: #2c3e50;
    font-weight: 600;
}

/* Cards */
.luxury-card {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: none;
    margin-bottom: 1.5rem;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.luxury-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
}

.card-header {
    padding: 1.25rem 1.5rem;
    background-color: #fff;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
    border-radius: 12px 12px 0 0 !important;
}

.card-header h5 {
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
}

.card-body {
    padding: 1.5rem;
}

/* User Profile Card */
.user-profile-card {
    text-align: center;
    position: relative;
    overflow: hidden;
}

.user-main-image {
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 50%;
    margin-bottom: 1.5rem;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
    border: 3px solid #fff;
}

.user-main-image:hover {
    transform: scale(1.03);
}

.user-status {
    margin: 1rem 0;
}

.status-badge {
    display: inline-block;
    padding: 0.5rem 1.25rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    margin: 0.25rem;
}

.status-badge.role-admin {
    background-color: rgba(111, 66, 193, 0.15);
    color: #6f42c1;
}

.status-badge.role-contractor {
    background-color: rgba(13, 110, 253, 0.15);
    color: #0d6efd;
}

.status-badge.role-consumer {
    background-color: rgba(23, 162, 184, 0.15);
    color: #17a2b8;
}

.status-badge.status-active {
    background-color: rgba(46, 204, 113, 0.15);
    color: #2ecc71;
}

.status-badge.status-pending {
    background-color: rgba(255, 193, 7, 0.15);
    color: #ffc107;
}

.status-badge.status-suspended {
    background-color: rgba(231, 76, 60, 0.15);
    color: #e74c3c;
}

.user-meta {
    text-align: left;
    margin: 1.5rem 0;
}

.meta-item {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
}

.meta-item i {
    width: 24px;
    color: #b6a08a;
    font-size: 1rem;
    margin-right: 0.75rem;
}

.meta-item span {
    color: #34495e;
    font-size: 0.95rem;
}

.user-actions {
    display: flex;
    justify-content: center;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.btn-outline-primary {
    border-color: #b6a08a;
    color: #b6a08a;
}

.btn-outline-primary:hover {
    background-color: #b6a08a;
    color: #fff;
}

.btn-outline-danger {
    border-color: #e74c3c;
    color: #e74c3c;
}

.btn-outline-danger:hover {
    background-color: #e74c3c;
    color: #fff;
}

/* Documents */
.document-item {
    padding: 0.75rem;
    border-radius: 6px;
    background-color: #f9f9f9;
    border-left: 3px solid #b6a08a;
}

/* Info Groups */
.info-group {
    margin-bottom: 1.5rem;
}

.info-group label {
    font-weight: 600;
    color: #b6a08a;
    margin-bottom: 0.5rem;
    display: block;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-group p {
    margin: 0;
    padding: 0.75rem;
    background-color: #f9f9f9;
    border-radius: 6px;
    border-left: 3px solid #b6a08a;
    color: #34495e;
    font-size: 0.95rem;
}

/* Tables */
.table {
    width: 100%;
    margin-bottom: 1rem;
    color: #34495e;
    border-collapse: separate;
    border-spacing: 0;
}

.table thead th {
    background-color: #f8f9fa;
    color: #b6a08a;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.8rem;
    letter-spacing: 0.5px;
    padding: 1rem;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
}

.table tbody td {
    padding: 1rem;
    vertical-align: middle;
    border-bottom: 1px solid rgba(182, 160, 138, 0.1);
}

.table tbody tr:last-child td {
    border-bottom: none;
}

.table tbody tr:hover {
    background-color: rgba(182, 160, 138, 0.03);
}

.badge {
    padding: 0.5em 0.75em;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.badge.bg-success {
    background-color: rgba(40, 167, 69, 0.15) !important;
    color: #28a745 !important;
}

.badge.bg-warning {
    background-color: rgba(255, 193, 7, 0.15) !important;
    color: #ffc107 !important;
}

/* Forms */
.form-select {
    height: calc(2.5rem + 2px);
    padding: 0.5rem 1rem;
    border: 1px solid rgba(182, 160, 138, 0.3);
    border-radius: 6px;
    color: #34495e;
    transition: all 0.3s ease;
}

.form-select:focus {
    border-color: #b6a08a;
    box-shadow: 0 0 0 0.25rem rgba(182, 160, 138, 0.25);
}

.btn-primary {
    background-color: #b6a08a;
    border-color: #b6a08a;
    color: #fff;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #9c8a75;
    border-color: #9c8a75;
}

.update-btn {
    margin: 2rem 0;
}

/* Responsive Adjustments */
@media (max-width: 992px) {
    .dashboard-container {
        margin-left: 0;
        padding: 1.5rem;
    }
    
    .user-main-image {
        width: 150px;
        height: 150px;
    }
}

@media (max-width: 768px) {
    .page-title {
        font-size: 1.75rem;
    }
    
    .luxury-breadcrumb {
        padding: 0.5rem 1rem;
    }
    
    .user-actions {
        flex-direction: column;
    }
    
    .user-actions .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .info-group p {
        padding: 0.5rem;
    }
    
    .update-btn {
        margin: 0;
    }
}
</style>
@endpush