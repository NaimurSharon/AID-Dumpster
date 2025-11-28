@extends('layouts.frontend')

@section('title', $service->meta_title ?? $service->title)
@section('description', $service->meta_description)
@section('keywords', $service->meta_keywords)

@section('content')

    @php
        $homeData = App\Models\HomePage::first();
        
        // Parse JSON data from services table
        $services = $service->services;
        $roofingOptions = $service->roofing_options;
        $processSteps = $service->process_steps;
        $whyWorkWithUs = $service->why_work_with_us;
    @endphp

    <section class="project-hero-section section-padding">
        <div class="container-fluid">
            <!-- Breadcrumb -->
            <!--<nav aria-label="breadcrumb" class="mb-4">-->
            <!--    <div class="container">-->
            <!--        <ol class="breadcrumb">-->
            <!--            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Home</a></li>-->
            <!--            <li class="breadcrumb-item"><a href="{{ route('services.index') }}">Services</a></li>-->
            <!--            @if($service->parent)-->
            <!--            <li class="breadcrumb-item"><a href="{{ route('services.show', $service->parent->slug) }}">{{ $service->parent->title }}</a></li>-->
            <!--            @endif-->
            <!--            <li class="breadcrumb-item active" aria-current="page">{{ $service->title }}</li>-->
            <!--        </ol>-->
            <!--    </div>-->
            <!--</nav>-->
    
            <div class="row">
                <div class="col-lg-12">
                    <!-- 1. HERO SECTION -->
                    <section class="hero mb-5 text-start" style="background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), url('{{ $service->featured_image ? asset('public/storage/' . $service->featured_image) : asset('images/default-service-bg.jpg') }}') no-repeat center center/cover;">
                        <div class="container py-5">
                            <h1 class="display-4 fw-bold text-white mb-4">{{ $service->title }}</h1>
                            @if($service->full_description)
                            <p class="lead text-white mb-4">{{ $service->full_description }}</p>
                            @endif
                            <div class="d-flex flex-wrap justify-content-start gap-3">
                                <a href="#quote" class="btn-primary btn-lg rounded">
                                    <i class="fas fa-calendar-check me-2"></i>Get A Free Quote
                                </a>
                            </div>
                        </div>
                    </section>
                    
                    <!-- SERVICES SECTION -->
                    @if($service->services_section_title && count($services) > 0)
                    <div class="services-section my-5">
                        <div class="container">
                            <div class="section-title text-center mb-4">
                                <h2 class="section-heading text-dark">{{ $service->services_section_title }}</h2>
                                <p class="text-muted">Comprehensive services we provide</p>
                            </div>
                            
                            <div class="row">
                                @foreach($services as $serviceItem)
                                <div class="col-md-6 col-lg-3 mb-4">
                                    <div class="service-card card h-100 border-0 transition-all">
                                        @if(isset($serviceItem['image']))
                                        <div class="service-image overflow-hidden">
                                            <img src="{{ asset('public/storage/' . $serviceItem['image']) }}" alt="{{ $serviceItem['title'] }} service" class="card-img-top img-fluid">
                                        </div>
                                        @endif
                                        <div class="card-body text-center p-4">
                                            <h3 class="card-title h4 fw-bold">{{ $serviceItem['title'] }}</h3>
                                            <p class="card-text text-muted">{{ $serviceItem['description'] }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- ROOFING OPTIONS SECTION -->
                    @if($service->options_section_title && count($roofingOptions) > 0)
                    <div class="options-section bg-image py-5 mb-5">
                        <div class="container">
                            <div class="section-title text-center mb-4">
                                <h2 class="section-heading text-dark">{{ $service->options_section_title }}</h2>
                                <p class="text-muted">Quality materials and options available for your project</p>
                            </div>
                            
                            <div class="row">
                                @foreach($roofingOptions as $option)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="option-card h-100 border-0">
                                        @if(isset($option['image']))
                                        <div class="option-image overflow-hidden">
                                            <img src="{{ asset('public/storage/' . $option['image']) }}" alt="{{ $option['title'] }} option" class="card-img-top img-fluid">
                                        </div>
                                        @endif
                                        <div class="card-body text-center p-4">
                                            <h3 class="card-title h4 fw-bold">{{ $option['title'] }}</h3>
                                            <p class="card-text text-muted">{{ $option['description'] }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- PROCESS SECTION -->
                    @if($service->process_section_title && $service->process_content && count($processSteps) > 0)
                    <div class="process-section mb-5">
                        <div class="container">
                            <div class="section-title text-center mb-4">
                                <h2 class="section-heading text-dark">{{ $service->process_section_title }}</h2>
                                <p class="text-muted">{{ $service->process_content }}</p>
                            </div>
                            
                            <div class="process-steps">
                                @foreach($processSteps as $index => $step)
                                <div class="process-step-card text-center">
                                    <div class="step-icon mb-3">
                                        <i class="{{ $step['icon'] ?? 'fas fa-check' }}"></i>
                                    </div>
                                    <h4 class="card-title h5 fw-bold mb-2">{{ $step['title'] }}</h4>
                                    <p class="text-muted small">{{ $step['description'] }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- WHY WORK WITH US SECTION -->
                    @if(count($whyWorkWithUs) > 0)
                    <div class="why-choose-us-section bg-image py-5">
                        <div class="container">
                            <div class="section-title text-center mb-4">
                                <h2 class="section-heading text-dark">Why Choose Our {{ $service->title }} Service</h2>
                                <p class="text-muted">Experience the difference with our professional approach</p>
                            </div>
                            <div class="row">
                                @foreach($whyWorkWithUs as $reason)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="reason-card h-100 border-0 text-center p-4">
                                        <div class="reason-icon mb-3">
                                            <i class="{{ $reason['icon'] ?? 'fas fa-check-circle' }}"></i>
                                        </div>
                                        <h4 class="card-title h5 fw-bold mb-2">{{ $reason['title'] }}</h4>
                                        <p class="text-muted">{{ $reason['description'] }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- SERVICE CTA SECTION -->
                    <div class="service-cta-section mb-5">
                        <div class="cta-box bg-primary text-white text-center shadow-lg">
                            <h3 class="mb-3">Ready to Get Started with Our {{ $service->title }} Service?</h3>
                            <p class="mb-4 fs-5">Contact us today for a free, no-obligation estimate</p>
                            <div class="cta-buttons">
                                <a href="tel:{{ $homeData->phone ?? '1-800-123-4567' }}" 
                                   class="btn btn-light btn-lg px-4 py-2 me-3 mb-2">
                                    <i class="fas fa-phone me-2"></i>Call Now
                                </a>
                                <a href="{{ route('contact') }}?service={{ urlencode($service->title) }}" 
                                   class="btn btn-outline-light btn-lg px-4 py-2 mb-2">
                                    <i class="fas fa-envelope me-2"></i>Get Free Quote
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Available Areas Section -->
                    <!--@if($availableAreas->count() > 0)-->
                    <!--<div class="available-areas-section mb-5">-->
                    <!--    <div class="section-title text-center mb-4">-->
                    <!--        <h2>Available in These Areas</h2>-->
                    <!--        <p>Our {{ $service->title }} service is available throughout these locations</p>-->
                    <!--    </div>-->
                        
                    <!--    <div class="row">-->
                    <!--        @foreach($availableAreas as $area)-->
                    <!--        <div class="col-lg-3 col-md-4 col-sm-6 mb-3">-->
                    <!--            <div class="area-badge bg-light p-3 rounded text-center">-->
                    <!--                <i class="fas fa-map-marker-alt text-primary mb-2"></i>-->
                    <!--                <h6 class="mb-1">{{ $area->name }}</h6>-->
                    <!--                <small class="text-muted">{{ $area->county }} County</small>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--        @endforeach-->
                    <!--    </div>-->
                        
                    <!--    <div class="text-center mt-4">-->
                    <!--        <a href="{{ route('service-areas.index') }}" class="btn btn-outline-primary">-->
                    <!--            View All Service Areas-->
                    <!--        </a>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <!--@endif-->

                    <!-- RELATED SERVICES -->
                    @if($relatedServices->count() > 0)
                    <div class="related-services-section mb-5">
                        <div class="container">
                            <div class="section-title text-center mb-5">
                                <h2 class="section-heading">Related Services</h2>
                                <p class="lead text-muted">Explore our other professional services</p>
                            </div>
                            
                            <div class="row g-4">
                                @foreach($relatedServices as $relatedService)
                                <div class="col-xl-4 col-lg-6">
                                    <div class="related-service-card card border-0 shadow-hover h-100 transition-all">
                                        <div class="service-image-container position-relative overflow-hidden">
                                            @if($relatedService->featured_image)
                                            <img src="{{ asset('public/storage/' . $relatedService->featured_image) }}" 
                                                 alt="{{ $relatedService->title }}"
                                                 class="card-img-top img-fluid" style="height: 200px; object-fit: cover;">
                                            @endif
                                            <div class="service-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end">
                                                <div class="service-type-badge bg-primary text-white px-3 py-2 small fw-semibold">
                                                    {{ $relatedService->title }}
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="card-body p-4">
                                            <h4 class="card-title h4 fw-bold mb-3">{{ $relatedService->title }}</h4>
                                            
                                            @if($relatedService->short_description)
                                            <p class="card-text text-muted mb-3">{{ Str::limit($relatedService->short_description, 120) }}</p>
                                            @endif
                                        </div>
                                        
                                        <div class="card-footer bg-transparent border-0 pt-0 px-4 pb-4">
                                            <div class="d-grid">
                                                <a href="{{ route('services.show', $relatedService->slug) }}" 
                                                   class="btn btn-primary btn-sm d-flex align-items-center justify-content-center">
                                                    View Service Details
                                                    <i class="fas fa-arrow-right ms-2 small"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="{{ route('services.index') }}" 
                                   class="btn btn-primary btn-lg">
                                    View All Services
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Additional sections -->
    @include('frontend.partials.warranty-section')
    @include('frontend.partials.partners')
    @include('frontend.partials.estimator-section')
    @include('frontend.partials.faqs')

<style>
    /* Make sections full width */
    .project-hero-section,
    .service-summary-box,
    .service-description,
    .services-section,
    .options-section,
    .process-section,
    .why-choose-us-section,
    .service-cta-section,
    .related-services-section {
        overflow-x: hidden;
        max-width: 100vw;
        width: 100%;
        margin-left: 0;
        margin-right: 0;
    }

    .container-fluid {
        padding-left: 0;
        padding-right: 0;
        max-width: 100%;
    }

    /* Original styles from the previous design - keeping all colors and designs exactly the same */
    .section-heading {
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1rem;
    }
    
    /* Hero Section - original design but full width */
    .hero {
        display:flex;
        flex-direction:column;
        height:60vh;
        color: white;
        justify-content:center;
        text-align: center;
        place-items:center;
        margin-bottom: 3rem;
        width: 100%;
    }
    
    .hero h1 {
        text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }
    
   .service-summary-box {
        border-left: 5px solid var(--primary);
        width: 100%;
    }
    
    .summary-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .bg-light-primary {
        background-color: rgba(var(--primary-rgb), 0.1);
    }
    
    /* Content Box */
    .content-box {
        background: var(--light);
        border-left: 5px solid var(--primary);
        line-height: 1.7;
    }
    
    .service-image, .option-image {
        height: 200px;
        overflow: hidden;
    }
    
    .service-image img, .option-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    /* Process Steps */
    .process-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    
    .process-step-card {
        padding: 2rem 1rem;
    }
    
    .step-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .reason-icon {
        font-size: 3.5rem;
        margin: 0 auto 1rem;
        background: linear-gradient(135deg, var(--light-primary) 0%, #e3f2fd 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .option-image {
        width: 250px;
        height: 250px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto;
        border: 8px solid white;
    }
    
    .option-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }



    /* Transitions */
    .transition-all {
        transition: all 0.3s ease;
    }
    
    .shadow-hover {
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .shadow-hover:hover {
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }
    
    .cta-box {
        background: linear-gradient(135deg, var(--primary) 0%, #1a365d 100%);
        padding: 5rem 2rem;
    }
    
    .cta-buttons .btn {
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .cta-buttons .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .service-type-badge {
        border-top-right-radius: 8px;
    }
    
    .service-image-container {
        position: relative;
    }
    
    .service-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .related-service-card:hover .service-overlay {
        opacity: 1;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .service-summary-box {
            padding: 1.5rem !important;
        }
        
        .summary-icon {
            width: 40px;
            height: 40px;
        }
        
        .summary-icon i {
            font-size: 1rem;
        }
        
        .process-steps {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .process-step-card {
            padding: 1.5rem 1rem;
        }
        
        .step-icon i {
            font-size: 3rem !important;
        }
        
        .reason-icon i {
            font-size: 3rem !important;
        }
        
        .cta-buttons .btn {
            display: block;
            width: 100%;
            margin-bottom: 1rem;
        }
        
        .cta-buttons .btn:last-child {
            margin-bottom: 0;
        }
        
        .hero {
            height: 50vh;
            padding: 2rem 1rem !important;
        }
        
        .hero h1 {
            font-size: 2rem;
        }
    }
    
    @media (max-width: 576px) {
        .section-heading {
            font-size: 1.8rem;
        }
        
        .service-summary-box {
            padding: 1.5rem !important;
        }
        
        .service-card .card-body,
        .option-card .card-body {
            padding: 1rem;
        }
        
        .process-step-card {
            padding: 1rem;
        }
        
        .reason-card {
            padding: 1.5rem !important;
        }
    }
    
</style>

@endsection