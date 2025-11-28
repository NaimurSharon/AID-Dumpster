@php
    $services = App\Models\HomepageService::active()->ordered()->get();
@endphp

@if($services->count() > 0)
<!-- Services Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2>Unmatched Quality in Materials, Construction & Dumpster Services</h2>
            <p class="lead">With decades of collective experience, our team has the knowledge and resources to tackle projects of any size or complexity. We're proud to be a trusted partner for contractors and developers throughout New England.</p>
        </div>

        <div class="row g-5">
            @foreach($services as $service)
            <div class="col-lg-6">
                <div class="service-card h-100">
                    <div class="row g-4">
                        @if($service->image)
                        <div class="col-md-4">
                            <div class="service-image mb-3">
                                <img src="{{ asset('public/storage/' . $service->image) }}" 
                                     alt="{{ $service->title }}" 
                                     class="img-fluid rounded shadow">
                            </div>
                        </div>
                        @endif
                        <div class="{{ $service->image ? 'col-md-8' : 'col-12' }}">
                            <div class="service-content-3">
                                <h3 class="h4 mb-3">{{ $service->title }}</h3>
                                <p class="text-muted mb-4">{{ $service->description }}</p>
                                @if($service->button_text && $service->button_link)
                                <a href="{{ $service->button_link }}" 
                                   class="btn btn-primary">
                                    {{ $service->button_text }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .service-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .service-image img {
        transition: all 0.3s ease;
        border-radius: 10px;
    }

    .service-card:hover .service-image img {
        transform: scale(1.05);
    }

    .service-content-3 h3 {
        color: #1a365d;
        font-weight: 700;
        border-bottom: 3px solid #1a365d;
        padding-bottom: 0.5rem;
        display: inline-block;
    }


    @media (max-width: 768px) {
        .service-card {
            padding: 1.5rem;
        }
        
        .service-content-3 h3 {
            font-size: 1.25rem;
        }
    }
</style>
@endif