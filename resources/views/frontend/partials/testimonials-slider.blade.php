@php
    $testimonials = \App\Models\Testimonial::approved()
        ->ordered()
        ->limit(4)
        ->get();
@endphp

@if($testimonials->count() > 0)
<section class="testimonials-section section-padding py-5" style="background: linear-gradient(rgba(26, 54, 93, 0.05), rgba(26, 54, 93, 0.05));">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2 class="section-heading">What Our Customers Say</h2>
            <p class="text-muted">Don't just take our word for it - hear from our satisfied clients</p>
        </div>

        <div class="testimonials-slider">
            <div class="swiper testimonialsSwiper">
                <div class="swiper-wrapper">
                    @foreach($testimonials as $testimonial)
                    <div class="swiper-slide">
                        <div class="testimonial-card">
                            <div class="testimonial-content">
                                <!-- Quote Icon -->
                                <div class="quote-icon">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                
                                <!-- Rating Stars -->
                                <div class="rating mb-4">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                                
                                <!-- Testimonial Text -->
                                <p class="testimonial-text">"{{ $testimonial->content }}"</p>
                                
                                <!-- Client Info -->
                                <div class="client-info">
                                    @if($testimonial->featured_image)
                                    <div class="client-avatar">
                                        <img src="{{ asset('storage/' . $testimonial->featured_image) }}" 
                                             alt="{{ $testimonial->client_name }}" 
                                             class="img-fluid">
                                    </div>
                                    @else
                                    <div class="client-avatar placeholder">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    @endif
                                    
                                    <div class="client-details">
                                        <h5 class="client-name mb-1">{{ $testimonial->client_name }}</h5>
                                        @if($testimonial->client_company)
                                        <p class="client-company mb-1">{{ $testimonial->client_company }}</p>
                                        @endif
                                        @if($testimonial->project_type)
                                        <small class="project-type">{{ $testimonial->project_type }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Navigation Buttons -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                
                <!-- Pagination -->
                <div class="swiper-pagination"></div>
            </div>
        </div>

        <!-- CTA Button -->
        <div class="text-center mt-5">
            <a href="{{ route('testimonials.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-comments me-2"></i>Read More Testimonials
            </a>
        </div>
    </div>
</section>

<!-- Swiper JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
.testimonials-section {
    position: relative;
}

.section-heading {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1a365d;
    margin-bottom: 1rem;
}

.testimonials-slider {
    position: relative;
    padding: 0 50px;
}

.testimonial-card {
    background: white;
    border-radius: 15px;
    padding: 3rem 2.5rem;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
}

.quote-icon {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 3rem;
    color: #1a365d;
    opacity: 0.1;
}

.rating {
    font-size: 1.2rem;
}

.rating .fa-star.text-warning {
    color: #f59e0b !important;
}

.testimonial-text {
    font-size: 1.1rem;
    line-height: 1.7;
    color: #4a5568;
    font-style: italic;
    margin-bottom: 2rem;
}

.client-info {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e2e8f0;
}

.client-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #1a365d;
    flex-shrink: 0;
}

.client-avatar.placeholder {
    background: linear-gradient(45deg, #1a365d, #2d3748);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.client-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.client-details h5 {
    color: #1a365d;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.client-company {
    color: #718096;
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.project-type {
    font-size: 0.8rem;
    font-weight: 500;
    background: #e2e8f0;
    padding: 0.2rem 0.8rem;
    border-radius: 15px;
    color: #4a5568;
}

/* Swiper Styles */
.swiper {
    width: 100%;
    height: 100%;
}

.swiper-slide {
    display: flex;
    justify-content: center;
    align-items: center;
}

.swiper-button-next,
.swiper-button-prev {
    color: #1a365d;
    background: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.swiper-button-next::after,
.swiper-button-prev::after {
    font-size: 1.2rem;
    font-weight: bold;
}

.swiper-button-next:hover,
.swiper-button-prev:hover {
    background: #1a365d;
    color: white;
    transform: scale(1.1);
}

.swiper-pagination-bullet {
    width: 12px;
    height: 12px;
    background: #cbd5e0;
    opacity: 1;
    transition: all 0.3s ease;
}

.swiper-pagination-bullet-active {
    background: #1a365d;
    transform: scale(1.2);
}

/* Responsive Design */
@media (max-width: 768px) {
    .testimonials-slider {
        padding: 0 30px;
    }
    
    .testimonial-card {
        padding: 2rem 1.5rem;
    }
    
    .quote-icon {
        font-size: 2rem;
        top: 15px;
        right: 20px;
    }
    
    .testimonial-text {
        font-size: 1rem;
    }
    
    .client-info {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .swiper-button-next,
    .swiper-button-prev {
        width: 40px;
        height: 40px;
    }
    
    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 1rem;
    }
    
    .section-heading {
        font-size: 2rem;
    }
}

@media (max-width: 576px) {
    .testimonials-slider {
        padding: 0 20px;
    }
    
    .testimonial-card {
        padding: 1.5rem 1rem;
    }
}

/* Slide Animation */
.swiper-slide {
    opacity: 0.5;
    transform: scale(0.9);
    transition: all 0.5s ease;
}

.swiper-slide-active {
    opacity: 1;
    transform: scale(1);
}

.swiper-slide-prev,
.swiper-slide-next {
    opacity: 0.7;
    transform: scale(0.95);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Swiper
    const testimonialsSwiper = new Swiper('.testimonialsSwiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 6000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            768: {
                slidesPerView: 1,
                spaceBetween: 30,
            },
            992: {
                slidesPerView: 1,
                spaceBetween: 40,
            }
        },
        speed: 800,
    });

    // Pause autoplay on hover
    const swiperContainer = document.querySelector('.testimonialsSwiper');
    if (swiperContainer) {
        swiperContainer.addEventListener('mouseenter', function() {
            testimonialsSwiper.autoplay.stop();
        });
        
        swiperContainer.addEventListener('mouseleave', function() {
            testimonialsSwiper.autoplay.start();
        });
    }
});
</script>
@endif