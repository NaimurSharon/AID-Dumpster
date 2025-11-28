@extends('layouts.frontend')

@section('title', $project->meta_title ?? $project->title)
@section('description', $project->meta_description)
@section('keywords', $project->meta_keywords)

@section('content')

    @php
        $homeData = App\Models\HomePage::first();
        
        $services = $project->services;
        $roofingOptions = $project->roofing_options;
        $processSteps = $project->process_steps;
        
        // Parse scope of work if it's stored as JSON
        $scopeOfWork = $project->scope_of_work;
        if (is_string($project->scope_of_work)) {
            $scopeOfWork = array_map('trim', explode(',', $project->scope_of_work));
        }
    @endphp

    <section class="project-hero-section section-padding">
        <div class="container-fluid">
            <!-- Breadcrumb -->
            <!--<nav aria-label="breadcrumb" class="mb-4">-->
            <!--    <div class="container">-->
            <!--        <ol class="breadcrumb">-->
            <!--            <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Home</a></li>-->
            <!--            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Projects</a></li>-->
            <!--            <li class="breadcrumb-item active" aria-current="page">{{ $project->title }}</li>-->
            <!--        </ol>-->
            <!--    </div>-->
            <!--</nav>-->
    
            <div class="row">
                <div class="col-lg-12">
                    <!-- 1. HERO SECTION -->
                    <section class="hero mb-5 text-start" style="background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), url('{{ asset('public/storage/' . $project->featured_image) }}') no-repeat center center/cover;">
                        <div class="container py-5">
                            <h1 class="display-4 fw-bold text-white mb-4">{{ $project->title }}</h1>
                            <!-- Video tour button if video exists -->
                            @if($project->video_url)
                            <a href="#video-tour" class="btn-primary btn-lg rounded px-4 my-2 me-3">
                                <i class="fas fa-play-circle me-2"></i>Watch Video Tour
                            </a>
                            @endif
                            <a href="#project-summary" class="btn btn-outline-light btn-lg px-4 my-2">View Project Details</a>
                        </div>
                    </section>
                    
                    <!-- 2. PROJECT SUMMARY BOX -->
                        <div class="container">
                    <div id="project-summary" class="project-summary-box bg-white p-4 p-md-5 rounded shadow-sm mb-5 border-5">
                            <h2 class="mb-4 text-primary">Project Summary</h2>
                            <div class="row">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="summary-icon bg-light-primary rounded-circle p-3 me-3">
                                            <i class="fas fa-tasks text-primary"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 fw-semibold">Project Type</h5>
                                            <p class="mb-0">{{ $project->project_type ?? 'Not specified' }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="summary-icon bg-light-primary rounded-circle p-3 me-3">
                                            <i class="fas fa-map-marker-alt text-primary"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 fw-semibold">Location</h5>
                                            <p class="mb-0">{{ $project->location ?? 'Not specified' }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex align-items-center">
                                        <div class="summary-icon bg-light-primary rounded-circle p-3 me-3">
                                            <i class="fas fa-calendar-alt text-primary"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 fw-semibold">Completion Date</h5>
                                            <p class="mb-0">{{ $project->completion_date ?? 'Not specified' }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <div class="summary-icon bg-light-primary rounded-circle p-3 me-3">
                                            <i class="fas fa-clipboard-list text-primary"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-2 fw-semibold">Scope of Work</h5>
                                            @if(!empty($scopeOfWork))
                                            <ul class="mb-0 ps-3">
                                                @foreach($scopeOfWork as $item)
                                                <li class="mb-1">{{ $item }}</li>
                                                @endforeach
                                            </ul>
                                            @else
                                            <p class="mb-0">Not specified</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 3. BEFORE AND AFTER SECTION -->
                    @if($project->before_image && $project->after_image)
                    <div class="before-after-section mb-5">
                        <div class="container">
                            <div class='section-title text-center mb-4'>
                                <h2 class="section-heading text-dark">Project Transformation</h2>
                                <p class="text-muted">See the remarkable difference our work made</p>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="card border-0 shadow-sm h-100 overflow-hidden">
                                        <div class="ba-image-container position-relative">
                                            <img src="{{ asset('public/storage/' . $project->before_image) }}" 
                                                 alt="Before renovation: {{ $project->title }} in {{ $project->location }}" 
                                                 class="card-img-top img-fluid">
                                            <div class="ba-label position-absolute top-0 start-0 bg-dark text-white px-3 py-2 fw-bold">BEFORE</div>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-text text-muted">Original condition before our team began the {{ $project->project_type }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <div class="card border-0 shadow-sm h-100 overflow-hidden">
                                        <div class="ba-image-container position-relative">
                                            <img src="{{ asset('public/storage/' . $project->after_image) }}" 
                                                 alt="After professional {{ $project->project_type }} by our team in {{ $project->location }}" 
                                                 class="card-img-top img-fluid">
                                            <div class="ba-label position-absolute top-0 start-0 bg-primary text-white px-3 py-2 fw-bold">AFTER</div>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-text text-muted">Beautiful results after our professional {{ $project->project_type }} service</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- 4. PROJECT STORY (Challenge, Solution, Result) -->
                    @if($project->project_challenge || $project->project_solution || $project->project_result)
                    <div class="project-story mb-5">
                        <div class="container">
                            <div class="section-title text-center mb-4">
                                <h2 class="section-heading text-dark">Project Story: {{ $project->title }}</h2>
                                <p class="text-muted">A detailed look at how we transformed this space</p>
                            </div>
                            
                            @if($project->project_challenge)
                            <div class="story-section challenge mb-5">
                                <h3 class="text-primary mb-3"><i class="fas fa-exclamation-circle me-2"></i>The Challenge</h3>
                                <div class="story-content bg-light p-4 rounded">
                                    <p class="mb-0 lead">{{ $project->project_challenge }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($project->project_solution)
                            <div class="story-section solution mb-5">
                                <h3 class="text-primary mb-3"><i class="fas fa-lightbulb me-2"></i>Our Solution</h3>
                                <div class="story-content bg-light p-4 rounded">
                                    <p class="mb-0 lead">{{ $project->project_solution }}</p>
                                </div>
                            </div>
                            @endif
                            
                            @if($project->project_result)
                            <div class="story-section result mb-5">
                                <h3 class="text-primary mb-3"><i class="fas fa-check-circle me-2"></i>The Result</h3>
                                <div class="story-content bg-light p-4 rounded">
                                    <p class="mb-0 lead">{{ $project->project_result }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- 5. VIDEO TOUR SECTION -->
                    @if($project->video_url)
                    <div id="video-tour" class="video-tour-section mb-5">
                        <div class="container">
                            <div class="section-title text-center mb-4">
                                <h2 class="section-heading text-dark">Video Tour</h2>
                                <p class="text-muted">Take a closer look at the finished project</p>
                            </div>
                            
                            <div class="video-container rounded shadow-sm overflow-hidden">
                                <div class="ratio ratio-16x9">
                                    <iframe 
                                        src="https://www.youtube.com/embed/{{ basename(parse_url($project->video_url, PHP_URL_PATH)) }}?rel=0&modestbranding=1" 
                                        frameborder="0" 
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- 6. CLIENT TESTIMONIAL -->
                    @if($project->client_testimonial)
                    <div class="testimonial-section mb-5">
                        <div class="container">
                            <div class="section-title text-center mb-4">
                                <h2 class="section-heading text-dark">Client Feedback</h2>
                                <p class="text-muted">What our client says about this project</p>
                            </div>
                            
                            <div class="card border-0 shadow-sm testimonial-card">
                                <div class="card-body p-4 p-md-5 text-center">
                                    <div class="testimonial-icon mb-3">
                                        <i class="fas fa-quote-left text-primary"></i>
                                    </div>
                                    <blockquote class="blockquote mb-4">
                                        <p class="fs-5 fst-italic">"{{ $project->client_testimonial }}"</p>
                                    </blockquote>
                                    @if($project->client_name)
                                    <footer class="blockquote-footer mt-3 fs-5 fw-semibold">{{ $project->client_name }}</footer>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- 7. EMBEDDED GOOGLE MAP -->
                    @if($project->map_embed_code)
                    <div class="project-map mb-5">
                        <div class="container">
                            <div class="section-title text-center mb-4">
                                <h2 class="section-heading text-dark">Project Location</h2>
                                <p class="text-muted">Serving homeowners throughout {{ $project->location }} and surrounding areas</p>
                            </div>
                            
                            <div class="map-container rounded shadow-sm overflow-hidden">
                                {!! $project->map_embed_code !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- 8. PROJECT-SPECIFIC CTA -->
                    <div class="project-cta-section mb-5">
                        <div class="cta-box bg-primary text-white text-center shadow-lg">
                            <div class="container">
                                <h3 class="mb-3">Inspired by This {{ $project->project_type }} Project?</h3>
                                <p class="mb-4 fs-5">Contact us for a free quote on your {{ strtolower($project->project_type) }}</p>
                                <div class="cta-buttons">
                                    <a href="tel:{{ $homeData->phone ?? '1-800-123-4567' }}" 
                                       class="btn btn-light btn-lg px-4 py-2 me-3 mb-2">
                                        <i class="fas fa-phone me-2"></i>Call Now
                                    </a>
                                    <a href="{{ route('contact') }}?project_type={{ urlencode($project->project_type) }}" 
                                       class="btn btn-outline-light btn-lg px-4 py-2 mb-2">
                                        <i class="fas fa-envelope me-2"></i>Get Free Quote
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 9. RELATED PROJECTS -->
                    @if($relatedProjects->count() > 0)
                    <div class="related-projects-section mb-5">
                        <div class="container">
                            <div class="section-title text-center mb-5">
                                <h2 class="section-heading text-dark">More {{ $project->project_type }} Projects</h2>
                                <p class="lead text-muted">Explore our portfolio of similar successful projects</p>
                            </div>
                            
                            <div class="row g-4">
                                @foreach($relatedProjects as $relatedProject)
                                @php
                                    $relatedScope = $relatedProject->scope_of_work;
                                    if (is_string($relatedScope)) {
                                        $relatedScope = array_map('trim', explode(',', $relatedScope));
                                    }
                                    $firstTwoItems = array_slice($relatedScope ?? [], 0, 2);
                                @endphp
                                
                                <div class="col-xl-4 col-lg-6">
                                    <div class="related-project-card card border-0 shadow-hover h-100 transition-all">
                                        <div class="project-image-container position-relative overflow-hidden">
                                            <img src="{{ asset('public/storage/' . $relatedProject->featured_image) }}" 
                                                 alt="{{ $relatedProject->title }} - {{ $relatedProject->project_type }} in {{ $relatedProject->location }}"
                                                 class="card-img-top img-fluid">
                                            <div class="project-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-end">
                                                <div class="project-type-badge bg-primary text-white px-3 py-2 small fw-semibold">
                                                    {{ $relatedProject->project_type }}
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="card-body p-4">
                                            <div class="project-meta d-flex justify-content-between align-items-center mb-3">
                                                <span class="badge bg-light text-dark">
                                                    <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                                    {{ $relatedProject->location }}
                                                </span>
                                                <span class="text-muted small">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    {{ $relatedProject->completion_date }}
                                                </span>
                                            </div>
                                            
                                            <h4 class="card-title h5 text-primary mb-3">{{ $relatedProject->title }}</h4>
                                            
                                            @if(!empty($firstTwoItems))
                                            <div class="scope-preview mb-3">
                                                <ul class="list-unstyled mb-0">
                                                    @foreach($firstTwoItems as $item)
                                                    <li class="d-flex align-items-center mb-1">
                                                        <i class="fas fa-check-circle text-success me-2 small"></i>
                                                        <span class="small text-muted">{{ $item }}</span>
                                                    </li>
                                                    @endforeach
                                                    @if(count($relatedScope ?? []) > 2)
                                                    <li class="small text-muted mt-1">
                                                        +{{ count($relatedScope) - 2 }} more items
                                                    </li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @endif
                                        </div>
                                        
                                        <div class="card-footer bg-transparent border-0 pt-0 px-4 pb-4">
                                            <div class="d-grid">
                                                <a href="{{ route('projects.show', $relatedProject->slug) }}" 
                                                   class="btn btn-primary btn-sm d-flex align-items-center justify-content-center">
                                                    View Full Project Details
                                                    <i class="fas fa-arrow-right ms-2 small"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="{{ route('projects.index') }}?type={{ urlencode($project->project_type) }}" 
                                   class="btn btn-primary btn-lg">
                                    View All {{ $project->project_type }} Projects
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
    @include('frontend.partials.estimator-section')

<style>
    /* Make sections full width like service page */
    .project-hero-section,
    .project-summary-box,
    .before-after-section,
    .project-story,
    .video-tour-section,
    .testimonial-section,
    .project-map,
    .project-cta-section,
    .related-projects-section {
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

    /* Original styles from your project page - keeping all designs exactly the same */
    .section-heading {
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 1rem;
    }
    
    /* Hero Section - full width like service page */
    .hero {
        display:flex;
        flex-direction:column;
        border-radius: 0;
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
    
    /* Project Summary */
    .project-summary-box {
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
    
    /* Before-After Section */
    .ba-label {
        border-bottom-right-radius: 8px;
        font-size: 0.9rem;
    }
    
    /* Content Box */
    .content-box {
        background: var(--light);
        border-left: 5px solid var(--primary);
        line-height: 1.7;
    }
    
    /* Project Story */
    .story-section {
        border-left: 4px solid var(--primary);
        padding-left: 1.5rem;
    }
    
    .story-section h3 {
        font-size: 1.5rem;
        font-weight: 600;
    }
    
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
    
    /* Enhanced image alt text optimization */
    .ba-image-container img {
        transition: transform 0.3s ease;
    }
    
    .ba-image-container:hover img {
        transform: scale(1.02);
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
    
    .project-type-badge {
        border-top-right-radius: 8px;
    }
    
    .project-image-container {
        position: relative;
    }
    
    .project-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .related-project-card:hover .project-overlay {
        opacity: 1;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .project-summary-box {
            padding: 1.5rem !important;
        }
        
        .summary-icon {
            width: 40px;
            height: 40px;
        }
        
        .summary-icon i {
            font-size: 1rem;
        }
        
        .story-section {
            padding-left: 1rem;
            border-left-width: 3px;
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
        
        .project-summary-box {
            padding: 1.5rem !important;
        }
        
        .story-section h3 {
            font-size: 1.3rem;
        }
    }
    
</style>

@endsection