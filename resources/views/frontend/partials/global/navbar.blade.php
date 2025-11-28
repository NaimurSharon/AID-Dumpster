@php
    use App\Models\NavigationItem;
    use App\Models\NavigationSetting;
    
    $navSettings = NavigationSetting::first();
    $navItems = NavigationItem::with('children')
        ->whereNull('parent_id')
        ->where('location', 'header')
        ->where('is_active', true)
        ->orderBy('order')
        ->get();
        
    $buttonItem = NavigationItem::where('type', 'button')->where('is_active', true)->first();
@endphp

<!--top bar -->
<!--<div class="top-bar">-->
<!--    <div class="container">-->
<!--        <div class="d-flex justify-content-between align-items-center">-->
<!--             Social Links -->
<!--            <div class="social-links">-->
<!--            </div>-->
            
<!--             Contact Info - Hidden on mobile -->
<!--            <div class="contact-info d-none d-md-flex align-items-center">-->
                @php
                    $socialLinks = [
                        'facebook_url' => 'facebook',
                        'twitter_url' => 'twitter',
                        'instagram_url' => 'instagram',
                        'linkedin_url' => 'linkedin',
                        'pinterest_url' => 'pinterest',
                        'youtube_url' => 'youtube',
                        'tiktok_url' => 'tiktok'
                    ];
                @endphp
                
                
                @if(!empty(setting('whatsapp_number')))
                    <!--<a href="https://wa.me/{{ setting('whatsapp_number') }}" target="_blank" class="whatsapp-link">-->
                    <!--    <i class="fab fa-whatsapp me-1"></i> WhatsApp-->
                    <!--</a>-->
                @endif
                
                 <!--Button moved from navbar -->
                @if($buttonItem)
                    <!--<a class="btn quote-btn ml-4" -->
                    <!--   href="{{ $buttonItem->url ?? '#' }}"-->
                    <!--   style="background-color: {{ $navSettings->button_background_color ?? '#E2EED1' }}; color: {{ $navSettings->button_text_color ?? '#1a365d' }};">-->
                    <!--    {{ $buttonItem->title }}-->
                    <!--</a>-->
                @endif
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container d-flex align-items-center justify-content-between">
        <!-- Navbar Brand -->
        <a class="navbar-brand" href="{{ route('home') }}">
            @if(!empty(setting('app_logo')))
                <img src="{{ asset('public/storage/' . setting('app_logo')) }}" class="brand-logo" alt="Logo">
            @else
                {{ $navSettings->brand_text ?? setting('app_name') }}
                @if($navSettings->brand_highlight_text)
                    <span style="color: {{ $navSettings->brand_highlight_color ?? '#d4a63a' }};">
                        {{ $navSettings->brand_highlight_text }}
                    </span>
                @endif
            @endif
        </a>

        <!-- Navbar Menu (Call for Pricing, Social Links, and Quote Button) -->
        <div class='d-flex align-items-center navbar-content'>
            <!-- Call for Pricing and Availability Section -->
            <div class="pricing-availability me-3">
                <div class="call-text">
                    Call for Pricing and Availability
                </div>
                @if(!empty(setting('phone_number')))
                    <a href="tel:{{ setting('phone_number') }}" class="phone-link">
                        {{ setting('phone_number') }}
                    </a>
                @endif
            </div>

            <!-- Social Links -->
            <div class="social-links me-3">
                @foreach($socialLinks as $key => $platform)
                    @if(!empty(setting($key)))
                        <a href="{{ setting($key) }}" target="_blank" class="social-link me-2">
                            <i class="fab fa-{{ $platform }}"></i>
                        </a>
                    @endif
                @endforeach
            </div>

            <!-- Quote Button -->
            @if($buttonItem)
                <a class="btn quote-btn" 
                   href="{{ $buttonItem->url ?? '#' }}"
                   style="background-color: {{ $navSettings->button_background_color ?? '#E2EED1' }}; color: {{ $navSettings->button_text_color ?? '#1a365d' }};">
                    {{ $buttonItem->title }}
                </a>
            @endif
        </div>
    </div>
</nav>

<style>
/* ===================== TOP BAR ===================== */
.top-bar {
    background-color: white;
    color: #1a365d;
    font-size: 0.9rem;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 3rem;
    right: 0;
    z-index: 1040;
    transition: all 0.3s ease;
    height: 38px;
    display: flex;
    align-items: center;
}
.top-bar.scrolled {
    opacity: 0;
    visibility: hidden;
    height: 0;
    overflow: hidden;
}

/* ===================== NAVBAR ===================== */
.navbar {
    transition: all 0.3s ease;
    background-color: white;
    position: fixed;
    top: 0;
    padding: 1rem 2rem;
    left: 0;
    right: 0;
    z-index: 1030;
    border-bottom: 1px solid #eaeaea;
}
.navbar.scrolled {
    padding: 0.7rem 2rem;
    background-color: #f8f9fa !important;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

/* Logo */
.brand-logo {
    height: 70px;
    transition: all 0.3s ease;
}
.navbar.scrolled .brand-logo {
    height: 50px;
}
.navbar-brand {
    font-family: 'Montserrat', sans-serif;
    font-weight: 700;
    font-size: 2rem;
    color: #1a365d !important;
    display: flex;
    align-items: center;
    margin: 0;
    flex-shrink: 0;
}

/* Navbar Content */
.navbar-content {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    flex-shrink: 0;
}

.pricing-availability {
    border-right: 1px solid #e0e0e0;
    padding-right: 1.5rem;
    margin-right: 1.5rem;
    text-align: right;
}

.call-text {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1a365d;
    line-height: 1.2;
    margin-bottom: 2px;
    white-space: nowrap;
}

.phone-link {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1a365d;
    text-decoration: none;
    transition: color 0.3s;
    white-space: nowrap;
}
.phone-link:hover {
    color: #028EFF;
}

/* Social Links */
.social-link {
    color: #1a365d;
    transition: color 0.3s;
    text-decoration: none;
    font-size: 1.3rem;
}
.social-link:hover {
    color: #028EFF;
}

/* Quote Button */
.quote-btn {
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: 600;
    transition: all 0.3s;
    background-color: #d4a63a;
    color: #1a365d;
    white-space: nowrap;
}
.quote-btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

/* ===================== MOBILE ===================== */
@media (max-width: 991.98px) {
    .navbar {
        padding: 0.8rem 1rem;
    }

    .navbar .container {
        flex-wrap: wrap;
        gap: 1rem;
    }

    .navbar-brand {
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .brand-logo {
        height: 45px;
    }

    .navbar-content {
        width: 100%;
        justify-content: space-between;
        order: 2;
        margin-top: 0.5rem;
        padding-top: 0.5rem;
        border-top: 1px solid #eaeaea;
    }

    .pricing-availability {
        border-right: 1px solid #e0e0e0;
        text-align: left;
        flex: 1;
    }

    .call-text {
        font-size: 0.8rem;
    }

    .phone-link {
        font-size: 1rem;
    }

    .social-links {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .social-link {
        font-size: 1.1rem;
    }

    .quote-btn {
        padding: 8px 12px;
        font-size: 0.9rem;
    }
}

@media (max-width: 767.98px) {
    .navbar {
        padding: 0.6rem 0.8rem;
    }

    .navbar-brand {
        font-size: 1.3rem;
    }

    .brand-logo {
        height: 40px;
    }

    .navbar-content {
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .pricing-availability {
        min-width: 100%;
        text-align: center;
        order: 1;
        border-right: none;
        padding-right: 0;
        margin-right: 0;
    }

    .social-links {
        order: 2;
        justify-content: center;
        flex: 1;
    }

    .quote-btn {
        order: 3;
        flex-shrink: 0;
    }
}

@media (max-width: 575.98px) {
    .navbar {
        padding: 0.5rem;
    }

    .navbar-brand {
        font-size: 1.1rem;
    }

    .brand-logo {
        height: 35px;
    }

    .navbar-content {
        gap: 0.5rem;
    }

    .call-text {
        font-size: 0.75rem;
    }

    .phone-link {
        font-size: 0.9rem;
    }

    .social-link {
        font-size: 1rem;
    }

    .quote-btn {
        padding: 6px 10px;
        font-size: 0.8rem;
    }
}

@media (max-width: 400px) {
    .navbar .container {
        flex-direction: column;
        gap: 0.5rem;
    }

    .navbar-content {
        order: 1;
        margin-top: 0;
        padding-top: 0;
        border-top: none;
        flex-direction: column;
        gap: 0.8rem;
        width: 100%;
    }

    .pricing-availability {
        order: 1;
        text-align: center;
    }

    .social-links {
        order: 2;
        justify-content: center;
    }

    .quote-btn {
        order: 3;
        width: 100%;
        text-align: center;
    }
}

</style>

<!-- Fixed JavaScript for navbar behavior -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.querySelector('.navbar');
        const topBar = document.querySelector('.top-bar');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                if (topBar) {
                    topBar.classList.add('scrolled');
                }
            } else {
                navbar.classList.remove('scrolled');
                if (topBar) {
                    topBar.classList.remove('scrolled');
                }
            }
        });
        
        // Trigger scroll event on page load to set initial state
        window.dispatchEvent(new Event('scroll'));
    });
</script>