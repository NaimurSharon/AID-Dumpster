@extends('layouts.frontend')

@section('title', $service->meta_title ?? 'Fast, Focused and Flawless Roofing')

@php
    $ServicePage = \App\Models\Page::where('type','service')->first();
@endphp
@section('content')
<section class="section-padding p-0 m-0">
    <section class="hero mb-5 text-start" style="background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), url('{{ $ServicePage->meta_image ? asset('public/storage/' . $ServicePage->meta_image) : asset('images/default-service-bg.jpg') }}') no-repeat center center/cover;">
        <div class="container py-5">
            <h1 class="display-4 fw-bold text-white mb-4">{{ $ServicePage->title }}</h1>
            @if($ServicePage->content)
            <p class="lead text-white mb-4">{!! $ServicePage->content !!}</p>
            @endif
            <div class="d-flex flex-wrap justify-content-start gap-3">
                <a href="{{ route('contact') }}" class="btn-primary btn-lg rounded">
                    <i class="fas fa-calendar-check me-2"></i>Get A Free Quote
                </a>
            </div>
        </div>
    </section>
    <div class="container mb-5">
        <div class="section-title">
            <h1>Our Roofing Services</h1>
            <p>Professional roofing solutions for residential and commercial properties</p>
        </div>

        <div class="row">
            @foreach($services as $service)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="service-card">
                    <div class="service-card-image">
                        <img src="{{ asset('public/storage/' . $service->featured_image) }}" alt="{{ $service->title }}">
                    </div>
                    <div class="service-card-content">
                        <h3>{{ $service->title }}</h3>
                        <p>{{ Str::limit($service->short_description, 120) }}</p>
                        <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline-primary">Learn More</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($services->isEmpty())
        <div class="text-center py-5">
            <h4>No services available at the moment.</h4>
            <p>Please check back later.</p>
        </div>
        @endif

        <!-- PAGINATION -->
        @if($services->hasPages())
        <div class="row mt-5">
            <div class="col-12">
                <div class="custom-pagination">
                    {{ $services->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
        @endif
    </div>
    @include('frontend.partials.c-t-a')
</section>
@endsection

<style>
    main {
        padding-top: 80px; /* adjust depending on your navbar height */
    }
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
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .section-padding {
            padding: 60px 0;
        }
        main {
            padding-top: 70px;
        }
    }
            
.service-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    height: 100%;
}
.service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}
.service-card-image {
    height: 200px;
    overflow: hidden;
}
.service-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}
.service-card:hover .service-card-image img {
    transform: scale(1.1);
}
.service-card-content {
    padding: 25px;
}
.service-card-content h3 {
    color: var(--primary);
    margin-bottom: 15px;
}
</style>