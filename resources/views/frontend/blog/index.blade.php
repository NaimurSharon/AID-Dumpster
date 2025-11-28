@extends('layouts.frontend')

@section('content')

@php
    $blogPage = \App\Models\Page::where('type','blog')->first();
@endphp
<!-- Blog Section -->
<section class="section-padding">
    <div class="container pt-5">
        <div class="section-header">
            <h1 class="luxury-section-title">{{$blogPage->title}}</h1>
            <p class="luxury-section-subtitle">{{strip_tags($blogPage->content)}}</p>
            
        </div>
        
        <div class="blog-grid">
            @foreach($posts as $blog)
            <article class="blog-card">
                <div class="card-image-container">
                    <img src="{{ asset('public/storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="card-image">
                    <div class="image-overlay"></div>
                </div>
                <div class="card-content">
                    <div class="card-meta">
                        <time datetime="{{ $blog->published_at->toIso8601String() }}" class="publish-date">
                            {{ $blog->published_at->format('F d, Y') }}
                        </time>
                    </div>
                    <h2 class="card-title">
                        <a href="{{ route('blog.show', $blog->slug) }}">{{ $blog->title }}</a>
                    </h2>
                    <p class="card-excerpt">{{ $blog->excerpt }}</p>
                    <div class="card-footer">
                        <a href="{{ route('blog.show', $blog->slug) }}" class="read-more">
                            Continue Reading
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 12H19M19 12L12 5M19 12L12 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($posts->hasPages())
        <div class="pagination-wrapper">
            {{ $posts->links('vendor.pagination.custom') }}
        </div>
        @endif
        
    
    </div>
</section>
@endsection

<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap');
/* Modern Color Scheme */
:root {
    --primary: #2d5f8b;
    --primary-light: #e8f0fe;
    --primary-dark: #1a4a72;
    --secondary: #37a000;
    --dark: #222222;
    --light: #ffffff;
    --light-gray: #f8f9fa;
    --medium-gray: #e9ecef;
    --dark-gray: #495057;
    --text-color: #333333;
    --text-light: #6c757d;
    --border-color: #dee2e6;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.08);
    --shadow-lg: 0 15px 40px rgba(0, 0, 0, 0.15);
    --transition: all 0.3s ease;
    --radius-sm: 4px;
    --radius-md: 8px;
    --radius-lg: 12px;
}

/* Base Styles */
body {
    font-family: "Nunito Sans", sans-serif;
    color: var(--text-color);
    line-height: 1.6;
    background-color: var(--light);
}

/* Luxury Blog Section */
.luxury-blog-section {
    background-color: var(--light-gray);
}

.container {
    margin: 0 auto;
    padding: 0 20px;
}

/* Section Header */
.section-header {
    text-align: center;
    margin-bottom: 60px;
    position: relative;
}

.luxury-section-title {
    font-family: "Nunito Sans", sans-serif;
    font-weight: 700;
    font-size: 2.8rem;
    color: var(--dark);
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.luxury-section-subtitle {
    font-size: 1.2rem;
    color: var(--text-light);
    max-width: 700px;
    margin: 0 auto 2.5rem;
    line-height: 1.6;
}

/* Category Filter */
.category-filter {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 30px;
}

.filter-btn {
    padding: 8px 20px;
    background: transparent;
    border: 1px solid var(--border-color);
    border-radius: 30px;
    color: var(--text-light);
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    transition: var(--transition);
}

.filter-btn:hover, .filter-btn.active {
    background: var(--primary);
    color: var(--light);
    border-color: var(--primary);
}

/* Blog Grid */
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}

@media (max-width: 768px) {
    .blog-grid {
        grid-template-columns: 1fr;
    }
}

/* Blog Card */
.blog-card {
    background: var(--light);
    border-radius: var(--radius-md);
    overflow: hidden;
    transition: var(--transition);
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
    height: 100%;
}

.blog-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.card-image-container {
    height: 240px;
    position: relative;
    overflow: hidden;
}

.card-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.8s ease;
}

.blog-card:hover .card-image {
    transform: scale(1.05);
}

.card-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    background: var(--primary);
    color: var(--light);
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 600;
    z-index: 2;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom, rgba(0,0,0,0) 0%, rgba(0,0,0,0.2) 100%);
    opacity: 0;
    transition: var(--transition);
}

.blog-card:hover .image-overlay {
    opacity: 1;
}

.card-content {
    padding: 25px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.card-meta {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    font-size: 0.85rem;
    color: var(--text-light);
}

.card-title {
    font-family: "Nunito Sans", sans-serif;
    font-weight: 700;
    font-size: 1.4rem;
    line-height: 1.4;
    color: var(--dark);
    margin-bottom: 15px;
    transition: var(--transition);
}

.card-title a {
    color: inherit;
    text-decoration: none;
}

.blog-card:hover .card-title {
    color: var(--primary);
}

.card-excerpt {
    font-size: 1rem;
    line-height: 1.6;
    color: var(--text-light);
    margin-bottom: 20px;
    flex-grow: 1;
}

.card-footer {
    margin-top: auto;
}

.read-more {
    display: inline-flex;
    align-items: center;
    font-weight: 600;
    font-size: 1rem;
    color: var(--primary);
    text-decoration: none;
    transition: var(--transition);
}

.read-more svg {
    margin-left: 8px;
    transition: transform 0.3s ease;
}

.read-more:hover {
    color: var(--primary-dark);
}

.read-more:hover svg {
    transform: translateX(5px);
}

/* Pagination */
.pagination-wrapper {
    margin: 60px 0;
    display: flex;
    justify-content: center;
}


@media (max-width: 992px) {
    .newsletter-cta {
        flex-direction: column;
        text-align: center;
        padding: 40px;
    }
    
    .cta-content {
        margin-bottom: 30px;
    }
    
    .subscribe-form {
        min-width: 100%;
    }
}

@media (max-width: 768px) {
    .luxury-section-title {
        font-size: 2.2rem;
    }
    
    .luxury-section-subtitle {
        font-size: 1.1rem;
    }
    
    .newsletter-cta {
        padding: 30px;
    }
    
    .cta-content h3 {
        font-size: 1.5rem;
    }
}

@media (max-width: 576px) {
    
    .section-header {
        margin-bottom: 40px;
    }
    
    .subscribe-form {
        flex-direction: column;
    }
    
    .card-image-container {
        height: 200px;
    }
}
</style>