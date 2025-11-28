<nav class="main-nav navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    <div class="container bg-white">
        <!-- Brand Logo -->
        <a class="navbar-brand nav-logo" href="/">
            <span>{{ setting('app_name') }}</span>
        </a>
        
        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Content -->
        <div class="collapse navbar-collapse" id="navbarContent">
            <!-- Search Bar - Only visible on desktop -->
            <div class="nav-search d-none d-lg-flex me-auto">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Search services, contractors..." aria-label="Search">
            </div>
            
            <!-- Navigation Links -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/find-services">
                        <i class="fas fa-search me-1 d-lg-none"></i> Find Services
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/my-projects">
                        <i class="fas fa-briefcase me-1 d-lg-none"></i> Projects
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="/user/dashboard">
                        <i class="fas fa-user me-1 d-lg-none"></i> Dashboard
                    </a>
                </li>
                
                <!-- Notifications Dropdown - With background color -->
                <li class="nav-item dropdown ms-lg-2">
                    <a class="nav-link dropdown-toggle position-relative pe-3" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            3
                            <span class="visually-hidden">unread notifications</span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg py-0 bg-dropdown" aria-labelledby="notificationsDropdown">
                        <li class="dropdown-header bg-light py-2 px-3 border-bottom">
                            <h6 class="mb-0 fw-bold">Notifications</h6>
                        </li>
                        <li><a class="dropdown-item py-2 px-3" href="#">New proposal received</a></li>
                        <li><a class="dropdown-item py-2 px-3" href="#">Booking confirmed</a></li>
                        <li><a class="dropdown-item py-2 px-3" href="#">New message</a></li>
                        <li><hr class="dropdown-divider my-0"></li>
                        <li><a class="dropdown-item text-primary py-2 px-3 fw-medium" href="#">View all notifications</a></li>
                    </ul>
                </li>
            </ul>
            
            <!-- Mobile Search - Only visible on mobile -->
            <div class="nav-search d-lg-none mt-3 w-100">
                <i class="fas fa-search"></i>
                <input type="text" class="form-control" placeholder="Search services, contractors..." aria-label="Search">
            </div>
        </div>
    </div>
</nav>

<style>
    /* Navbar Styling */
    .main-nav {
        padding: 0.75rem 0;
    }
    
    .nav-logo {
        color: var(--primary);
        font-weight: 700;
        font-size: 1.75rem;
        letter-spacing: -0.5px;
    }
    
    /* Search Bar Styling */
    .nav-search {
        position: relative;
        max-width: 500px;
    }
    
    .nav-search input {
        padding: 0.75rem 1.5rem 0.75rem 45px;
        border-radius: 50px;
        border: 1px solid #e0e0e0;
        font-size: 0.95rem;
        transition: var(--transition);
        background-color: #f5f7fa;
    }
    
    .nav-search input:focus {
        background-color: var(--white);
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(61, 100, 255, 0.1);
    }
    
    .nav-search i {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-size: 1rem;
    }
    
    /* Navigation Links */
    .nav-link {
        color: var(--dark);
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        transition: var(--transition);
        font-size: 0.95rem;
        display: flex;
        align-items: center;
    }
    
    .nav-link:hover {
        color: var(--primary);
        background-color: var(--primary-light);
    }
    
    .nav-link.active {
        color: var(--primary);
        font-weight: 600;
    }
    
    /* Notification Badge */
    .nav-item .badge {
        font-size: 0.6rem;
        padding: 0.25rem 0.4rem;
    }
    
    .nav-item {
        display:flex;
    }
    
    /* Dropdown Menu - With background color */
    .bg-dropdown {
        background-color: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }
    
    .dropdown-menu {
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        margin-top: 0.5rem;
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .dropdown-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #eee;
    }
    
    .dropdown-item {
        padding: 0.5rem 1.25rem;
        transition: all 0.2s;
        color: #333;
    }
    
    .dropdown-item:hover, .dropdown-item:focus {
        background-color: #f8f9fa;
        color: #000;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 991.98px) {
        .nav-logo {
            font-size: 1.5rem;
        }
        
        .navbar-collapse {
            padding-top: 1rem;
        }
        
        .nav-search {
            margin-top: 1rem;
            width: 100%;
        }
        
        /* Mobile-specific dropdown improvements */
        .dropdown-menu {
            position: absolute;
            width: 100%;
            max-width: 280px;
            right: 0;
            left: auto;
        }
        
        .dropdown-item {
            padding: 0.75rem 1.25rem;
        }
    }
    
    @media (min-width: 992px) {
        .nav-search {
            width: 100%;
            margin: 0 1.5rem;
        }
        
        .nav-link {
            padding: 0.5rem 1.25rem;
        }
        
        .dropdown-menu {
            min-width: 280px;
        }
    }
</style>