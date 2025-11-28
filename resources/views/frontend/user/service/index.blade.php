@extends('frontend.layout.user-app')

@section('title', 'Services')

@section('content')
<div class="services-container">
    <!-- Recommended Services Section -->
    <div class="luxury-section-card">
        <div class="section-header">
            <div class="header-content">
                <h1 class="section-title">Available Services For You</h1>
                <p class="section-subtitle">Discover our premium selection of services</p>
            </div>
            <!--<a href="{{ route('user.services.index') }}" class="luxury-view-all">-->
            <!--    Browse All <i class="fas fa-arrow-right"></i>-->
            <!--</a>-->
        </div>
        
        <div class="luxury-services-grid">
            @foreach($services as $service)
            <div class="luxury-service-card">
                <div class="service-image-container">
                    <div class="service-image" style="background-image: url('{{ $service->details->first()->main_image }}')"></div>
                    <div class="service-price-tag">
                        @if($service->price_type == 'fixed')
                            ${{ number_format($service->base_price, 2) }}
                        @else
                            ${{ number_format($service->hourly_rate, 2) }}/hr
                        @endif
                    </div>
                </div>
                <div class="service-details">
                    <h3 class="service-title">{{ $service->name }}</h3>
                    <p class="service-description">{{ Str::limit($service->details->first()->short_description, 80) }}</p>
                    <div class="service-footer">
                        <div class="service-rating">
                            @if($service->review >0)
                                <i class="fas fa-star"></i>
                                <span>{{$service->review}}</span>
                            @endif
                        </div>
                        
                        <a href="{{ route('service.show', $service->slug) }}" class="luxury-book-btn">
                            <i class="fas fa-bookmark"></i> Book Now
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Luxury Pagination -->
        @if($services->hasPages())
        <div class="luxury-pagination-container">
            <div class="pagination-info">
                Showing <span>{{ $services->firstItem() }}</span> to 
                <span>{{ $services->lastItem() }}</span> of 
                <span>{{ $services->total() }}</span> services
            </div>
            
            <nav class="pagination-nav">
                <ul class="luxury-pagination">
                    {{-- Previous Page Link --}}
                    @if ($services->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $services->previousPageUrl() }}" aria-label="Previous">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    @endif
        
                    {{-- Pagination Elements --}}
                    @foreach ($services->getUrlRange(1, $services->lastPage()) as $page => $url)
                        @if ($page == $services->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
        
                    {{-- Next Page Link --}}
                    @if ($services->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $services->nextPageUrl() }}" aria-label="Next">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --dark-grey: #323232;
    --cream-1: #d7ccbd;
    --cream-2: #e4ded4;
    --cream-3: #e8e5de;
    --taupe: #b6a08a;
    --pure-white: #FFFFFF;
    --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.services-container {
    font-family: 'Nunito Sans', sans-serif;
}

/* Luxury Section Card */
.luxury-section-card {
    background: var(--pure-white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    transition: var(--transition);
}

.luxury-section-card:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid var(--cream-3);
}

.header-content {
    flex: 1;
}

.section-title {
    font-size: 1.75rem;
    color: var(--dark-grey);
    margin-bottom: 0.5rem;
    font-weight: 700;
}

.section-subtitle {
    color: var(--taupe);
    font-size: 0.9rem;
    margin-bottom: 0;
}

.luxury-view-all {
    color: var(--taupe);
    font-weight: 600;
    display: flex;
    align-items: center;
    transition: var(--transition);
    padding: 0.5rem 1rem;
    border-radius: 50px;
    border: 1px solid var(--cream-3);
}

.luxury-view-all:hover {
    color: var(--pure-white);
    background-color: var(--taupe);
    border-color: var(--taupe);
    text-decoration: none;
}

.luxury-view-all i {
    margin-left: 0.5rem;
    font-size: 0.8rem;
    transition: var(--transition);
}

.luxury-view-all:hover i {
    transform: translateX(3px);
}

/* Luxury Services Grid */
.luxury-services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
    padding: 1.5rem;
}

.luxury-service-card {
    background: var(--pure-white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    transition: var(--transition);
    position: relative;
}

.luxury-service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.service-image-container {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.service-image {
    height: 100%;
    width: 100%;
    background-size: cover;
    background-position: center;
    transition: var(--transition);
}

.luxury-service-card:hover .service-image {
    transform: scale(1.05);
}

.service-price-tag {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background-color: rgba(255, 255, 255, 0.9);
    color: var(--taupe);
    padding: 0.35rem 0.75rem;
    border-radius: 50px;
    font-weight: 700;
    font-size: 0.85rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.service-details {
    padding: 1.25rem;
}

.service-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--dark-grey);
    margin-bottom: 0.75rem;
    line-height: 1.3;
}

.service-description {
    color: var(--taupe);
    font-size: 0.85rem;
    margin-bottom: 1.25rem;
    line-height: 1.5;
}

.service-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.service-rating {
    display: flex;
    align-items: center;
    color: var(--taupe);
    font-size: 0.85rem;
}

.service-rating i {
    color: #FFC107;
    margin-right: 0.25rem;
    font-size: 0.8rem;
}

.luxury-book-btn {
    background-color: var(--taupe);
    color: var(--pure-white);
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.85rem;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    font-weight: 500;
    border: none;
    text-decoration: none;
}

.luxury-book-btn:hover {
    background-color: var(--dark-grey);
    color: var(--pure-white);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(182, 160, 138, 0.25);
}

.luxury-book-btn i {
    margin-right: 0.5rem;
    font-size: 0.8rem;
}

/* Luxury Pagination */
.luxury-pagination-container {
    padding: 1.5rem;
    border-top: 1px solid var(--cream-3);
    display: flex;
    flex-direction: column;
    align-items: center;
}

.pagination-info {
    color: var(--dark-grey);
    font-size: 0.9rem;
    margin-bottom: 1.25rem;
    letter-spacing: 0.5px;
}

.pagination-info span {
    color: var(--taupe);
    font-weight: 600;
}

.pagination-nav {
    display: flex;
    justify-content: center;
}

.luxury-pagination {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 0.75rem;
}

.page-item {
    margin: 0;
}

.page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2.75rem;
    height: 2.75rem;
    border-radius: 8px;
    background-color: var(--cream-3);
    border: 1px solid var(--cream-2);
    color: var(--dark-grey);
    font-size: 0.95rem;
    text-decoration: none;
    transition: var(--transition);
    box-shadow: 0 2px 6px rgba(50, 50, 50, 0.05);
}

.page-link:hover {
    background-color: var(--cream-2);
    border-color: var(--cream-1);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(50, 50, 50, 0.1);
    color: var(--dark-grey);
}

.page-item.active .page-link {
    background-color: var(--taupe);
    border-color: var(--taupe);
    color: var(--pure-white);
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(182, 160, 138, 0.25);
}

.page-item.disabled .page-link {
    color: var(--cream-2);
    background-color: var(--cream-3);
    border-color: var(--cream-3);
    cursor: not-allowed;
    opacity: 0.7;
}

.page-link i {
    font-size: 0.85rem;
    color: inherit;
}

/* Responsive Adjustments */
@media (max-width: 992px) {
    .services-container {
        padding: 1.5rem;
    }
    
    .luxury-services-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .services-container {
        padding: 1rem;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        padding: 1.25rem;
    }
    
    .luxury-view-all {
        margin-top: 1rem;
        align-self: flex-end;
    }
    
    .luxury-services-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        padding: 1rem;
        gap: 1rem;
    }
    
    .luxury-pagination-container {
        padding: 1.25rem 1rem;
    }
    
    .luxury-pagination {
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .page-link {
        width: 2.5rem;
        height: 2.5rem;
        font-size: 0.9rem;
    }
    
    .pagination-info {
        font-size: 0.85rem;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .luxury-services-grid {
        grid-template-columns: 1fr;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
}
</style>
@endpush