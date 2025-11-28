<div class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header p-3 d-flex align-items-center">
        <div class="sidebar-logo me-3">
            <i class="fas fa-crown text-gold"></i>
        </div>
        <h5 class="mb-0">{{ setting('app_name') }}</h5>
    </div>
    <hr class="sidebar-divider my-0 bg-secondary">
    <div class="sidebar-body">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}" href="{{route('admin.dashboard')}}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            <!-- Service Management -->
            <!--<li class="nav-item">-->
            <!--    <a class="nav-link {{ Route::is('admin.services.index') ? 'active' : '' }}" href="{{route('admin.services.index')}}">-->
            <!--        <i class="fas fa-concierge-bell me-2"></i> Services-->
            <!--    </a>-->
            <!--</li>-->
            
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.service-areas.index') ? 'active' : '' }}" href="{{ route('admin.service-areas.index') }}">
                    <i class="fas fa-map-marker-alt me-2"></i> Service Areas
                </a>
            </li>
            
            <!-- Service Management -->
            <!--<li class="nav-item">-->
            <!--    <a class="nav-link {{ Route::is('admin.projects') ? 'active' : '' }}" href="{{route('admin.projects.index')}}">-->
            <!--        <i class="fas fa-list me-2"></i> All Projects-->
            <!--    </a>-->
            <!--</li>-->

            <li class="nav-item">
                @php
                    // Get the count of 'new' estimator leads
                    $newEstimatorLeadsCount = App\Models\EstimatorLead::where('status', 'new')->count();
                @endphp
                <a class="nav-link {{ Route::is('admin.estimator-leads.index') ? 'active' : '' }}" href="{{ route('admin.estimator-leads.index') }}">
                    <i class="fas fa-clipboard-list me-2"></i> Estimator Leads
                    @if($newEstimatorLeadsCount > 0)
                        <span class="badge bg-danger ms-2">{{ $newEstimatorLeadsCount }}</span> <!-- Badge to show the count -->
                    @endif
                </a>
            </li>
            
            <!-- Contact Leads Menu -->
            <li class="nav-item">
                @php
                    // Get the count of 'new' contact leads
                    $newContactLeadsCount = App\Models\ContactLead::where('status', 'new')->count();
                @endphp
                <a class="nav-link {{ Route::is('admin.contact-leads.index') ? 'active' : '' }}" href="{{ route('admin.contact-leads.index') }}">
                    <i class="fas fa-envelope me-2"></i> Contact Leads
                    @if($newContactLeadsCount > 0)
                        <span class="badge bg-danger ms-2">{{ $newContactLeadsCount }}</span>
                    @endif
                </a>
            </li>
            
            <!-- Content Management -->
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center 
                    {{ Route::is('admin.blogs*') || Route::is('admin.pages*') ? 'active' : '' }}" 
                    data-bs-toggle="collapse" href="#contentMenu" role="button" 
                    aria-expanded="{{ Route::is('admin.blogs*') || Route::is('admin.pages*') ? 'true' : 'false' }}" 
                    aria-controls="contentMenu">
                    <div>
                        <i class="fas fa-file-alt me-2"></i> Content
                    </div>
                    <i class="fas fa-chevron-down transition" style="transition: transform 0.3s;" id="contentMenuArrow"></i>
                </a>
                <div class="collapse {{ Route::is('admin.blogs*') || Route::is('admin.pages*') ? 'show' : '' }}" id="contentMenu">
                    <ul class="nav flex-column ms-3">
                        <!-- Blog Management -->
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('admin.blogs.index') ? 'active' : '' }}" href="{{ route('admin.blogs.index') }}">
                                <i class="fas fa-blog me-2"></i> Blog Posts
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('admin.blog-categories.index') ? 'active' : '' }}" href="{{ route('admin.blog-categories.index') }}">
                                <i class="fas fa-folder me-2"></i> Blog Categories
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('admin.author.index') ? 'active' : '' }}" href="{{ route('admin.author.index') }}">
                                <i class="fas fa-user-edit me-2"></i> Authors
                            </a>
                        </li>
                        
                        <!-- Pages -->
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('admin.page.index') ? 'active' : '' }}" href="{{ route('admin.page.index') }}">
                                <i class="fas fa-file me-2"></i> Pages
                            </a>
                        </li>
                        
                        <!-- FAQs -->
                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link ">-->
                        <!--        <i class="fas fa-question-circle me-2"></i> FAQs-->
                        <!--    </a>-->
                        <!--</li>-->
                        
                    </ul>
                </div>
            </li>
            
            <!-- Website Settings -->
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center 
                    {{ Route::is('admin.gallery-items.index') || Route::is('admin.partners.index') || Route::is('admin.areas.index') || Route::is('admin.how-we-work.index') || Route::is('admin.faqs.index') ? 'active' : '' }}" 
                    data-bs-toggle="collapse" href="#websiteSettingsMenu" role="button" 
                    aria-expanded="{{ Route::is('admin.gallery-items.index') || Route::is('admin.partners.index') || Route::is('admin.areas.index') || Route::is('admin.how-we-work.index') || Route::is('admin.faqs.index') ? 'true' : 'false' }}" 
                    aria-controls="websiteSettingsMenu">
                    <div>
                        <i class="fas fa-tools me-2"></i> Website Settings
                    </div>
                    <i class="fas fa-chevron-down transition" id="websiteSettingsMenuArrow"></i>
                </a>
                <div class="collapse {{ Route::is('admin.gallery-items.index') || Route::is('admin.partners.index') || Route::is('admin.areas.index') || Route::is('admin.how-we-work.index') || Route::is('admin.faqs.index') ? 'show' : '' }}" id="websiteSettingsMenu">
                    <ul class="nav flex-column ms-3">
                        <!-- Navigation Section -->
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('admin.navigation.index') ? 'active' : '' }}" href="{{ route('admin.navigation.index') }}">
                                <i class="fas fa-bars me-2"></i> View Navigation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('admin.home-page.edit') ? 'active' : '' }}" href="{{ route('admin.home-page.edit', 1) }}">
                                <i class="fas fa-home me-2"></i> Home Edit
                            </a>
                        </li>
                        
                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link {{ Route::is('admin.homepage-services.index') ? 'active' : '' }}" href="{{ route('admin.homepage-services.index') }}">-->
                        <!--        <i class="fas fa-th-large me-2"></i> Homepage Services-->
                        <!--    </a>-->
                        <!--</li>-->

                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link {{ Route::is('admin.gallery-items.index') ? 'active' : '' }}" href="{{ route('admin.gallery-items.index') }}">-->
                        <!--        <i class="fas fa-images me-2"></i> View Gallery Items-->
                        <!--    </a>-->
                        <!--</li>-->
                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link {{ Route::is('admin.partners.index') ? 'active' : '' }}" href="{{ route('admin.partners.index') }}">-->
                        <!--        <i class="fas fa-handshake me-2"></i> View Partners-->
                        <!--    </a>-->
                        <!--</li>-->
                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link {{ Route::is('admin.how-we-work.index') ? 'active' : '' }}" href="{{ route('admin.how-we-work.index') }}">-->
                        <!--        <i class="fas fa-cogs me-2"></i> View How We Work-->
                        <!--    </a>-->
                        <!--</li>-->
                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link {{ Route::is('admin.faqs.index') ? 'active' : '' }}" href="{{ route('admin.faqs.index') }}">-->
                        <!--        <i class="fas fa-question-circle me-2"></i> View FAQs-->
                        <!--    </a>-->
                        <!--</li>-->
                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link {{ Route::is('admin.testimonials.index') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}">-->
                        <!--        <i class="fas fa-comment-dots me-2"></i> View Testimonials-->
                        <!--    </a>-->
                        <!--</li>-->
                        <!-- Footer Section -->
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('admin.footer.index') ? 'active' : '' }}" href="{{ route('admin.footer.index') }}">
                                <i class="fas fa-columns me-2"></i> View Footer
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- System Management -->
            <li class="nav-item">
                <a class="nav-link d-flex justify-content-between align-items-center 
                    {{ Route::is('admin.settings*') || Route::is('admin.connects*') ? 'active' : '' }}" 
                    data-bs-toggle="collapse" href="#systemMenu" role="button" 
                    aria-expanded="{{ Route::is('admin.settings*') || Route::is('admin.connects*') ? 'true' : 'false' }}" 
                    aria-controls="systemMenu">
                    <div>
                        <i class="fas fa-cog me-2"></i> System
                    </div>
                    <i class="fas fa-chevron-down transition" style="transition: transform 0.3s;" id="systemMenuArrow"></i>
                </a>
                <div class="collapse" id="systemMenu">
                    <ul class="nav flex-column ms-3">
                        
                        <li class="nav-item">
                            <a class="nav-link {{ Route::is('admin.settings.index') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                                <i class="fas fa-sliders-h me-2"></i> Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            
            <!-- User Management -->
            <!--<li class="nav-item">-->
            <!--    <a class="nav-link d-flex justify-content-between align-items-center -->
            <!--        {{ Route::is('admin.users*') ? 'active' : '' }}" -->
            <!--        data-bs-toggle="collapse" href="#userMenu" role="button" -->
            <!--        aria-expanded="{{ Route::is('admin.users*') ? 'true' : 'false' }}" -->
            <!--        aria-controls="userMenu">-->
            <!--        <div>-->
            <!--            <i class="fas fa-users me-2"></i> User Management-->
            <!--        </div>-->
            <!--        <i class="fas fa-chevron-down transition" style="transition: transform 0.3s;" id="userMenuArrow"></i>-->
            <!--    </a>-->
            <!--    <div class="collapse {{ Route::is('admin.users*') ? 'show' : '' }}" id="userMenu">-->
            <!--        <ul class="nav flex-column ms-3">-->
                        <!--<li class="nav-item">-->
                        <!--    <a class="nav-link" href="#">-->
                        <!--        <i class="fas fa-user-plus me-2"></i> Add User-->
                        <!--    </a>-->
                        <!--</li>-->
                        <!--<li class="nav-item">-->
                            <!--<a class="nav-link  Route::is('admin.roles.index') ? 'active' : '' " >-->
                        <!--        <a class="nav-link" href="#">-->
                        <!--        <i class="fas fa-user-shield me-2"></i> Roles & Permissions-->
                        <!--    </a>-->
                        <!--</li>-->
                        <!-- Profile & Logout -->
            <!--            <li class="nav-item">-->
            <!--                <a class="nav-link {{ Route::is('admin.profile.edit') ? 'active' : '' }}" href="{{route('admin.profile.edit')}}">-->
            <!--                    <i class="fas fa-user me-2"></i> Profile-->
            <!--                </a>-->
            <!--            </li>-->
            <!--        </ul>-->
            <!--    </div>-->
            <!--</li>-->

            <!-- Profile & Logout -->
            <!--<li class="nav-item">-->
            <!--    <a class="nav-link {{ Route::is('admin.profile.edit') ? 'active' : '' }}" href="{{route('admin.profile.edit')}}">-->
            <!--        <i class="fas fa-user me-2"></i> Profile-->
            <!--    </a>-->
            <!--</li>-->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
.admin-sidebar {
    width: 280px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    color: #ecf0f1;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar-header {
    padding: 1.5rem 1rem;
    flex-shrink: 0;
}

.sidebar-logo {
    width: 36px;
    height: 36px;
    background-color: rgba(255,255,255,0.1);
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
    overflow-y: auto;
    padding: 1rem 0;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE 10+ */
}

.sidebar-body::-webkit-scrollbar {
    display: none; /* Chrome, Safari */
}


.sidebar-body::-webkit-scrollbar-track {
    background: #f5f5f5;
}

.sidebar-body::-webkit-scrollbar-thumb {
    background-color: #f5f5f5;
    border-radius: 6px;
}

.nav-link {
    color: #bdc3c7;
    padding: 0.75rem 1.5rem;
    border-left: 3px solid transparent;
    transition: all 0.3s;
    display: flex;
    align-items: center;
}

.nav-link:hover {
    background-color: rgba(255,255,255,0.05);
    color: #ecf0f1;
}

.nav-link.active {
    background-color: rgba(255, 255, 255, 0.1);
    color: #f5f5f5; /* Light whitish color */
    border-left-color: #f5f5f5;
    font-weight: 500;
}

.nav-link i {
    width: 20px;
    text-align: center;
    margin-right: 0.75rem;
}

.nav-link:focus, .nav-link:hover {
    color: white!important;
}

.sidebar-divider {
    border-color: rgba(255,255,255,0.1);
}

.collapse {
    background-color: rgba(0,0,0,0.1);
}

.nav-link .transition {
    font-size: 0.8rem;
}

/* Animation for menu arrows */
.transition {
    transition: transform 0.3s ease;
}

/* Active state for dropdown arrows */
.collapse.show + .nav-link .transition {
    transform: rotate(180deg);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all menu arrows
    const initMenuArrow = (menuId, arrowId) => {
        const menu = document.getElementById(menuId);
        const arrow = document.getElementById(arrowId);
        
        if (menu && arrow) {
            if (menu.classList.contains('show')) {
                arrow.style.transform = 'rotate(180deg)';
            }
            
            menu.addEventListener('show.bs.collapse', () => {
                arrow.style.transform = 'rotate(180deg)';
            });
            
            menu.addEventListener('hide.bs.collapse', () => {
                arrow.style.transform = 'rotate(0deg)';
            });
        }
    };

    // Initialize all menu arrows
    initMenuArrow('userMenu', 'userMenuArrow');
    initMenuArrow('contractorMenu', 'contractorMenuArrow');
    initMenuArrow('serviceMenu', 'serviceMenuArrow');
    initMenuArrow('projectMenu', 'projectMenuArrow');
    initMenuArrow('bookingMenu', 'bookingMenuArrow');
    initMenuArrow('contentMenu', 'contentMenuArrow');
    initMenuArrow('systemMenu', 'systemMenuArrow');
});
</script>