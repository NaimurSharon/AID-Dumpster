@extends('frontend.layout.app')

@section('content')
<div class="container py-5">
    <!-- Search Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form id="searchForm" action="{{ route('services.search') }}" method="GET">
                        <div class="input-group">
                            <input type="text" 
                                   name="q" 
                                   class="form-control form-control-lg" 
                                   placeholder="Search for services..." 
                                   value="{{ request('q') }}"
                                   aria-label="Search services">
                            <button class="btn btn-primary btn-lg px-4" type="submit">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                        
                        <!-- Filters -->
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Location</label>
                                <select name="location" class="form-select">
                                    <option value="">All Locations</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->state }}" {{ request('location') == $location->state ? 'selected' : '' }}>
                                            {{ $location->state }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select">
                                    <option value="">Any Rating</option>
                                    <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4+ Stars</option>
                                    <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3+ Stars</option>
                                </select>
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label">Sort By</label>
                                <select name="sort" class="form-select">
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-12 d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary" id="resetFilters">
                                    <i class="fas fa-undo"></i> Reset Filters
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Apply Filters
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Results Section -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                @if(request()->has('q') && request('q'))
                    Search Results for "{{ request('q') }}"
                @else
                    Latest Services
                @endif
            </h2>
            
            @if($services->count() > 0)
                <div class="row g-4">
                    @foreach($services as $service)
                        <div class="col-lg-4 col-md-6">
                            <div class="card service-card h-100 shadow-sm">
                                <div class="card-img-top position-relative">
                                    @if($service->image)
                                        <img src="{{ asset('storage/'.$service->image) }}" class="img-fluid" alt="{{ $service->name }}">
                                    @else
                                        <div class="service-image-placeholder bg-light d-flex align-items-center justify-content-center">
                                            <i class="fas fa-tools fa-4x text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="badge bg-primary position-absolute top-0 end-0 m-2">
                                        {{ $service->category->name }}
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0">{{ $service->name }}</h5>
                                        <div class="text-warning">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star{{ $i <= $service->average_rating ? '' : '-empty' }}"></i>
                                            @endfor
                                            <small class="text-muted">({{ $service->reviews_count }})</small>
                                        </div>
                                    </div>
                                    <p class="card-text text-muted">{{ Str::limit($service->description, 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                            <small>{{ $service->contractor->user->profile->city }}, {{ $service->contractor->user->profile->state }}</small>
                                        </div>
                                        <h5 class="mb-0 text-primary">
                                            @if($service->price_type == 'fixed')
                                                ${{ number_format($service->base_price) }}
                                            @else
                                                ${{ number_format($service->hourly_rate) }}/hr
                                            @endif
                                        </h5>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-0">
                                    <a href="{{ route('services.show', $service) }}" class="btn btn-primary w-100">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-5">
                    {{ $services->appends(request()->query())->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    No services found matching your criteria. Try adjusting your search or filters.
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .service-card {
        transition: all 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .service-card .card-img-top {
        height: 200px;
        object-fit: cover;
    }
    
    .service-image-placeholder {
        height: 200px;
        width: 100%;
    }
    
    .pagination .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
    }
    
    .pagination .page-link {
        color: var(--primary);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Reset filters
        document.getElementById('resetFilters').addEventListener('click', function() {
            window.location.href = "{{ route('services.search') }}";
        });
        
        // Auto-submit when certain filters change
        document.querySelectorAll('select[name="sort"]').forEach(select => {
            select.addEventListener('change', function() {
                document.getElementById('searchForm').submit();
            });
        });
    });
</script>
@endsection