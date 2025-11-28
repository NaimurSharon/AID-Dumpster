<nav class="admin-navbar navbar navbar-expand-lg navbar-light bg-white">
    <div class="container-fluid">
        <button class="btn btn-link me-3" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="d-flex align-items-center ms-auto">
            <div class="dropdown user-dropdown">
                <a class="nav-link dropdown-toggle user-profile" href="#" role="button" 
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar me-2">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=323232&color=e8e5de" 
                             alt="{{ Auth::user()->name }}" class="rounded-circle">
                    </div>
                    <span class="user-name d-none d-md-inline">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="dropdown-header">
                        <h6>{{ Auth::user()->name }}</h6>
                        <small>Administrator</small>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{route('admin.profile.edit')}}">
                            <i class="fas fa-user me-2"></i> Profile
                        </a>
                    </li>
                    <!--<li>-->
                    <!--    <a class="dropdown-item" href="#">-->
                    <!--        <i class="fas fa-cog me-2"></i> Settings-->
                    <!--    </a>-->
                    <!--</li>-->
                    <!--<li>-->
                    <!--    <a class="dropdown-item" href="#">-->
                    <!--        <i class="fas fa-envelope me-2"></i> Messages-->
                    <!--        <span class="badge bg-primary float-end">5</span>-->
                    <!--    </a>-->
                    <!--</li>-->
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
<style>
    .user-avatar img{
        width:2rem;
    }
    .user-dropdown .nav-link {
        display: flex;
        align-items: center;
        color: #323232;
        padding: 0.5rem;
    }
    
    .notifications-dropdown .nav-link {
        position: relative;
        color: #323232;
        padding: 0.5rem;
    }
    
    .notification-menu .dropdown-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 1rem;
        background-color: #f9f9f9;
        border-bottom: 1px solid #e8e5de;
    }
    
    .user-dropdown .nav-link {
        display: flex;
        align-items: center;
        color: #323232;
        padding: 0.5rem;
    }
    
    .dropdown-menu {
        border: 1px solid #e8e5de;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .dropdown-header {
        padding: 0.5rem 1rem;
    }
    
    .dropdown-header h6 {
        margin-bottom: 0.25rem;
        color: #323232;
    }
    
    .dropdown-header small {
        color: #b6a08a;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        color: #323232;
        display: flex;
        align-items: center;
        transition: all 0.2s;
    }
    
    .dropdown-item:hover {
        background-color: #f5f5f5;
        color: #323232;
    }
    
    .dropdown-item i {
        width: 20px;
        text-align: center;
        margin-right: 0.75rem;
        color: #b6a08a;
    }
    
    .dropdown-divider {
        border-color: #e8e5de;
        margin: 0.5rem 0;
    }
    @media (max-width: 768px) {
        .navbar-brand {
            display: none;
        }
        
        .notifications-dropdown .dropdown-menu {
            width: 280px;
            right: -50px;
        }
    }
</style>