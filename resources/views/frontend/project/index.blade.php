@extends('layouts.frontend')

@section('title', "Projects")

@section('content')

@php
    $GalleryPage = \App\Models\Page::where('type','project')->first();
@endphp

<!-- Hero Section with Featured Image -->
<section class="gallery-hero" style="background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), url('{{ $GalleryPage->meta_image ? asset('public/storage/' . $GalleryPage->meta_image) : asset('images/default-service-bg.jpg') }}') center/cover no-repeat;">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <h1 class="hero-title text-white mb-4">{{ $GalleryPage->title }}</h1>
                @if($GalleryPage->content)
                <p class="hero-subtitle text-white mb-5">{!! $GalleryPage->content !!}</p>
                @endif
                
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg rounded">
                        <i class="fas fa-calendar-check me-2"></i>Get A Free Quote
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Grid Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2>Our Projects Gallery</h2>
            <p>Browse our completed projects to see the quality of our work</p>
        </div>
        
        <div class="row gallery-grid">
            @foreach($projects as $project)
            <div class="col-md-6 col-lg-4 mb-4 gallery-item">
                <div class="gallery-card">
                    <a href="{{ route('projects.show', $project->slug) }}">
                        <div class="gallery-image-container">
                            <img src="{{ asset('public/storage/' . $project->featured_image) }}" alt="{{ $project->title }}" class="gallery-image">
                            <div class="gallery-overlay">
                                <div class="overlay-content">
                                    <i class="fas fa-search-plus"></i>
                                    <h5>{{ $project->title }}</h5>
                                    @if($project->location)
                                    <span class="badge">{{ $project->location }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                    <div class="gallery-content">
                        <h4>{{ $project->title }}</h4>
                        @if($project->location)
                        <p><i class="fas fa-map-marker-alt me-2"></i>{{ $project->location }}</p>
                        @endif
                        <div class="project-actions">
                            <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($projects->isEmpty())
        <div class="col-12 text-center py-5">
            <i class="fas fa-image fa-3x text-muted mb-3"></i>
            <h3 class="text-muted">No Projects Available</h3>
            <p class="text-muted">Please check back later to see our work.</p>
        </div>
        @endif

        <!-- PAGINATION -->
        @if($projects->hasPages())
        <div class="row mt-5">
            <div class="col-12">
                <div class="custom-pagination">
                    {{ $projects->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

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
    
    .section-header h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1a365d;
        margin-bottom: 1rem;
    }
    
    .section-header p {
        font-size: 1.1rem;
        color: #6c757d;
        max-width: 600px;
        margin: 0 auto;
    }
    
    /* Gallery Grid */
    .gallery-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .gallery-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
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
        font-size: 1.2rem;
    }
    
    .overlay-content .badge {
        background: #f59e0b;
        color: white;
        padding: 5px 15px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
    }
    
    .gallery-content {
        padding: 25px;
    }
    
    .gallery-content h4 {
        color: #1a365d;
        margin-bottom: 10px;
        font-weight: 600;
        font-size: 1.3rem;
    }
    
    .gallery-content p {
        color: #6c757d;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    
    .gallery-content p i {
        color: #1a365d;
    }
    
    .project-actions {
        text-align: center;
    }
    
    /* Pagination */
    .custom-pagination {
        display: flex;
        justify-content: center;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .gallery-hero {
            padding: 120px 0 80px;
        }
        
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
        }
        
        .section-header h2 {
            font-size: 2rem;
        }
        
        .gallery-content {
            padding: 20px;
        }
        
        .gallery-content h4 {
            font-size: 1.1rem;
        }
    }
    
    @media (max-width: 576px) {
        .gallery-hero {
            padding: 100px 0 60px;
        }
        
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-subtitle {
            font-size: 1rem;
        }
        
        .gallery-grid .col-md-6 {
            margin-bottom: 20px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Add intersection observer for fade-in animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe gallery items for animation
    document.querySelectorAll('.gallery-item').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        item.style.transition = 'all 0.6s ease';
        observer.observe(item);
    });
});
</script>
@endsection