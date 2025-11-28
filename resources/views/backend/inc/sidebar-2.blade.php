<div class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header p-3 d-flex align-items-center">
        <div class="sidebar-logo me-3">
            <i class="fas fa-crown text-gold"></i>
        </div>
        <h5 class="mb-0">Elite Events</h5>
    </div>
    <hr class="sidebar-divider my-0 bg-secondary">
    <div class="sidebar-body">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="#">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-users me-2"></i> Members
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-user-tie me-2"></i> Providers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-concierge-bell me-2"></i> Services
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-blog me-2"></i> Blog
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-calendar-check me-2"></i> Bookings
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-quote-left me-2"></i> Testimonials
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-cog me-2"></i> Settings
                </a>
            </li>
        </ul>
    </div>
    <div class="sidebar-footer p-3">
        <small class="text-muted">Version 1.0.0</small>
    </div>
</div>

<style>
.admin-sidebar {
    width: 280px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background-color: #323232;
    color: #FFFFFF;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    overflow-y: hidden; /* Remove scrollbar */
}

.sidebar-header {
    background-color: #323232;
}

.sidebar-logo {
    width: 36px;
    height: 36px;
    background-color: rgba(182, 160, 138, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.text-gold {
    color: #b6a08a;
}

.sidebar-body {
    flex: 1;
    overflow-y: auto; /* Changed to auto to prevent scrolling */
    padding: 1rem 0;
}

.sidebar-body::-webkit-scrollbar {
    width: 0; /* Hide scrollbar for Chrome/Safari */
}

.sidebar-body {
    scrollbar-width: none; /* Hide scrollbar for Firefox */
}

.nav-link {
    color: #e8e5de;
    padding: 0.75rem 1.5rem;
    border-left: 3px solid transparent;
    transition: all 0.3s;
    display: flex;
    align-items: center;
}

.nav-link:hover {
    background-color: rgba(182, 160, 138, 0.1);
    color: #d7ccbd;
}

.nav-link.active {
    background-color: rgba(182, 160, 138, 0.2);
    color: #b6a08a;
    border-left-color: #b6a08a;
    font-weight: 500;
}

.nav-link i {
    width: 20px;
    text-align: center;
    color: #e4ded4;
}

.sidebar-footer {
    background-color: #323232;
    border-top: 1px solid rgba(182, 160, 138, 0.2);
}

.text-muted {
    color: #b6a08a !important;
}

.sidebar-divider {
    border-color: #b6a08a;
    opacity: 0.2;
}
</style>