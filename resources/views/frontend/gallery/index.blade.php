@extends('layouts.frontend')

@section('title', "Roofing Gallery | " . setting('app_name'))

@section('content')

@php
    // Get gallery settings and items
    $gallerySettings = App\Models\GallerySetting::first();
    $galleryItems = App\Models\GalleryItem::where('is_active', 1)
                    ->orderBy('order')
                    ->orderBy('created_at', 'desc')
                    ->get();
    
@endphp

<!-- Hero Section with Featured Image -->
<section class="gallery-hero" style="background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), 
    @if($gallerySettings && $gallerySettings->featured_image)
        url('{{ asset('public/storage/' . $gallerySettings->featured_image) }}')
    @else
        url('{{ asset('public/uploads/gallery-hero-bg.jpg') }}')
    @endif
    center/cover no-repeat;">
    
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <h1 class="hero-title text-white mb-4">ROOFING GALLERY</h1>
                <p class="hero-subtitle text-white mb-5">With years of experience and a commitment to roofing excellence, we take pride in displaying our work.</p>
                
                <!--<div class="hero-content bg-white rounded-3 p-4 p-md-5">-->
                <!--    @if($gallerySettings)-->
                <!--        <h2 class="section-title mb-4"></h2>-->
                <!--        <p class="lead mb-4">{{ $gallerySettings->subtitle }}</p>-->
                <!--    @else-->
                <!--        <h2 class="section-title mb-4">BROWSE OUR GALLERY OF RESIDENTIAL & COMMERCIAL ROOF TRANSFORMATIONS</h2>-->
                <!--        <p class="lead mb-4">Our gallery is a testament to the exceptional craftsmanship and attention to detail that sets us apart from the rest.</p>-->
                <!--    @endif-->
                <!--    <p class="mb-0">Explore our gallery today and be inspired by the endless possibilities for your own roof!</p>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</section>


<!-- Gallery Grid Section -->
<section class="section-padding">
    <div class="container">
        @if($gallerySettings)
        <div class="section-header mb-5">
            <h2>{{ $gallerySettings->title }}</h2>
            <p>{{ $gallerySettings->subtitle }}</p>
        </div>
        @endif
        
        <div class="row gallery-grid">
            @forelse($galleryItems as $item)
            <div class="col-md-6 col-lg-4 mb-4 gallery-item" data-category="{{ Str::slug($item->category) }}">
                <div class="gallery-card">
                    <a href="{{ asset('public/storage/' . $item->image) }}" data-fancybox="gallery" data-caption="{{ $item->title }}">
                        <div class="gallery-image-container">
                            <img src="{{ asset('public/storage/' . $item->image) }}" alt="{{ $item->title }}" class="gallery-image">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <i class="fas fa-search-plus"></i>
                                    <h5>{{ $item->title }}</h5>
                                    @if($item->category)
                                    <span class="badge">{{ $item->category }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                    <div class="gallery-content">
                        <h4>{{ $item->title }}</h4>
                        @if($item->description)
                        <p>{{ $item->description }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="fas fa-image fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">No Gallery Items Yet</h3>
                <p class="text-muted">Check back soon to see our roofing projects gallery.</p>
            </div>
            @endforelse
        </div>
        
        @if($gallerySettings && $gallerySettings->button_link)
        <div class="text-center mt-5">
            <a href="{{ $gallerySettings->button_link }}" class="btn btn-primary">
                {{ $gallerySettings->button_text }} <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
@include('frontend.partials.c-t-a')

<style>
    /* Gallery Hero Section */
    .gallery-hero {
        padding: 150px 0 100px;
        position: relative;
    }
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
    }
    
    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 30px;
    }
    
    .hero-content {
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    
    .section-header p{
        max-width:100%;
    }
    
    /* Filter Buttons */
    .filter-buttons {
        gap: 15px;
    }
    
    .filter-btn {
        background: white;
        border: 2px solid var(--primary);
        color: var(--primary);
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        transition: var(--transition);
    }
    
    .filter-btn:hover,
    .filter-btn.active {
        background: var(--primary);
        color: white;
    }
    
    /* Gallery Grid */
    .gallery-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--box-shadow);
        transition: var(--transition);
    }
    
    .gallery-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .gallery-image-container {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4/3;
    }
    
    .gallery-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .gallery-card:hover .gallery-image {
        transform: scale(1.05);
    }
    
    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(26, 54, 93, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }
    
    .overlay-content {
        color: white;
        text-align: center;
    }
    
    .overlay-content i {
        font-size: 2.5rem;
        margin-bottom: 15px;
        display: block;
    }
    
    .overlay-content h5 {
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .overlay-content .badge {
        background: var(--secondary);
        color: var(--primary);
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 600;
    }
    
    .gallery-content {
        padding: 20px;
    }
    
    .gallery-content h4 {
        color: var(--primary);
        margin-bottom: 10px;
    }
    
    .gallery-content p {
        color: var(--gray);
        margin: 0;
    }
    
    /* Stats Section */
    .stat-item {
        padding: 20px;
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        color: var(--primary);
        margin-bottom: 10px;
    }
    
    .stat-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 10px;
    }
    
    .stat-desc {
        color: var(--gray);
        margin: 0;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .filter-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .filter-btn {
            width: 200px;
            text-align: center;
        }
        
        .gallery-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection