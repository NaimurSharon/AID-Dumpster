@extends('layouts.frontend')

@section('title', $serviceArea->meta_title ?? ('Roofing Services in ' . $serviceArea->name))
@section('description', $serviceArea->meta_description)
@section('keywords', $serviceArea->meta_keywords)

@section('content')
<section class="section-padding p-0">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <div class="container">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('service-areas.index') }}">Service Areas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $serviceArea->name }}</li>
                </ol>
            </div>
        </nav>

        <!-- Hero Section with Google Map -->
        <section class="hero-map-section mb-5" id="service-area-map">
            <div class="map-hero-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d47638.10548661367!2d-71.48576769999999!3d41.4321624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89e5ad6d93efde2d%3A0x8e8c8b5c0f2f2f2f!2s{{ urlencode($serviceArea->name) }}%2C%20{{ urlencode($serviceArea->state) }}!5e0!3m2!1sen!2sus!4v1622540000000!5m2!1sen!2sus" 
                    width="100%" 
                    height="100%" 
                    style="height:50vh;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
            <div class="hero-overlay-content">
                <div class="container py-5">
                    <h1 class="display-4 fw-bold text-white mb-4">Roofing Services in {{ $serviceArea->name }}</h1>
                    @if($serviceArea->county)
                    <p class="lead text-white mb-4">{{ $serviceArea->county }}, {{ $serviceArea->state }}</p>
                    @endif
                    <div class="d-flex flex-wrap justify-content-start gap-3">
                        <a href="#service-details" class="btn-primary btn-lg rounded">
                            <i class="fas fa-info-circle me-2"></i>View Services
                        </a>
                        <a href="{{ route('contact') }}?location={{ urlencode($serviceArea->name) }}" class="btn btn-outline-light btn-lg rounded">
                            <i class="fas fa-calendar-check me-2"></i>Get Free Quote
                        </a>
                    </div>
                </div>
            </div>
        </section>
        
        <div class="container mb-5">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Service Area Description -->
                    <div class="service-area-content mb-5">
                        <div class="section-title mb-4">
                            <h1>Roofing Services in {{ $serviceArea->name }}</h1>
                            <p>Professional roofing solutions for {{ $serviceArea->county ? $serviceArea->county . ' County' : $serviceArea->name }} and surrounding areas</p>
                        </div>
                        
                        <div class="content-box bg-light p-4 p-md-5 rounded">
                            {!! $serviceArea->description !!}
                        </div>
                    </div>

                    <!-- Google Map Section -->
                    <div class="service-area-map mb-5">
                        <div class="section-title mb-4">
                            <h2>Our Service Coverage in {{ $serviceArea->name }}</h2>
                            <p>We proudly serve {{ $serviceArea->name }} and all surrounding communities</p>
                        </div>
                        
                        <div class="map-info-box bg-light p-4 mt-4 rounded">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3"><i class="fas fa-coverage me-2"></i>Coverage Area</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> {{ $serviceArea->name }} City Limits</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> {{ $serviceArea->county }} County</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Surrounding Communities</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> 25-Mile Radius</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3"><i class="fas fa-clock me-2"></i>Service Hours</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><strong>Emergency Services:</strong> 24/7</li>
                                        <li class="mb-2"><strong>Business Hours:</strong> Mon-Fri 8AM-6PM</li>
                                        <li class="mb-2"><strong>Weekends:</strong> By Appointment</li>
                                        <li class="mb-2"><strong>Free Estimates:</strong> Always Available</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Services Section -->
                    @if($services->count() > 0)
                    <div class="service-area-services mb-5" id="service-details">
                        <div class="section-title mb-4">
                            <h2>Our Services in {{ $serviceArea->name }}</h2>
                            <p>Comprehensive roofing solutions for residential and commercial properties</p>
                        </div>
                        
                        <div class="row">
                            @foreach($services as $service)
                            <div class="col-md-6 mb-4">
                                <div class="service-card card border-0 shadow-sm h-100 transition-all">
                                    @if($service->featured_image)
                                    <div class="service-image overflow-hidden">
                                        <img src="{{ asset('public/storage/' . $service->featured_image) }}" 
                                             alt="{{ $service->title }} service in {{ $serviceArea->name }}"
                                             class="card-img-top img-fluid">
                                    </div>
                                    @endif
                                    <div class="card-body text-center p-4">
                                        <h3 class="card-title h4 fw-bold">{{ $service->title }}</h3>
                                        <p class="card-text text-muted">{{ Str::limit($service->short_description ?? $service->full_description, 120) }}</p>
                                    </div>
                                    <div class="card-footer bg-transparent border-0 pt-0 px-4 pb-4">
                                        <div class="d-grid">
                                            <a href="{{ route('services.show', $service->slug) }}" 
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
                    </div>
                    @else
                    <div class="alert alert-info mb-5">
                        <h4>No Specific Services Listed</h4>
                        <p class="mb-0">We offer comprehensive roofing services in {{ $serviceArea->name }}. 
                        <a href="{{ route('services.index') }}">View all our services</a> or 
                        <a href="{{ route('contact') }}?location={{ urlencode($serviceArea->name) }}">contact us</a> for more information.</p>
                    </div>
                    @endif

                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="service-area-sidebar">
                        <!-- Service Areas Card -->
                        <div class="card mb-4 shadow-sm border-0">
                            <div class="card-header bg-primary text-white py-3">
                                <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Our Service Areas</h5>
                            </div>
                            <div class="list-group list-group-flush">
                                @foreach($allServiceAreas as $area)
                                <a href="{{ route('service-areas.show', $area->slug) }}" 
                                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $area->id === $serviceArea->id ? 'bg-primary' : '' }}">
                                    <span>
                                        <i class="fas fa-building me-2"></i>{{ $area->name }}
                                        @if($area->county)
                                        <small class="d-block ms-4 mt-1">{{ $area->county }} County</small>
                                        @endif
                                    </span>
                                    @if($area->id === $serviceArea->id)
                                    <i class="fas fa-arrow-right"></i>
                                    @endif
                                </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Quick Contact Card -->
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-body text-center p-4">
                                <div class="mb-4">
                                    <i class="fas fa-headset fa-2x text-primary mb-3"></i>
                                    <h5>Need Immediate Help?</h5>
                                    <p class="text-muted">Our {{ $serviceArea->name }} roofing experts are standing by</p>
                                </div>
                                <a href="tel:{{ setting('company_phone') }}" class="btn btn-primary rounded-pill w-100 mb-2">
                                    <i class="fas fa-phone me-2"></i>Call {{ setting('company_phone') }}
                                </a>
                                <a href="{{ route('contact') }}?location={{ urlencode($serviceArea->name) }}" class="btn btn-outline-primary rounded-pill w-100">
                                    <i class="fas fa-envelope me-2"></i>Get Free Quote
                                </a>
                            </div>
                        </div>

                        <!-- Service Coverage Card -->
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <h5 class="text-primary mb-3"><i class="fas fa-check-circle me-2"></i>What We Offer</h5>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Free Roof Inspections</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Emergency Repairs</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Roof Replacements</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Storm Damage Repair</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Maintenance Programs</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Insurance Claims Help</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Why Choose Us Section -->
        <div class="why-choose-us-section bg-light py-5 rounded">
            <div class="container">
                <div class="section-title text-center mb-4">
                    <h2>Why Choose Our {{ $serviceArea->name }} Roofing Services</h2>
                    <p>Experience the difference with our local expertise</p>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="reason-card h-100 border-0 text-center p-4">
                            <div class="reason-icon mb-3">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h4 class="card-title h5 fw-bold mb-2">Local Experts</h4>
                            <p class="text-muted">We understand {{ $serviceArea->name }}'s unique weather conditions and building codes</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="reason-card h-100 border-0 text-center p-4">
                            <div class="reason-icon mb-3">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h4 class="card-title h5 fw-bold mb-2">Quick Response</h4>
                            <p class="text-muted">Fast emergency services and quick turnaround times for our local customers</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="reason-card h-100 border-0 text-center p-4">
                            <div class="reason-icon mb-3">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4 class="card-title h5 fw-bold mb-2">Fully Licensed</h4>
                            <p class="text-muted">Properly licensed and insured for work in {{ $serviceArea->county }} County</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="service-area-cta">
            <div class="cta-box bg-primary text-white text-center shadow-lg">
                <div class="container">
                    <h3 class="mb-3">Ready for Roofing Services in {{ $serviceArea->name }}?</h3>
                    <p class="mb-4 fs-5">Contact us today for a free, no-obligation estimate</p>
                    <div class="cta-buttons">
                        <a href="tel:{{ setting('company_phone') }}" 
                           class="btn btn-light btn-lg px-4 py-2 me-3 mb-2">
                            <i class="fas fa-phone me-2"></i>Call Now
                        </a>
                        <a href="{{ route('contact') }}?location={{ urlencode($serviceArea->name) }}" 
                           class="btn btn-outline-light btn-lg px-4 py-2 mb-2">
                            <i class="fas fa-envelope me-2"></i>Get Free Quote
                        </a>
                    </div>
                </div>
            </div>
        </div>
</section>

@endsection

<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_api_key') }}&libraries=places"></script>

<style>

    /* Hero Map Section */
    .hero-map-section {
        position: relative;
        height: 60vh;
        width: 100%;
        overflow: hidden;
    }

    /* Content Box */
    .content-box {
        background: var(--light);
        border-left: 5px solid var(--primary);
        line-height: 1.7;
    }

    /* Service Cards */
    .service-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }

    .service-image {
        height: 200px;
        overflow: hidden;
    }

    .service-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .service-card:hover .service-image img {
        transform: scale(1.05);
    }

    /* Why Choose Us Section */
    .reason-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1rem;
        background: linear-gradient(135deg, var(--light-primary) 0%, #e3f2fd 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--primary);
    }

    /* CTA Section */
    .cta-box {
        background: linear-gradient(135deg, var(--primary) 0%, #1a365d 100%);
        padding: 5rem 2rem;
        width: 100%;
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

    /* Map Styles */
    .map-container {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .map-info-box {
        border-left: 4px solid var(--primary);
    }

    /* Section Title */
    .section-title h1,
    .section-title h2 {
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .section-title p {
        color: #666;
        font-size: 1.1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-map-section {
            height: 50vh;
        }

        .hero-overlay-content .container {
            padding: 2rem 1rem !important;
        }

        .hero-overlay-content h1 {
            font-size: 2rem;
        }

        .cta-buttons .btn {
            display: block;
            width: 100%;
            margin-bottom: 1rem;
        }

        .cta-buttons .btn:last-child {
            margin-bottom: 0;
        }
    }

    @media (max-width: 576px) {
        .section-title h1 {
            font-size: 1.8rem;
        }

        .section-title h2 {
            font-size: 1.6rem;
        }

        .content-box {
            padding: 1.5rem !important;
        }
    }
</style>