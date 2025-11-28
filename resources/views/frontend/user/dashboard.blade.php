@extends('frontend.layout.user-app')

@section('title', 'Dashboard')

@section('content')
<!-- Main Content Container -->
<div class="dashboard-container container-fluid px-4 pt-4">
    <!-- Profile Header Section -->
    <div class="profile-header bg-white rounded-3 shadow-sm p-4 mb-4">
        <div class="row align-items-center">
            <!-- Avatar Column -->
            <div class="col-auto">
                <div class="avatar-wrapper position-relative">
                    <img src="{{ auth()->user()->profile->profile_picture ?? asset('public/images/default-avatar.jpg') }}" 
                         alt="Profile" class="profile-avatar rounded-circle border border-3 border-white shadow">
                    <span class="online-status bg-success"></span>
                </div>
            </div>
            
            <!-- User Info Column -->
            <div class="col">
                <div class="d-flex flex-column">
                    <h1 class="profile-name mb-1 fw-bold">{{ auth()->user()->name }}</h1>
                    <div class="d-flex flex-wrap align-items-center mb-2">
                        <span class="badge bg-light text-dark me-2 mb-1">
                            <i class="fas fa-medal text-warning me-1"></i> Client
                        </span>
                        <span class="text-muted small mb-1">
                            <i class="fas fa-clock me-1"></i> Member since {{ auth()->user()->created_at->format('M Y') }}
                        </span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center">
                        <span class="text-muted me-3 mb-1">
                            <i class="fas fa-map-marker-alt me-1"></i> 
                            {{ auth()->user()->profile->city ?? 'Location not specified' }}
                        </span>
                        @if(auth()->user()->profile && auth()->user()->profile->verified)
                        <span class="text-success small mb-1">
                            <i class="fas fa-check-circle me-1"></i> Verified
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Stats Column -->
            <div class="col-auto">
                <div class="profile-stats d-flex flex-wrap justify-content-center">
                    <div class="stat-item text-center px-3 mb-2">
                        <div class="stat-value fw-bold">{{ auth()->user()->projects()->count() }}</div>
                        <div class="stat-label text-muted small">Projects</div>
                    </div>
                    <div class="stat-item text-center px-3 mb-2">
                        <div class="stat-value fw-bold">{{ auth()->user()->bookings()->count() }}</div>
                        <div class="stat-label text-muted small">Bookings</div>
                    </div>
                    <div class="stat-item text-center px-3 mb-2">
                        <div class="stat-value fw-bold">{{ auth()->user()->connects->balance ?? 0 }}</div>
                        <div class="stat-label text-muted small">Connects</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Overview Section -->
    <div class="stats-grid row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card bg-white rounded-3 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary-light rounded-circle me-3">
                        <i class="fas fa-tasks text-primary"></i>
                    </div>
                    <div>
                        <div class="stat-card-value fw-bold">{{ auth()->user()->projects()->where('status', 'active')->count() }}</div>
                        <div class="stat-card-label text-muted small">Active Projects</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card bg-white rounded-3 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success-light rounded-circle me-3">
                        <i class="fas fa-calendar-check text-success"></i>
                    </div>
                    <div>
                        <div class="stat-card-value fw-bold">{{ auth()->user()->bookings()->where('status', 'confirmed')->count() }}</div>
                        <div class="stat-card-label text-muted small">Upcoming Bookings</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card bg-white rounded-3 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-info-light rounded-circle me-3">
                        <i class="fas fa-check-circle text-info"></i>
                    </div>
                    <div>
                        <div class="stat-card-value fw-bold">{{ auth()->user()->projects()->where('status', 'completed')->count() }}</div>
                        <div class="stat-card-label text-muted small">Completed Projects</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card bg-white rounded-3 shadow-sm p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-purple-light rounded-circle me-3">
                        <i class="fas fa-dollar-sign text-purple"></i>
                    </div>
                    <div>
                        <div class="stat-card-value fw-bold">${{ number_format(auth()->user()->payments()->sum('amount'), 2) }}</div>
                        <div class="stat-card-label text-muted small">Total Spent</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Section -->
    <div class="row g-4">
        <!-- Active Projects Column -->
        <div class="col-lg-6">
            <div class="dashboard-card bg-white rounded-3 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="card-title fw-bold mb-0">Active Projects</h3>
                    <a href="/user/projects" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                
                @forelse(auth()->user()->projects()->where('status', 'active')->latest()->take(3)->get() as $project)
                <div class="project-card border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h4 class="project-title fw-bold mb-0">{{ $project->title }}</h4>
                        <span class="badge bg-primary-light text-primary small">{{ ucfirst($project->status) }}</span>
                    </div>
                    <div class="project-meta text-muted small mb-2">
                        <span class="me-3"><i class="fas fa-calendar me-1"></i> Posted {{ $project->created_at->diffForHumans() }}</span>
                        <span><i class="fas fa-dollar-sign me-1"></i> Budget: ${{ number_format($project->budget, 2) }}</span>
                    </div>
                    <p class="project-description small text-muted mb-3">{{ Str::limit($project->description, 200) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="proposals-count small">
                            <i class="fas fa-paper-plane me-1"></i> {{ $project->proposals()->count() }} Proposals
                        </div>
                        <a href="/user/projects/{{ $project->id }}" class="btn btn-sm btn-primary">View Project</a>
                    </div>
                </div>
                @empty
                <div class="empty-state text-center py-4">
                    <div class="empty-state-icon mb-3">
                        <i class="fas fa-project-diagram fa-3x text-muted"></i>
                    </div>
                    <h5 class="empty-state-title fw-bold mb-2">No Active Projects</h5>
                    <p class="empty-state-text text-muted small mb-3">You don't have any active projects right now</p>
                    <a href="/find-services" class="btn btn-primary">Find Services</a>
                </div>
                @endforelse
            </div>
        </div>
        
        <!-- Upcoming Bookings Column -->
        <div class="col-lg-6">
            <div class="dashboard-card bg-white rounded-3 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="card-title fw-bold mb-0">Upcoming Bookings</h3>
                    <a href="/user/bookings" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                
                @forelse(auth()->user()->bookings()->where('status', 'confirmed')->where('start_date', '>', now())->orderBy('start_date')->take(3)->get() as $booking)
                <div class="booking-card border-bottom pb-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h4 class="booking-title fw-bold mb-0">{{ $booking->service->name ?? 'Custom Service' }}</h4>
                        <span class="badge bg-success-light text-success small">Confirmed</span>
                    </div>
                    <div class="booking-meta text-muted small mb-2">
                        <span class="me-3"><i class="fas fa-calendar me-1"></i> {{ $booking->start_date->format('M j, Y g:i A') }}</span>
                        <span><i class="fas fa-clock me-1"></i> {{ $booking->formatted_duration }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar-xs me-2">
                            <img src="{{ $booking->contractor->profile->profile_picture ?? asset('public/images/default-avatar.jpg') }}" 
                                 alt="{{ $booking->contractor->name }}" class="rounded-circle">
                        </div>
                        <div>
                            <div class="fw-bold small">With {{ $booking->contractor->name }}</div>
                            @if($booking->contractor->contractorProfile->rating)
                            <div class="rating-stars small">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($booking->contractor->contractorProfile->rating))
                                        <i class="fas fa-star text-warning"></i>
                                    @elseif($i - 0.5 <= $booking->contractor->contractorProfile->rating)
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                                <span class="ms-1">{{ number_format($booking->contractor->contractorProfile->rating, 1) }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            <i class="fas fa-dollar-sign me-1"></i> ${{ number_format($booking->total_price, 2) }}
                        </div>
                        <div>
                            <a href="/user/messages?to={{ $booking->contractor->id }}" class="btn btn-sm btn-outline-primary me-2">
                                <i class="fas fa-envelope me-1"></i> Message
                            </a>
                            <a href="/user/bookings/{{ $booking->id }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-info-circle me-1"></i> Details
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state text-center py-4">
                    <div class="empty-state-icon mb-3">
                        <i class="fas fa-calendar-check fa-3x text-muted"></i>
                    </div>
                    <h5 class="empty-state-title fw-bold mb-2">No Upcoming Bookings</h5>
                    <p class="empty-state-text text-muted small mb-3">You don't have any confirmed bookings scheduled</p>
                    <a href="/find-services" class="btn btn-primary">Book a Service</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="dashboard-card bg-white rounded-3 shadow-sm p-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="card-title fw-bold mb-0">Recent Activity</h3>
            <a href="/user/activity" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="activity-feed">
            <div class="activity-item py-3 border-bottom">
                <div class="d-flex">
                    <div class="activity-icon me-3">
                        <i class="fas fa-bell text-primary"></i>
                    </div>
                    <div>
                        <p class="mb-1">Your project "Website Redesign" received 3 new proposals</p>
                        <div class="text-muted small">2 hours ago</div>
                    </div>
                </div>
            </div>
            <div class="activity-item py-3 border-bottom">
                <div class="d-flex">
                    <div class="activity-icon me-3">
                        <i class="fas fa-check-circle text-success"></i>
                    </div>
                    <div>
                        <p class="mb-1">Your booking with John Doe for "Home Cleaning" has been confirmed</p>
                        <div class="text-muted small">1 day ago</div>
                    </div>
                </div>
            </div>
            <div class="activity-item py-3">
                <div class="d-flex">
                    <div class="activity-icon me-3">
                        <i class="fas fa-comment-alt text-info"></i>
                    </div>
                    <div>
                        <p class="mb-1">Sarah Johnson sent you a message about your project</p>
                        <div class="text-muted small">2 days ago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    :root {
        --primary: #3d64ff;
        --primary-dark: #2a4bd9;
        --primary-light: rgba(61, 100, 255, 0.1);
        --secondary: #1dbf73;
        --success: #28a745;
        --info: #17a2b8;
        --warning: #ffc107;
        --danger: #dc3545;
        --light: #f8f9fa;
        --dark: #343a40;
        --white: #ffffff;
        --gray: #6c757d;
        --border-radius: 0.5rem;
        --box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        --transition: all 0.3s ease;
    }

    /* Base Styles */
    body {
        background-color: #f5f7fa;
        color: #495057;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    /* Dashboard Container */
    .dashboard-container {
        padding-top: 80px;
    }

    /* Profile Header */
    .profile-header {
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        object-fit: cover;
    }

    .online-status {
        position: absolute;
        bottom: 8px;
        right: 8px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid white;
        background-color: var(--success);
    }

    .profile-name {
        font-size: 1.5rem;
        font-weight: 700;
    }

    .profile-stats {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: var(--border-radius);
    }

    .stat-item {
        min-width: 80px;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
    }

    .stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Stats Cards */
    .stat-card {
        border-left: 4px solid var(--primary);
        transition: var(--transition);
        padding: 1rem; /* Add padding for spacing inside */
        display: flex; /* Helps with consistent layout */
        flex-direction: column;
        justify-content: space-between;
        min-height: 150px; /* Optional: set a sensible minimum height */
    }


    .stat-card {
        display:flex;
        justify-content:center;
        border-left: 4px solid var(--primary);
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    }

    .stat-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-card-value {
        font-size: 1.75rem;
        line-height: 1.2;
    }

    .stat-card-label {
        font-size: 0.9rem;
    }

    /* Dashboard Cards */
    .dashboard-card {
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: var(--transition);
    }

    .dashboard-card:hover {
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }

    .card-title {
        font-size: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #eee;
    }

    /* Project/Booking Cards */
    .project-card,
    .booking-card {
        transition: var(--transition);
    }

    .project-card:hover,
    .booking-card:hover {
        background-color: #f8f9fa;
    }

    .project-title,
    .booking-title {
        font-size: 1.1rem;
    }

    .project-meta,
    .booking-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .project-description {
        line-height: 1.6;
    }

    /* Activity Feed */
    .activity-item {
        transition: var(--transition);
    }

    .activity-item:hover {
        background-color: #f8f9fa;
    }

    .activity-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(61, 100, 255, 0.1);
        border-radius: 50%;
    }

    /* Empty States */
    .empty-state {
        padding: 2rem 1rem;
    }

    .empty-state-icon {
        opacity: 0.3;
    }

    .empty-state-title {
        font-size: 1.25rem;
    }

    .empty-state-text {
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Utility Classes */
    .bg-primary-light {
        background-color: rgba(61, 100, 255, 0.1);
    }

    .bg-success-light {
        background-color: rgba(29, 191, 115, 0.1);
    }

    .bg-info-light {
        background-color: rgba(23, 162, 184, 0.1);
    }

    .bg-purple-light {
        background-color: rgba(111, 66, 193, 0.1);
    }

    .text-purple {
        color: #6f42c1;
    }

    .avatar-xs {
        width: 32px;
        height: 32px;
    }

    .avatar-xs img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Buttons */
    .btn {
        font-weight: 600;
        letter-spacing: 0.3px;
        transition: var(--transition);
    }

    .btn-sm {
        padding: 0.5rem 1rem;
    }

    .btn-primary {
        background-color: var(--primary);
        border-color: var(--primary);
    }

    .btn-primary:hover {
        background-color: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(61, 100, 255, 0.2);
    }

    .btn-outline-primary {
        color: var(--primary);
        border-color: var(--primary);
    }

    .btn-outline-primary:hover {
        background-color: var(--primary);
        color: var(--white);
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
        .profile-header .row {
            flex-direction: column;
            text-align: center;
        }

        .profile-header .col-auto {
            margin-bottom: 1rem;
        }

        .profile-stats {
            margin-top: 1rem;
            justify-content: center !important;
        }

        .stat-item {
            margin: 0 0.5rem;
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }

        .dashboard-card {
            padding: 1.5rem;
        }

        .project-meta,
        .booking-meta {
            flex-direction: column;
            gap: 0.5rem;
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
        }

        .stat-card-value {
            font-size: 1.5rem;
        }
    }
</style>
@endpush