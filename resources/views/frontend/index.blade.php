@extends('layouts.frontend')

@php
    $homeData = App\Models\HomePage::first();
    $dumpsterSizes = App\Models\DumpsterSize::active()->ordered()->get();
    $additionalFees = App\Models\AdditionalFee::active()->ordered()->get();
@endphp

@section('title', $homePage->meta_title ?? 'Rhode Island Dumpster Rental Services')

@section('content')

<!-- Hero Section -->
<section class="hero" style="background: linear-gradient(rgba(26, 54, 93, 0.2), rgba(26, 54, 93, 0.2)), url('{{ asset('public/storage/' . $homeData->hero_background_image) }}') no-repeat center center/cover;">
    <div class="container">
        <h1>{{ $homeData->hero_title ?? 'DUMPSTER RENTAL' }}</h1>
        <p>{{ $homeData->hero_subtitle ?? "Rhode Island's most reliable and affordable dumpster rental services. Offering a variety of sizes to accommodate any project, ensuring prompt delivery and pickup for a hassle-free waste management solution." }}</p>
        <a href="#contact-form" class="btn-primary btn-lg">{{ $homeData->hero_button_text ?? 'GET A QUOTE' }}</a>
    </div>
</section>

<!-- Services/Features Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Our Dumpster Services</h2>
            <p>Reliable dumpster rentals for any project size</p>
        </div>
        <div class="row">
            @foreach($dumpsterSizes as $dumpster)
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <h4 class="card-title fw-bold" style="color: #1a365d;">{{ $dumpster->size }}</h4>
                        <h5 class="text-primary mb-3">{{ $dumpster->price }}</h5>
                        @if($dumpster->uses)
                        <ul class="list-unstyled">
                            @foreach(explode(',', $dumpster->uses) as $use)
                            <li class="mb-2">• {{ trim($use) }}</li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Main Content Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column -->
            <div class="col-lg-7">
                <div class="section-title text-start">
                    <h2>{{ $homeData->warranty_title ?? 'Same-Day Delivery Available' }}</h2>
                    <p class="mb-4">{{ $homeData->warranty_content ?? 'We provide fast, reliable dumpster rental services with same-day delivery options for your convenience.' }}</p>
                </div>
                
                @if(!empty($homeData->warranty_background_image))
                <div class="mb-4">
                    <img src="{{ asset('public/storage/' . $homeData->warranty_background_image) }}" 
                         alt="Dumpster Services" 
                         class="img-fluid rounded shadow-sm" 
                         style="width: 100%; height: auto; object-fit: cover;">
                </div>
                @endif
                
                <div class="mt-4">
                    <h4 class="fw-bold mb-3" style="color: #1a365d;">Additional Information</h4>
                    <div class="mb-3">
                        <p><strong>Any additional days after 10 days will be billed at $10 per day.</strong></p>
                        <p>Overage fees may apply if the weight limit is exceeded.</p>
                    </div>
                    
                    @if($additionalFees->count() > 0)
                    <h5 class="fw-bold mb-3" style="color: #1a365d;">Additional Fees</h5>
                    <div class="row">
                        @foreach($additionalFees as $fee)
                        <div class="col-md-6 mb-2">
                            <p class="mb-1">{{ $fee->item }} — <strong style="color: #1a365d;">{{ $fee->price }}</strong></p>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right Column: Form -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4" id="contact-form">
                    <h4 class="text-center mb-4 fw-bold" style="color: #1a365d;">Get Your Quote</h4>
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <input type="tel" name="phone" class="form-control" placeholder="Phone" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea name="message" class="form-control" rows="3" placeholder="Your Message"></textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" required>
                            <label class="form-check-label">
                                I agree to terms & conditions provided by the company. By providing my phone number, I agree to receive text messages from the business.
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold text-uppercase">
                            {{ $homeData->estimator_button_text ?? 'SUBMIT' }}
                        </button>
                    </form>
                </div>
            
                <!-- Contact & Service Areas -->
                <div class="text-center mt-5">
                    <h3 class="fw-bold mb-4" style="color: #1a365d;">Call Us Today</h3>
                    <h2 class="fw-bold text-uppercase mb-4">
                        <a href="tel:{{ setting('phone_number') }}" class="phone-link text-decoration-none" style="color: #1a365d; font-size: 2.2rem;">
                            {{ setting('phone_number') }}
                        </a>
                    </h2>
            
                    <!-- Areas We Serve Section -->
                    <div class="mt-5">
                        <h3 class="fw-bold mb-4" style="color: #1a365d;">Areas We Serve</h3>
                        <div class="row">
                            @foreach($areasWeServe as $area)
                            <div class="col-md-6 mb-2">
                                    {{ $area->name }}
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Our Dumpster Services</h2>
            <p>Experience the difference with our professional waste management solutions</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="mb-3" style="font-size: 3rem; color: #1a365d;">✓</div>
                    <h5 style="color: #1a365d;">Fast Delivery</h5>
                    <p>Same-day delivery available for your urgent projects</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="mb-3" style="font-size: 3rem; color: #1a365d;">✓</div>
                    <h5 style="color: #1a365d;">Competitive Pricing</h5>
                    <p>Transparent pricing with no hidden fees</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="mb-3" style="font-size: 3rem; color: #1a365d;">✓</div>
                    <h5 style="color: #1a365d;">Multiple Sizes</h5>
                    <p>Various dumpster sizes to fit any project need</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Hero Section */
.hero {
    color: white;
    padding: 180px 0 100px;
    text-align: center;
}

.hero h1 {
    font-size: 3.5rem;
    margin-bottom: 20px;
    font-weight: 700;
    text-transform: uppercase;
}

.hero p {
    font-size: 1.25rem;
    margin: 0 auto 40px;
    max-width: 800px;
}

.hero a {
    border-radius: 5px;
    padding: 1rem 2rem;
    font-weight: bold;
}

/* Section Styling */
.section-padding {
    padding: 80px 0;
}

.section-title {
    text-align: center;
    margin-bottom: 50px;
}

.section-title h2 {
    font-size: 2.5rem;
    margin-bottom: 15px;
    color: #1a365d;
    font-weight: 700;
}

.section-title p {
    font-size: 1.1rem;
    color: #666;
    max-width: 700px;
    margin: 0 auto;
}

/* Card Styling */
.card {
    border-radius: 8px;
    transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}

/* Form Styling */
.form-control {
    padding: 12px 14px;
    border-radius: 4px;
    border: 1px solid #d1d5db;
}

.form-control:focus {
    border-color: #1a365d;
    box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.1);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .hero {
        padding: 150px 0 80px;
    }
    
    .hero h1 {
        font-size: 2.5rem;
    }
    
    .section-padding {
        padding: 60px 0;
    }
    
    .section-title h2 {
        font-size: 2rem;
    }
}
</style>

{{-- Service Schema --}}
@if(setting('schema_service_enabled', 1))
    <script type="application/ld+json">
        {!! setting('schema_service') !!}
    </script>
@endif

@endsection