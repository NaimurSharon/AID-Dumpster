@extends('layouts.frontend')

@section('title', 'Customer Testimonials - AID Roofing')
@section('description', 'Read what our satisfied customers have to say about our roofing services. Real testimonials from real clients.')
@section('keywords', 'roofing testimonials, customer reviews, satisfied clients, roofing feedback')

@section('content')

@php
    $TestimonialPage = \App\Models\Page::where('type','testimonials')->first();
@endphp

<section class="section-padding">
    @if($TestimonialPage)
    <section class="hero mb-5 text-start" style="background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), url('{{ $TestimonialPage->meta_image ? asset('public/storage/' . $TestimonialPage->meta_image) : asset('images/default-service-bg.jpg') }}') no-repeat center center/cover;">
        <div class="container py-5">
            <h1 class="display-4 fw-bold text-white mb-4">{{ $TestimonialPage->title ?? 'Customer Testimonials' }}</h1>
            @if($TestimonialPage->content)
            <p class="lead text-white mb-4">{!! $TestimonialPage->content !!}</p>
            @else
            <p class="lead text-white mb-4">Hear what our satisfied customers have to say about our roofing services</p>
            @endif
        </div>
    </section>
    @endif

    <div class="container">
        <!-- Featured Testimonials -->
        <!--@if($featuredTestimonials->count() > 0)-->
        <!--<div class="featured-testimonials mb-5">-->
        <!--    <div class="section-title text-center mb-5">-->
        <!--        <h2 class="section-heading">Featured Testimonials</h2>-->
        <!--        <p class="text-muted">What our most satisfied customers are saying</p>-->
        <!--    </div>-->
            
        <!--    <div class="row">-->
        <!--        @foreach($featuredTestimonials as $testimonial)-->
        <!--        <div class="col-lg-6 mb-4">-->
        <!--            <div class="testimonial-card featured">-->
        <!--                <div class="testimonial-content">-->
        <!--                    <div class="rating mb-3">-->
        <!--                        @for($i = 1; $i <= 5; $i++)-->
        <!--                            <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>-->
        <!--                        @endfor-->
        <!--                    </div>-->
        <!--                    <p class="testimonial-text">"{{ $testimonial->content }}"</p>-->
        <!--                    <div class="testimonial-author">-->
        <!--                        <div class="author-info">-->
        <!--                            <h5 class="mb-1">{{ $testimonial->client_name }}</h5>-->
        <!--                            @if($testimonial->client_company)-->
        <!--                            <p class="text-muted mb-0">{{ $testimonial->client_company }}</p>-->
        <!--                            @endif-->
        <!--                            @if($testimonial->project_type)-->
        <!--                            <small class="text-primary">{{ $testimonial->project_type }} • {{ $testimonial->location }}</small>-->
        <!--                            @endif-->
        <!--                        </div>-->
        <!--                    </div>-->
        <!--                </div>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--        @endforeach-->
        <!--    </div>-->
        <!--</div>-->
        <!--@endif-->

        <!-- All Testimonials -->
        <div class="all-testimonials">
            <div class="section-title text-center mb-5">
                <h2 class="section-heading">All Testimonials</h2>
                <p class="text-muted">Browse through all our customer feedback</p>
            </div>
            
            <div class="row">
                @foreach($testimonials as $testimonial)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="testimonial-card">
                        @if($testimonial->featured_image)
                        <div class="testimonial-image">
                            <img src="{{ asset('public/storage/' . $testimonial->featured_image) }}" alt="{{ $testimonial->client_name }}" class="img-fluid">
                        </div>
                        @endif
                        <div class="testimonial-content">
                            <div class="rating mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                            </div>
                            <p class="testimonial-text">"{{ $testimonial->short_content }}"</p>
                            <div class="testimonial-author">
                                <div class="author-info">
                                    <h6 class="mb-1">{{ $testimonial->client_name }}</h6>
                                    @if($testimonial->client_company)
                                    <p class="text-muted small mb-0">{{ $testimonial->client_company }}</p>
                                    @endif
                                    @if($testimonial->project_type)
                                    <small class="text-primary">{{ $testimonial->project_type }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($testimonials->hasPages())
            <div class="row mt-5">
                <div class="col-12">
                    <div class="custom-pagination">
                        {{ $testimonials->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
            @endif
        </div>

        @if($testimonials->isEmpty())
        <div class="text-center py-5">
            <h4>No testimonials available at the moment.</h4>
            <p>Please check back later to read customer feedback.</p>
        </div>
        @endif
    </div>
</section>

@include('frontend.partials.c-t-a')

@endsection

<style>
.testimonial-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: 100%;
    overflow: hidden;
}

.testimonial-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
}

.testimonial-card.featured {
    border: 2px solid var(--primary);
    position: relative;
}

.testimonial-card.featured::before {
    content: 'Featured';
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--primary);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.testimonial-image {
    height: 120px;
    overflow: hidden;
}

.testimonial-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.testimonial-content {
    padding: 2rem;
}

.testimonial-text {
    font-style: italic;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    color: #555;
}

.rating {
    font-size: 1rem;
}

.testimonial-author {
    border-top: 1px solid #e2e8f0;
    padding-top: 1rem;
}

.author-info h5,
.author-info h6 {
    color: var(--primary);
    margin-bottom: 0.25rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .testimonial-content {
        padding: 1.5rem;
    }
    
    .testimonial-card.featured::before {
        font-size: 0.7rem;
        padding: 3px 10px;
    }
}
</style>