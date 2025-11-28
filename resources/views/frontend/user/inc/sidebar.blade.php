<div class="user-sidebar" id="userSidebar">
    <div class="text-center mb-4 px-3">
        <div class="position-relative d-inline-block">
            <img src="{{ auth()->user()->profile->profile_picture ?? asset('public/images/default-avatar.jpg') }}" 
                 alt="Profile" class="profile-avatar mb-3">
            <span class="position-absolute bottom-0 end-0 bg-success rounded-circle p-1 border border-3 border-white"></span>
        </div>
        <h5 class="profile-name mb-1">{{ auth()->user()->name }}</h5>
        <p class="profile-title text-muted small mb-2">
            {{ auth()->user()->profile->user_type ?? 'Client' }}
        </p>
        <div class="d-flex justify-content-center gap-2">
            <a href="{{ route('user.profile.edit') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                <i class="fas fa-pencil-alt me-1"></i> Edit
            </a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="fas fa-share-alt me-1"></i> Share
            </a>
        </div>
    </div>
    
    <ul class="sidebar-nav">
        <li class="sidebar-item">
            <a href="{{ route('user.dashboard') }}" class="sidebar-link {{ Route::is('user.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{route('user.project.index')}}" class="sidebar-link {{ Route::is('user.project.index') ? 'active' : '' }}">
                <i class="fas fa-project-diagram"></i> My Projects
                <span class="badge">{{ auth()->user()->projects()->count() }}</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('user.bookings.index')}}" class="sidebar-link {{ Route::is('user.bookings.index') ? 'active' : '' }}">
                <i class="fas fa-calendar-check"></i> My Bookings
                <span class="badge">{{ auth()->user()->bookings()->count() }}</span>
            </a>
        </li>
        @if(auth()->user()->profile->user_type=='contractor')
            <li class="sidebar-item">
                <a href="{{ route('user.proposal.index') }}" class="sidebar-link {{ Route::is('user.proposal.index') ? 'active' : '' }}">
                    <i class="fas fa-file-signature"></i> My Proposals
                </a>
            </li>
        @endif
        @if(auth()->user()->role !== 'consumer')
            <!-- Connects Menu Item -->
            <li class="sidebar-item">
                <a href="{{ route('user.connects.index') }}" class="sidebar-link {{ Route::is('user.connects.index') ? 'active' : '' }}">
                    <i class="fas fa-coins"></i> Connects
                    <span class="badge">{{ auth()->user()->connects->balance ?? 0 }}</span>
                </a>
            </li>
        
            <!-- Blog Menu Item -->
            <li class="sidebar-item">
                <a href="{{ route('user.blog.index') }}" class="sidebar-link {{ Route::is('user.blog.*') ? 'active' : '' }}">
                    <i class="fas fa-blog"></i> Blog
                </a>
            </li>
        
            <!-- Ads Menu Item -->
            <li class="sidebar-item">
                <a href="{{ route('user.ads.index') }}" class="sidebar-link {{ Route::is('user.ads.*') ? 'active' : '' }}">
                    <i class="fas fa-ad"></i> Ads
                </a>
            </li>
        @endif

        <li class="sidebar-item">
            <a href="/user/payments" class="sidebar-link @if(Request::is('user/payments*')) active @endif">
                <i class="fas fa-credit-card"></i> Payments
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{ route('user.profile.edit') }}" class="sidebar-link {{ Route::is('user.profile.edit') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <li class="sidebar-item mt-3">
            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                @csrf
                <a href="#" class="sidebar-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </form>
        </li>
    </ul>
</div>

<style>
    /* Sidebar Navigation */
    .user-sidebar {
        width: var(--sidebar-width);
        background-color: var(--white);
        border-right: 1px solid #eaeaea;
        padding: 1.5rem 0;
        transition: var(--transition);
        position: relative;
        z-index: 1020;
    }
    .sidebar-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .sidebar-item {
        margin-bottom: 0.5rem;
        position: relative;
    }
    
    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 0.85rem 1.5rem;
        color: var(--dark);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
        border-radius: 0 50px 50px 0;
        margin-right: 1rem;
        font-size: 0.95rem;
    }
    
    .sidebar-link:hover, .sidebar-link.active {
        background-color: var(--primary-light);
        color: var(--primary);
        font-weight: 600;
    }
    
    .sidebar-link.active {
        border-left: 4px solid var(--primary);
    }
    
    .sidebar-link i {
        width: 24px;
        text-align: center;
        margin-right: 0.75rem;
        font-size: 1.1rem;
    }
    
    .sidebar-link .badge {
        margin-left: auto;
        background-color: var(--primary);
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.35rem 0.5rem;
    }
    
    @media (max-width: 992px) {
        .user-sidebar {
            position: fixed;
            left: calc(-1 * var(--sidebar-width));
            top: var(--nav-height);
            bottom: 0;
            z-index: 1020;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.05);
        }
        
        .user-sidebar.active {
            left: 0;
        }
        
        .user-content {
            margin-left: 0;
            padding: 1.5rem;
        }
        
        .sidebar-toggle {
            display: block !important;
            position: fixed;
            top: 85px;
            left: 15px;
            z-index: 1050;
            background-color: var(--white);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: var(--transition);
        }
        
        .sidebar-toggle:hover {
            background-color: var(--primary);
            color: var(--white);
        }
        
        .sidebar-toggle.active {
            left: calc(var(--sidebar-width) - 15px);
        }
        
        .profile-header {
            padding: 2rem 1.5rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>