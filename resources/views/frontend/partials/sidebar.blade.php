<!-- Sidebar Overlay -->
<div class="sidebar-overlay"></div>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <a href="{{route('home')}}">
                @if(setting('app_logo'))
                    <img src="{{ setting('app_logo') }}" alt="{{ setting('app_name') }} Logo" class="sidebar-logo">
                @else
                    <img src="{{ asset('public/uploads/1.webp') }}" alt="{{ setting('app_name') }} Logo" class="sidebar-logo">
                @endif
            </a>
        </div>
        <button class="sidebar-close">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>
    <div class="sidebar-content">
        <ul class="sidebar-nav">
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{route('home')}}">
                    <i class="fas fa-home me-3"></i> Home
                </a>
            </li>
            <li class="sidebar-item sidebar-dropdown">
                <a class="sidebar-link">
                    <i class="fas fa-question-circle me-3"></i> Why Service Billboard
                    <span class="dropdown-icon"><i class="fas fa-chevron-down"></i></span>
                </a>
                <ul class="sidebar-submenu">
                    <li>
                        <a class="sidebar-link" href="{{ route('about.us') }}">
                            <i class="fas fa-info-circle me-3"></i> About Us
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link" data-bs-toggle="modal" data-bs-target="#benefitsModal">
                            <i class="fas fa-star me-3"></i> Buyers' Benefits
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link" data-bs-toggle="modal" data-bs-target="#providerBenefitsModal">
                            <i class="fas fa-tools me-3"></i> Provider Benefits
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-link" data-bs-toggle="modal" data-bs-target="#pricingModal">
                            <i class="fas fa-tag me-3"></i> Pricing
                        </a>
                    </li>
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{ route('services.index') }}">
                    <i class="fas fa-search me-3"></i> Look for Services
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{route('contractors.index')}}">
                    <i class="fas fa-users me-3"></i> Find Providers
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link" href="{{route('projects.index')}}">
                    <i class="fas fa-briefcase me-3"></i> Find Work
                </a>
            </li>
                
            @auth
                <li class="sidebar-item sidebar-dropdown">
                    <a class="sidebar-link">
                        <i class="fas fa-cog me-3"></i> Account
                        <span class="dropdown-icon"><i class="fas fa-chevron-down"></i></span>
                    </a>
                    <ul class="sidebar-submenu">
                        <li>
                            <a class="sidebar-link" href="{{ Auth::user()->role == 'admin' ? route('admin.profile.edit') : route('user.profile.edit') }}">
                                <i class="fas fa-user me-3"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="sidebar-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-3"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            @else
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('login') }}">
                        <i class="fas fa-sign-in-alt me-3"></i> Login
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('signup') }}">
                        <i class="fas fa-user-plus me-3"></i> Sign Up
                    </a>
                </li>
            @endauth
        </ul>
        @auth
            @if(auth()->user()->role == 'contractor')
                <div class="sidebar-membership-banner">
                    <a href="{{ route('membership.plans') }}" class="membership-link">
                        <div class="membership-content">
                            <span class="discount-badge">Special Offer!</span>
                            <span class="banner-text">Upgrade Your Membership</span>
                            <i class="fas fa-crown text-white"></i>
                        </div>
                    </a>
                </div>
            @endif
        @endauth
    </div>
</aside>

<style>
/* Sidebar Styles */
.sidebar {
    position: fixed;
    top: 0;
    right: -400px;
    width: 320px;
    height: 100vh;
    background-color: #fff;
    z-index: 1050;
    transition: all 0.4s ease;
    overflow-y: auto;
    box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
}

.sidebar.show {
    right: 0;
}

.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1040;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease;
}

.sidebar-overlay.show {
    opacity: 1;
    visibility: visible;
}

.sidebar-header {
    padding: 1rem 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #f0f0f0;
}

.sidebar-brand {
    display: flex;
    align-items: center;
}

.sidebar-logo {
    height: 40px;
}

.sidebar-close {
    background: none;
    border: none;
    color: #2d3748;
    font-size: 1.5rem;
    cursor: pointer;
    transition: transform 0.3s ease;
    padding: 0.5rem;
}

.sidebar-close:hover {
    transform: rotate(90deg);
    color: #4361ee;
}

.sidebar-content {
    padding: 1.5rem;
}

.sidebar-nav {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-item {
    margin-bottom: 0.5rem;
}

.sidebar-link {
    color: #2d3748;
    text-decoration: none;
    font-size: 1rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.sidebar-link:hover {
    background-color: #f7fafc;
    color: #4361ee;
}

.sidebar-link i {
    width: 24px;
    text-align: center;
}

.sidebar-dropdown .sidebar-link {
    cursor:pointer;
}

.dropdown-icon {
    transition: transform 0.3s ease;
    font-size: 0.8rem;
}

.sidebar-dropdown.active .dropdown-icon {
    transform: rotate(180deg);
}

.sidebar-submenu {
    list-style: none;
    padding-left: 2rem;
    margin-top: 0.25rem;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.sidebar-dropdown.active .sidebar-submenu {
    max-height: 1000px;
}

.sidebar-submenu .sidebar-link {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    color: #4a5568;
}

.sidebar-submenu .sidebar-link:hover {
    color: #4361ee;
}

/* Sidebar Membership Banner Styles */
.sidebar-membership-banner {
    padding: 15px;
    margin-bottom: 20px;
    background: linear-gradient(135deg, rgba(67, 97, 238, 0.1) 0%, rgba(58, 12, 163, 0.1) 100%);
    border-radius: 10px;
    border: 1px solid rgba(67, 97, 238, 0.2);
    text-align: center;
}

.sidebar-membership-banner .membership-link {
    display: block;
    text-decoration: none;
    color: #2d3748;
    transition: all 0.3s ease;
}

.sidebar-membership-banner .membership-link:hover {
    transform: translateY(-2px);
}

.sidebar-membership-banner .membership-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 10px;
}

.sidebar-membership-banner .discount-badge {
    background: #ffd166;
    color: #333;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 8px;
    display: inline-block;
}

.sidebar-membership-banner .banner-text {
    font-weight: 600;
    margin-bottom: 8px;
    color: #fff;
}

.sidebar-membership-banner i {
    color: #4361ee;
    font-size: 1.5rem;
    margin-top: 5px;
}



/* Responsive adjustments */
@media (max-width: 575.98px) {
    .sidebar {
        width: 280px;
    }
    
    .sidebar-membership-banner {
        padding: 12px;
    }
}

/* Animation for active link */
.sidebar-link.active {
    background-color: #4361ee;
    color: white;
}

.sidebar-link.active:hover {
    background-color: #3a56d4;
    color: white;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const navbarToggler = document.querySelector('.navbar-toggler');
    const sidebar = document.querySelector('.sidebar');
    const sidebarOverlay = document.querySelector('.sidebar-overlay');
    const sidebarClose = document.querySelector('.sidebar-close');
    const dropdownToggles = document.querySelectorAll('.sidebar-dropdown > .sidebar-link');
    
    // Toggle sidebar
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
            sidebar.classList.add('show');
            sidebarOverlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        });
    }
    
    // Close sidebar
    function closeSidebar() {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
        document.body.style.overflow = '';
    }
    
    if (sidebarClose) {
        sidebarClose.addEventListener('click', closeSidebar);
    }
    
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }
    
    // Handle dropdowns in sidebar
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const parent = this.parentElement;
            parent.classList.toggle('active');
            
            document.querySelectorAll('.sidebar-dropdown').forEach(dropdown => {
                if (dropdown !== parent) {
                    dropdown.classList.remove('active');
                }
            });
        });
    });
    
    // Close sidebar when clicking a link
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    sidebarLinks.forEach(link => {
        if (!link.parentElement.classList.contains('sidebar-dropdown') && 
            !link.hasAttribute('data-bs-toggle')) {
            link.addEventListener('click', function(e) {
                if (link.getAttribute('href') === '#') {
                    e.preventDefault();
                    return;
                }
                closeSidebar();
            });
        }
    });

    // Keyboard accessibility
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar.classList.contains('show')) {
            closeSidebar();
        }
    });
});
</script>