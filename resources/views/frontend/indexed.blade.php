@extends('layouts.frontend')


@php
    $homeData = App\Models\HomePage::first();
    $dumpsterSizes = App\Models\DumpsterSize::active()->ordered()->get();
    $additionalFees = App\Models\AdditionalFee::active()->ordered()->get();
@endphp

@section('title', $homePage->meta_title ?? 'Rhode Island Dumpster Rental Services')

@section('content')

<!-- Hero Section -->
<section class="hero" style="background: url('{{ asset('public/storage/' . $homeData->hero_background_image) }}') no-repeat center top/cover;">
    <div class="container text-start">
        <h1>{{ $homeData->hero_title ?? 'DUMPSTER RENTAL' }}</h1>
        <p>{{ $homeData->hero_subtitle ?? "Rhode Island's most reliable and affordable dumpster rental services. Offering a variety of sizes to accommodate any project, ensuring prompt delivery and pickup for a hassle-free waste management solution." }}</p>
    </div>
</section>

<!-- SAME-DAY DELIVERY SECTION -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column -->
            <div class="col-lg-7">
                
                @if(!empty($homeData->warranty_background_image))
                    <div class="mb-4">
                        <img src="{{ asset('public/storage/' . $homeData->warranty_background_image) }}" 
                             alt="Warranty Section Image" 
                             class="img-fluid rounded shadow-sm" 
                             style="width: 100%; height: auto; object-fit: cover;">
                    </div>
                @endif
                <h2 class="fw-bold text-uppercase mb-4" style="font-size: 2.2rem; color: #1a365d;">
                    {{ $homeData->warranty_title }}
                </h2>
            
                <p class="mb-4" style="font-size: 1.15rem; line-height: 1.8; color: #333;">
                    {{ $homeData->warranty_content }}
                </p>
            
                @foreach($dumpsterSizes as $dumpster)
                    <div class="mb-4">
                        <p class="fw-bold mb-2" style="font-size: 1.2rem; color: #1a365d;">
                            {{ $dumpster->size }} = {{ $dumpster->price }}
                        </p>
            
                        @if($dumpster->uses)
                            <ul class="list-unstyled mb-0" style="font-size: 1.05rem; line-height: 1.7; color: #444;">
                                @foreach(explode(',', $dumpster->uses) as $use)
                                    <li>• {{ trim($use) }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            
                <div class="mt-5" style="font-size: 1.05rem; line-height: 1.7; color: #333;">
                    <p class="mb-2">
                        <strong>Any additional days after 10 days will be billed at $10 per day.</strong>
                    </p>
                    <p class="mb-2">Overage fees may apply if the weight limit is exceeded.</p>
            
                    @foreach($additionalFees as $fee)
                        <p class="mb-1">
                            {{ $fee->item }} — <strong style="color: #1a365d;">{{ $fee->price }}</strong>
                        </p>
                    @endforeach
                </div>
            </div>


           <!-- Right Column: Form -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4" style='background-color:#f2f2f2;'>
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
            
                <!-- Centered Bottom Content -->
                <div class="text-center mt-5">
                    <h2 class="fw-bold text-uppercase display-5 mb-3">
                        <a href="tel:{{ setting('phone_number') }}" class="phone-link text-dark text-decoration-none" style="font-size: 2.5rem;">
                            {{ setting('phone_number') }}
                        </a>
                    </h2>
            
                    <!-- Areas We Serve Section -->
                    <h3 class="fw-bold my-6">Drop OFF Locations</h3>
                    <ul class="list-unstyled my-5">
                        @foreach($areasWeServe as $area)
                            <li>
                                <a href="{{ route('service-areas.show', $area->slug) }}" class="text-dark text-decoration-none" style='font-size:1.2rem;'>
                                    {{ $area->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>


        </div>
    </div>
</section>

<style>
.hero {
    background-size: cover;
    background-position: center top;
    padding: 140px 0 100px;
    color: #fff;
    text-align: left;
}
.hero h1 {
    font-size: 2.8rem;
    font-weight: 700;
    text-transform: uppercase;
}
.hero p {
    font-size: 1.1rem;
    max-width: 750px;
    margin-top: 15px;
}
.section-padding {
    padding: 80px 0;
}
.card {
    border-radius: 8px;
}
.form-control {
    padding: 12px 14px;
    border-radius: 4px;
    border: 1px solid #d1d5db;
}
.form-control:focus {
    border-color: #1a365d;
    box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.1);
}
.footer-contact h5 {
    font-weight: 700;
    text-transform: uppercase;
}
.footer-contact ul li {
    margin-bottom: 6px;
}
.bg-primary {
    background-color: #1a365d !important;
}
@media (max-width: 768px) {
    .hero { padding: 100px 0 70px; }
    .hero h1 { font-size: 2rem; }
}
</style>
@endsection