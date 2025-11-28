<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{route('home')}}">
            <span class="brand-text">{{ setting('app_name') }}</span>
            <span class="brand-underline"></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        
    </div>
</nav>

<style>
:root {
    --dark-grey: #323232;
    --cream-1: #d7ccbd;
    --cream-2: #e4ded4;
    --cream-3: #e8e5de;
    --cream-4: #f4f4ef;
    --taupe: #b6a08a;
    --pure-white: #FFFFFF;
}

.navbar {
    background-color: transparent !important;
    padding: 1.5rem 0;
    transition: all 0.3s ease;
}

.fixed-top {
    position: fixed;
    top: 0;
    right: 0;
    left: 0;
    z-index: 1030;
}

.navbar.scrolled {
    background-color: rgba(50, 50, 50, 0.98) !important;
    padding: 0.75rem 0;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(5px);
}

.navbar-brand {
    color: var(--cream-1) !important;
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    position: relative;
    padding: 0.5rem 0;
    display: inline-block;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.brand-text {
    position: relative;
    z-index: 2;
}

.brand-underline {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: var(--cream-1);
    transform: scaleX(0);
    transform-origin: right;
    transition: transform 0.4s cubic-bezier(0.65, 0, 0.35, 1);
}

.navbar-brand:hover .brand-underline {
    transform: scaleX(1);
    transform-origin: left;
}

.navbar-toggler {
    display: none;
    border: none;
    padding: 0.5rem;
}

.navbar-toggler:focus {
    box-shadow: none;
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='white' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
}

/* Mobile Menu Styles */
.navbar-collapse {
    background-color: rgba(50, 50, 50, 0.98);
    backdrop-filter: blur(5px);
    padding: 1rem;
    margin-top: 1rem;
    border-radius: 8px;
}

.nav-link {
    padding: 0.75rem 1rem !important;
    font-weight: 500;
    position: relative;
    transition: all 0.3s ease;
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 1rem;
    right: 1rem;
    height: 1px;
    background-color: var(--taupe);
    transform: scaleX(0);
    transform-origin: right;
    transition: transform 0.3s ease;
}

.nav-link:hover::after {
    transform: scaleX(1);
    transform-origin: left;
}

.dropdown-menu {
    background-color: rgba(45, 45, 45, 0.95);
    border: 1px solid var(--taupe);
    margin-top: 0.5rem;
    border-radius: 6px;
}

.dropdown-item {
    color: var(--cream-3) !important;
    padding: 0.5rem 1.5rem !important;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background-color: rgba(214, 204, 189, 0.1) !important;
    color: var(--cream-1) !important;
}

.dropdown-divider {
    border-color: var(--taupe);
}

/* Responsive Adjustments */
@media (min-width: 992px) {
    .navbar-collapse {
        background-color: transparent !important;
        backdrop-filter: none;
        padding: 0;
        margin-top: 0;
    }
    
    .nav-item {
        margin-left: 1rem;
    }
    
    .dropdown-menu {
        margin-top: 0;
    }
}

@media (max-width: 576px) {
    .navbar-brand {
        font-size: 0.9rem;
    }
    
    .navbar {
        padding: 1rem 0;
    }
    
    .navbar.scrolled {
        padding: 0.5rem 0;
    }
}
</style>

<script>
// Add scroll effect to navbar
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Initialize Bootstrap dropdowns
document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.dropdown-toggle');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            if (window.innerWidth < 992) {
                e.preventDefault();
                const menu = this.nextElementSibling;
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            }
        });
    });
});
</script>