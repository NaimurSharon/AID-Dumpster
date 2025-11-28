@extends('layouts.frontend')

@section('title', $testimonial->client_name . ' - Testimonial - AID Roofing')
@section('description', Str::limit($testimonial->content, 160))
@section('keywords', 'testimonial, customer review, ' . $testimonial->client_name . ', ' . $testimonial->project_type)

@section('content')

<section class="section-padding">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="bg-light py-3">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fas fa-home me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('testimonials.index') }}">Testimonials</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $testimonial->client_name }}</li>
            </ol>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Testimonial Detail Card -->
                <div class="testimonial-detail-card">
                    @if($testimonial->featured_image)
                    <div class="testimonial-hero-image">
                        <img src="{{ asset('storage/' . $testimonial->featured_image) }}" alt="{{ $testimonial->client_name }}" class="img-fluid rounded">
                    </div>
                    @endif

                    <div class="testimonial-detail-content">
                        @if($testimonial->is_featured)
                        <div class="featured-badge">
                            <i class="fas fa-star me-1"></i> Featured Testimonial
                        </div>
                        @endif

                        <div class="rating mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star fa-lg {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                            @endfor
                            <span class="ms-2 text-muted">{{ $testimonial->rating }}/5</span>
                        </div>

                        <blockquote class="testimonial-quote">
                            <i class="fas fa-quote-left text-primary fa-2x float-start me-3"></i>
                            <p class="lead">{{ $testimonial->content }}</p>
                            <i class="fas fa-quote-right text-primary fa-2x float-end ms-3"></i>
                        </blockquote>

                        <div class="testimonial-meta mt-5">
                            <div class="client-info text-center">
                                <h4 class="text-primary mb-2">{{ $testimonial->client_name }}</h4>
                                @if($testimonial->client_position)
                                <p class="text-muted mb-1">{{ $testimonial->client_position }}</p>
                                @endif
                                @if($testimonial->client_company)
                                <p class="text-muted mb-1">{{ $testimonial->client_company }}</p>
                                @endif
                                @if($testimonial->project_type)
                                <p class="text-primary fw-semibold mb-1">{{ $testimonial->project_type }}</p>
                                @endif
                                @if($testimonial->location)
                                <p class="text-muted small"><i class="fas fa-map-marker-alt me-1"></i>{{ $testimonial->location }}</p>
                                @endif
                            </div>
                        </div>

                        @if($testimonial->video_url)
                        <div class="testimonial-video mt-4">
                            <h5 class="mb-3">Video Testimonial</h5>
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $testimonial->video_url }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="testimonial-actions text-center mt-4">
                    <a href="{{ route('testimonials.index') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-arrow-left me-1"></i> Back to Testimonials
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-primary">
                        <i class="fas fa-calendar-check me-1"></i> Get Your Free Quote
                    </a>
                </div>
            </div>
        </div>

        <!-- Related Testimonials -->
        @if($relatedTestimonials->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <div class="section-title text-center mb-5">
                    <h3 class="section-heading">More Testimonials</h3>
                    <p class="text-muted">What other customers are saying</p>
                </div>

                <div class="row">
                    @foreach($relatedTestimonials as $related)
                    <div class="col-md-4 mb-4">
                        <div class="testimonial-card h-100">
                            <div class="testimonial-content">
                                <div class="rating mb-3">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $related->rating ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                </div>
                                <p class="testimonial-text">"{{ $related->short_content }}"</p>
                                <div class="testimonial-author">
                                    <div class="author-info">
                                        <h6 class="mb-1">{{ $related->client_name }}</h6>
                                        @if($related->client_company)
                                        <p class="text-muted small mb-0">{{ $related->client_company }}</p>
                                        @endif
                                        <small class="text-primary">{{ $related->project_type }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="testimonial-footer">
                                <a href="{{ route('testimonials.show', $related->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                    Read Full Story
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    @include('frontend.partials.c-t-a')
</section>
@endsection

<style>
.testimonial-detail-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
}

.testimonial-hero-image {
    height: 300px;
    overflow: hidden;
}

.testimonial-hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.testimonial-detail-content {
    padding: 3rem;
    position: relative;
}

.featured-badge {
    position: absolute;
    top: -15px;
    right: 30px;
    background: var(--primary);
    color: white;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
}

.testimonial-quote {
    border-left: 4px solid var(--primary);
    padding-left: 2rem;
    margin: 2rem 0;
}

.testimonial-quote p {
    line-height: 1.8;
    color: #555;
}

.testimonial-meta {
    border-top: 1px solid #e2e8f0;
    padding-top: 2rem;
}

.testimonial-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.testimonial-content {
    padding: 2rem;
    flex: 1;
}

.testimonial-footer {
    padding: 1rem 2rem;
    border-top: 1px solid #e2e8f0;
}

.testimonial-text {
    font-style: italic;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    color: #555;
}

.rating {
    font-size: 1.2rem;
}

.author-info h6 {
    color: var(--primary);
    margin-bottom: 0.25rem;
}

@media (max-width: 768px) {
    .testimonial-detail-content {
        padding: 2rem 1.5rem;
    }
    
    .testimonial-hero-image {
        height: 200px;
    }
    
    .featured-badge {
        position: static;
        display: inline-block;
        margin-bottom: 1rem;
    }
    
    .testimonial-quote {
        padding-left: 1rem;
        margin: 1.5rem 0;
    }
}
</style>