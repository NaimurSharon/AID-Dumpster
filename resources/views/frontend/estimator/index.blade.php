@extends('layouts.frontend')

@section('title', "Roofing Cost Estimator | " . setting('app_name'))

@section('content')

@php
    // Get estimator data if available
    $estimatorData = App\Models\HomePage::first();
@endphp

<!-- Hero Section -->
<section class="estimator-hero" style="background: linear-gradient(rgba(26, 54, 93, 0.85), rgba(26, 54, 93, 0.85)), url('https://images.unsplash.com/photo-1580999900638-3b3ca3cc1f43?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <h1 class="hero-title text-white mb-4">ROOFING COST ESTIMATOR</h1>
                <p class="hero-subtitle text-white mb-5">Get an accurate estimate for your roofing project in minutes</p>
            </div>
        </div>
    </div>
</section>

<!-- Cost Estimator Section -->
@include('frontend.partials.estimator-section')

<!-- Benefits Section -->
<!--<section class="section-padding bg-light">-->
<!--    <div class="container">-->
<!--        <div class="section-header text-center mb-5">-->
<!--            <h2>Why Use Our Cost Estimator?</h2>-->
<!--            <p>Our roofing cost estimator provides accurate, personalized estimates for your specific project needs</p>-->
<!--        </div>-->
<!--        <div class="row">-->
<!--            <div class="col-md-4 mb-4">-->
<!--                <div class="text-center">-->
<!--                    <div class="benefit-icon mb-3">-->
<!--                        <i class="fas fa-calculator fa-3x text-primary"></i>-->
<!--                    </div>-->
<!--                    <h4>Accurate Estimates</h4>-->
<!--                    <p>Get detailed cost breakdowns based on your specific roof size, materials, and location.</p>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-md-4 mb-4">-->
<!--                <div class="text-center">-->
<!--                    <div class="benefit-icon mb-3">-->
<!--                        <i class="fas fa-clock fa-3x text-primary"></i>-->
<!--                    </div>-->
<!--                    <h4>Quick Results</h4>-->
<!--                    <p>Receive your estimate within minutes, not days. No need to wait for callbacks or site visits.</p>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-md-4 mb-4">-->
<!--                <div class="text-center">-->
<!--                    <div class="benefit-icon mb-3">-->
<!--                        <i class="fas fa-dollar-sign fa-3x text-primary"></i>-->
<!--                    </div>-->
<!--                    <h4>No Obligation</h4>-->
<!--                    <p>Our estimates are completely free with no commitment required. Get pricing before you decide.</p>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!-- CTA Section -->
@include('frontend.partials.contact')

<style>
    /* Estimator Hero Section */
    .estimator-hero {
        padding: 120px 0 80px;
        position: relative;
    }
    
    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 20px;
    }
    
    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 30px;
    }
    
    /* Estimator Section */
    .estimator-section {
        background-color: #f8f9fa;
    }
    
    .estimator-form {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
    }
    
    .form-control, .form-select {
        padding: 15px;
        border-radius: 5px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #1a365d;
        box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.1);
        outline: none;
    }
    
    .form-label {
        font-weight: 600;
        color: #212529;
        margin-bottom: 8px;
        display: block;
    }
    
    /* Benefit Icons */
    .benefit-icon {
        width: 80px;
        height: 80px;
        background: rgba(44, 111, 187, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    
    /* Alert styles */
    .alert {
        padding: 15px;
        border-radius: 5px;
        margin-top: 20px;
    }
    
    .alert-success {
        color: #0f5132;
        background-color: #d1e7dd;
        border-color: #badbcc;
    }
    
    .alert-danger {
        color: #842029;
        background-color: #f8d7da;
        border-color: #f5c2c7;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .estimator-hero {
            padding: 100px 0 60px;
        }
        
        .hero-title {
            font-size: 2.2rem;
        }
        
        .estimator-form {
            padding: 20px;
        }
    }
</style>

@endsection