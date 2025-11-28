@extends('layouts.frontend')

@section('title', 'About Us')

@section('content')
@php
    $about = App\Models\AboutPage::first();
@endphp

@if($about)

<div class="about-container">
    <!-- Hero Section -->
    <div class="about-hero" style="background: url('{{ asset('public/storage/' . $about->hero_image) }}') top/cover no-repeat;">
               <!--<div class="hero-overlay"></div>-->
        <div class="hero-content-1">
            <h1 class="about-title theSeason">Embrace the 'AID Way'</h1>
            <div class="about-intro">
                {{ $about->intro ?? 'Discover our story and philosophy' }}
            </div>
            <a href="{{ route('cost-estimator') }}" class="btn btn-primary rounded mt-4">Get a Quick Quote</a>
        </div>
    </div>
    
    <!-- About Us Section -->
    <div class="mission-section" data-aos="fade-up">
        <div class="container">
            <div class="mission-content">
                <div class="mission-text">
                    <h2 class="section-heading">{{ $about->title ?? 'AID Roofing' }}</h2>
                    <div class="about-text">
                        {!! $about->content ?? '<p>Our philosophy is built on excellence and attention to detail.</p>' !!}
                    </div>
                </div>
                <div class="mission-image">
                    <img src="{{ asset('public/storage/' .  $about->mission_image) }}" alt="AID Roofing Team" class="about-image">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Why We're Different Section -->
    <div class="different-section" data-aos="fade-up">
        <div class="container">
            <h2 class="section-heading">Why Choose AID Roofing</h2>
            <div class="different-grid">
                @php
                    $whyDifferent = is_array($about->why_different) ? $about->why_different : json_decode($about->why_different, true);
                @endphp
                
                @if(!empty($whyDifferent))
                    @foreach($whyDifferent as $item)
                    <div class="different-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="card-icon">
                            <i class="fas {{ $item['icon'] ?? 'fa-star' }}"></i>
                        </div>
                        <h3 class="card-title">{{ $item['title'] ?? 'Our Difference' }}</h3>
                        <p class="card-text">{!! $item['content'] ?? '<p>What sets us apart</p>' !!}</p>
                    </div>
                    @endforeach
                @else
                    <!-- Fallback content if why_different is empty -->
                    <div class="different-card" data-aos="fade-up">
                        <div class="card-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="card-title">Quality Craftsmanship</h3>
                        <p class="card-text">We take pride in our attention to detail and commitment to excellence.</p>
                    </div>
                    <div class="different-card" data-aos="fade-up" data-aos-delay="100">
                        <div class="card-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3 class="card-title">Customer Satisfaction</h3>
                        <p class="card-text">Your happiness is our priority from start to finish.</p>
                    </div>
                    <div class="different-card" data-aos="fade-up" data-aos-delay="200">
                        <div class="card-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3 class="card-title">Expert Team</h3>
                        <p class="card-text">Our skilled professionals bring decades of experience to every project.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Our Vision Section -->
    @php
        $whoWeServe = is_array($about->who_we_serve) ? $about->who_we_serve : json_decode($about->who_we_serve, true);
    @endphp
    
    <div class="serve-section" data-aos="fade-up">
        <div class="serve-image" style="background: url('{{ $about->serve_image ?? asset('images/placeholders/serve-placeholder.jpg') }}') center/cover no-repeat;">
        </div>
        <div class="serve-content">
            <div class="container">
                <h2 class="section-heading">{{ $whoWeServe['title'] ?? 'Our Vision' }}</h2>
                <div class="about-text">{!! $whoWeServe['content'] ?? '<p>Description of our vision</p>' !!}</div>
            </div>
        </div>
    </div>

    <!-- Our Values Section -->
    @php
        $services = is_array($about->services) ? $about->services : json_decode($about->services, true);
    @endphp
    
    <div class="services-section" id="service" data-aos="fade-up">
        <div class="container">
            <h2 class="section-heading">{{ $services['title'] ?? 'Our Values' }}</h2>
            <div class="services-container">
                @if(!empty($services['items']))
                    @foreach($services['items'] as $service)
                    <div class="service-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                        <div class="service-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="service-details">
                            <p class="service-text">{!! $service['content'] ?? $service !!}</p>
                        </div>
                    </div>
                    @endforeach
                @else
                    <!-- Fallback content if services are empty -->
                    <div class="service-card" data-aos="fade-up">
                        <div class="service-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="service-details">
                            <p class="service-text">Quality workmanship in every project we undertake.</p>
                        </div>
                    </div>
                    <div class="service-card" data-aos="fade-up" data-aos-delay="50">
                        <div class="service-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="service-details">
                            <p class="service-text">Honest communication and transparency with our clients.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    @include('frontend.partials.warranty-section')

    <!-- Testimonial Section -->
    @php
        $footerText = is_array($about->footer_text) ? $about->footer_text : json_decode($about->footer_text, true);
    @endphp
    
    <div class="testimonial-section" data-aos="fade-up">
        <div class="container">
            <h2 class="section-heading">What Our Customers Say</h2>
            <div class="testimonial-card">
                <div class="testimonial-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <blockquote class="testimonial-quote">
                    "{{ $footerText['quote'] ?? 'Inspirational quote' }}"
                </blockquote>
                <div class="testimonial-author">
                    {{ $footerText['content'] ?? 'Customer name' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action Section -->
    @include('frontend.partials.c-t-a')
</div>
@else
    <div class="alert alert-warning">About page content not found</div>
@endif

<style>
    @import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap');
    /* Updated Color Variables */
    :root {
        --primary: #1a365d;
        --primary-light: #e8f0fe;
        --primary-dark: #0f2040;
        --secondary: #e9b949;
        --secondary-dark: #d4a63a;
        --dark: #222;
        --gray: #6c757d;
        --light-gray: #f8f9fa;
        --white: #fff;
        --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    /* Base Styles */
    .theSeason {
        font-family: 'TheSeasons', sans-serif;
        letter-spacing: 1px;
        color: var(--white);
    }

    .about-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 0;
        overflow: hidden;
        background-color: var(--white);
    }

    .section-heading {
        font-family: 'Nunito Sans', sans-serif;
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 2rem;
        position: relative;
        color: var(--primary-dark);
    }

    .section-heading:after {
        content: "";
        position: absolute;
        bottom: -10px;
        left: 0;
        width: 60px;
        height: 3px;
        background: var(--secondary);
    }

    .text-center .section-heading:after {
        left: 50%;
        transform: translateX(-50%);
    }

    .about-text {
        font-family: "Nunito Sans", sans-serif;
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--dark);
    }

    /* Hero Section */
    .about-hero {
        position: relative;
        min-height: 800px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: start;
        padding: 0 20px;
    }

    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(26, 54, 93, 0.85) 0%, rgba(15, 32, 64, 0.9) 100%);
    }

    .hero-content-1 {
        position: relative;
        z-index: 2;
        max-width: 1000px;
        padding: 40px;
    }

    .about-title {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        color: var(--white);
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        line-height: 1.2;
    }

    .about-intro {
        font-size: 1.5rem;
        line-height: 1.6;
        color: var(--white);
        margin-bottom: 2.5rem;
        font-weight: 400;
    }

    /* Mission Section */
    .mission-section {
        padding: 100px 0;
        background: var(--white);
    }

    .mission-content {
        display: flex;
        max-width: 1200px;
        margin: 0 auto;
        gap: 60px;
        align-items: center;
    }

    .mission-text {
        flex: 1;
    }

    .mission-image {
        flex: 1;
        position: relative;
    }

    .about-image {
        width: 100%;
        border-radius: 12px;
        transition: var(--transition);
    }

    /* Different Section */
    .different-section {
        padding: 100px 0;
        background: var(--light-gray);
    }

    .different-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 40px;
        max-width: 1200px;
        margin: 40px auto 0;
    }

    .different-card {
        background: var(--white);
        padding: 40px 30px;
        border-radius: 12px;
        border: 1px solid var(--primary-light);
        transition: var(--transition);
        box-shadow: var(--shadow);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .different-card:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: var(--secondary);
        transition: var(--transition);
    }

    .different-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .different-card:hover:before {
        width: 8px;
    }

    .card-icon {
        font-size: 3rem;
        color: var(--primary);
        margin-bottom: 25px;
        transition: var(--transition);
    }

    .different-card:hover .card-icon {
        transform: scale(1.1);
    }

    .card-title {
        font-family: 'Nunito Sans', sans-serif;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: var(--primary);
    }

    .card-text {
        font-size: 1.05rem;
        line-height: 1.7;
        color: var(--dark);
    }

    /* Serve Section */
    .serve-section {
        display: flex;
        min-height: 600px;
    }

    .serve-image {
        flex: 1;
        background: url('https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1740&q=80') center/cover no-repeat;
    }

    .serve-content {
        flex: 1;
        padding: 80px;
        background: var(--primary);
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
    }

    .serve-content:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        z-index: 0;
    }

    .serve-content .container {
        position: relative;
        z-index: 1;
    }

    .serve-content .section-heading,
    .serve-content .about-text {
        color: var(--white);
    }

    .serve-content .section-heading:after {
        background: var(--secondary);
    }

    /* Services Section */
    .services-section {
        padding: 100px 0;
        background: var(--white);
    }

    .services-container {
        max-width: 1000px;
        margin: 40px auto 0;
    }

    .service-card {
        display: flex;
        align-items: flex-start;
        gap: 30px;
        padding: 35px;
        margin-bottom: 25px;
        background: var(--light-gray);
        border-radius: 12px;
        border-left: 5px solid var(--secondary);
        transition: var(--transition);
        box-shadow: var(--shadow);
    }

    .service-card:hover {
        transform: translateX(10px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }

    .service-icon {
        font-size: 2rem;
        color: var(--secondary);
        margin-top: 5px;
        transition: var(--transition);
    }

    .service-card:hover .service-icon {
        transform: scale(1.2);
    }

    .service-text {
        font-size: 1.05rem;
        line-height: 1.7;
        color: var(--dark);
    }

    /* Testimonial Section */
    .testimonial-section {
        padding: 100px 0;
        background: var(--light-gray);
    }

    .testimonial-card {
        background: var(--white);
        padding: 70px;
        border-radius: 16px;
        box-shadow: var(--shadow);
        text-align: center;
        max-width: 900px;
        margin: 0 auto;
        position: relative;
    }

    .testimonial-card:before {
        content: '"';
        position: absolute;
        top: 30px;
        left: 40px;
        font-size: 6rem;
        color: var(--secondary);
        opacity: 0.2;
        font-family: serif;
    }

    .testimonial-rating {
        color: var(--secondary);
        font-size: 1.8rem;
        margin-bottom: 25px;
    }

    .testimonial-quote {
        font-family: 'Nunito Sans', sans-serif;
        font-size: 1.4rem;
        line-height: 1.8;
        color: var(--dark);
        margin-bottom: 30px;
        font-style: italic;
        position: relative;
    }

    .testimonial-author {
        font-family: 'Nunito Sans', sans-serif;
        font-weight: 700;
        color: var(--primary);
        font-size: 1.2rem;
    }

    /* CTA Section */
    .cta-section {
        padding: 100px 0;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: var(--white);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .cta-section:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1740&q=80') center/cover no-repeat;
        opacity: 0.1;
    }

    .cta-content {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .cta-content h2 {
        font-size: 3rem;
        margin-bottom: 20px;
        color: var(--white);
    }

    .cta-content p {
        font-size: 1.3rem;
        margin-bottom: 40px;
        opacity: 0.9;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .mission-content, .serve-section {
            flex-direction: column;
        }
        
        .serve-image {
            min-height: 400px;
        }
        
        .serve-content {
            padding: 60px 40px;
        }
        
        .about-title {
            font-size: 3.5rem;
        }
    }

    @media (max-width: 992px) {
        .about-hero {
            height: 70vh;
            min-height: 500px;
        }
        
        .about-title {
            font-size: 3rem;
        }
        
        .about-intro {
            font-size: 1.3rem;
        }
        
        .section-heading {
            font-size: 2.2rem;
        }
        
        .testimonial-card {
            padding: 50px;
        }
        
        .testimonial-quote {
            font-size: 1.2rem;
        }
    }

    @media (max-width: 768px) {
        .about-hero {
            height: 60vh;
        }
        
        .about-title {
            font-size: 2.5rem;
        }
        
        .about-intro {
            font-size: 1.2rem;
        }
        
        .mission-section, .different-section, .services-section, .testimonial-section, .cta-section {
            padding: 80px 0;
        }
        
        .section-heading {
            font-size: 2rem;
        }
        
        .service-card {
            flex-direction: column;
            gap: 20px;
        }
        
        .testimonial-card {
            padding: 40px 30px;
        }
        
        .cta-content h2 {
            font-size: 2.5rem;
        }
        
        .cta-content p {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 576px) {
        .about-title {
            font-size: 2rem;
        }
        
        .different-grid {
            grid-template-columns: 1fr;
        }
        
        .cta-content h2 {
            font-size: 2rem;
        }
        
        .serve-content {
            padding: 40px 20px;
        }
        
        .hero-content-1 {
            padding: 20px;
        }
    }
</style>

<script>
// Initialize AOS when page loads
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true
    });
});
</script>
@endsection