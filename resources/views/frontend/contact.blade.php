@extends('layouts.frontend')

@section('title', setting('contact_page_title', 'Contact Us') . ' | ' . setting('app_name'))

@section('description', setting('contact_page_description', 'Get in touch with our roofing experts for quotes and consultations'))

@section('content')

@php
    $ContactPage = \App\Models\Page::where('type','contact-us')->first();
@endphp
<!-- Hero Section -->
<section class="contact-hero" style="background: linear-gradient(rgba(26, 54, 93, 0.9), rgba(26, 54, 93, 0.9)), url('{{ asset('public/storage/' . $ContactPage->meta_image) }}') center/cover no-repeat;">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="hero-title text-white mb-4">{{ $ContactPage->title }}</h1>
                @if($ContactPage->content)
                <p class="hero-subtitle text-white mb-4">{!! $ContactPage->content !!}</p>
                @endif
                <nav aria-label="breadcrumb" class="justify-content-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contact</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <div class="contact-form-container">
                    <div class="contact-form-header">
                        <h2 class="mb-2">{{ setting('contact_form_title', 'Get Your Free Consultation') }}</h2>
                        <p>{{ setting('contact_form_subtitle', 'Fill out the form below and our team will get back to you within 24 hours') }}</p>
                    </div>
                    
                    <div class="contact-form-body">
                        <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            
                            <!-- Spam Protection Fields -->
                            <div class="d-none" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                            </div>
                            <input type="hidden" name="timestamp" id="timestamp" value="{{ time() }}">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" name="name" class="form-control" placeholder="Your full name" required>
                                        <div class="invalid-feedback" id="nameError"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Email Address *</label>
                                        <input type="email" name="email" class="form-control" placeholder="your.email@example.com" required>
                                        <div class="invalid-feedback" id="emailError"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Phone Number *</label>
                                        <input type="tel" name="phone" class="form-control" placeholder="(555) 123-4567" required>
                                        <div class="invalid-feedback" id="phoneError"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">City/Town *</label>
                                        <input type="text" name="city" class="form-control" placeholder="Where is your project located?" required>
                                        <div class="invalid-feedback" id="cityError"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label class="form-label">Project Type</label>
                                <select name="project_type" class="form-select">
                                    <option value="">Select project type</option>
                                    <option value="residential">Residential Roofing</option>
                                    <option value="commercial">Commercial Roofing</option>
                                    <option value="repair">Roof Repair</option>
                                    <option value="replacement">Roof Replacement</option>
                                    <option value="maintenance">Roof Maintenance</option>
                                    <option value="inspection">Roof Inspection</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group mb-4">
                                <label class="form-label">How can we help you? *</label>
                                <textarea name="message" class="form-control" rows="5" placeholder="Tell us about your project or question..." required></textarea>
                                <div class="form-text">Please provide as much detail as possible for accurate estimates.</div>
                                <div class="invalid-feedback" id="messageError"></div>
                            </div>
                            
                            <!-- reCAPTCHA -->
                            <!--<div class="form-group mb-4">-->
                            <!--    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>-->
                            <!--    <div class="invalid-feedback" id="recaptchaError"></div>-->
                            <!--</div>-->
                            
                            <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>
                                <span class="btn-text">Send Message</span>
                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                            </button>
                        </form>
                        
                        <div id="formMessage" class="alert mt-3" style="display: none;"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="contact-info-card">
                    <h3 class="mb-4">Get In Touch</h3>
                    
                    <div class="contact-info-item mb-4">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h5>Phone</h5>
                            <p><a href="tel:{{ setting('contact_phone', '401-205-5638') }}">{{ setting('contact_phone', '401-205-5638') }}</a></p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item mb-4">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h5>Email</h5>
                            <p><a href="mailto:{{ setting('contact_email', 'info@aidroofing.com') }}">{{ setting('contact_email', 'info@aidroofing.com') }}</a></p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item mb-4">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h5>Address</h5>
                            <p>{{ setting('contact_address', '255 York Avenue Pawtucket, RI 02860') }}</p>
                        </div>
                    </div>
                    
                    <div class="contact-info-item mb-4">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h5>Business Hours</h5>
                            <p>{{ setting('contact_hours', 'Monday - Friday: 8:00 AM - 6:00 PM') }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h5 class="mb-3">Follow Us</h5>
                        <div class="contact-social-links">
                            <a href="#" class="contact-social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="contact-social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="contact-social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="contact-social-link"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="bg-light">
    <div class="container-fluid p-0">
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2973.495365181224!2d-71.3908239240581!3d41.8727820669675!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89e4441c1e3b2a5b%3A0x7f5a5a5a5a5a5a5a!2s255%20York%20Ave%2C%20Pawtucket%2C%20RI%2002860!5e0!3m2!1sen!2sus!4v1622540000000!5m2!1sen!2sus" 
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>

<style>
    /* Contact Hero Section */
    .contact-hero {
        padding: 120px 0 80px;
        color:#fff!important;
        position: relative;
    }
    
    .hero-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .hero-subtitle {
        font-size: 1.2rem;
        margin-bottom: 2rem;
    }
    
    /* Breadcrumb */
    .breadcrumb {
        background: transparent;
        justify-content: center;
        margin: 0;
        padding: 0;
    }
    
    .breadcrumb-item a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
    }
    
    .breadcrumb-item.active {
        color: var(--secondary);
    }
    
    /* Contact Form */
    .contact-form-container {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .contact-form-header {
        background: var(--primary);
        color: white!important;
        padding: 30px;
    }
    
    .contact-form-body {
        padding: 30px;
    }
    
    .form-control, .form-select {
        padding: 12px 15px;
        border-radius: 8px;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.1);
        outline: none;
    }
    
    .form-label {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
        display: block;
    }
    
    /* Contact Info Card */
    .contact-info-card {
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        height: fit-content;
    }
    
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }
    
    .contact-icon {
        width: 40px;
        height: 40px;
        background: var(--light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        flex-shrink: 0;
    }
    
    .contact-details h5 {
        margin: 0 0 5px 0;
        color: var(--primary);
    }
    
    .contact-details p {
        margin: 0;
        color: var(--gray);
    }
    
    .contact-details a {
        color: var(--gray);
        text-decoration: none;
    }
    
    .contact-details a:hover {
        color: var(--primary);
    }
    
    /* Social Links */
    .contact-social-links {
        display: flex;
        gap: 10px;
    }
    
    .contact-social-link {
        width: 40px;
        height: 40px;
        background: var(--light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .contact-social-link:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }
    
    /* Map */
    .map-container {
        width: 100%;
    }
    
    .map-container iframe {
        display: block;
    }
    
    /* Alert styles */
    .alert-success {
        color: #0f5132;
        background-color: #d1e7dd;
        border-color: #badbcc;
        border-radius: 8px;
    }
    
    .alert-danger {
        color: #842029;
        background-color: #f8d7da;
        border-color: #f5c2c7;
        border-radius: 8px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .contact-hero {
            padding: 100px 0 60px;
        }
        
        .hero-title {
            font-size: 2rem;
        }
        
        .contact-form-header,
        .contact-form-body {
            padding: 20px;
        }
        
        .contact-info-card {
            padding: 20px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const messageDiv = document.getElementById('formMessage');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
        submitButton.disabled = true;
        
        try {
            const formData = new FormData(form);
            
            const response = await fetch('{{ route("contact.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                console.log('sexxess');
                messageDiv.textContent = result.message;
                messageDiv.className = 'alert alert-success';
                messageDiv.style.display = 'block';
                form.reset();
            } else {
                // Handle validation errors
                if (result.errors) {
                    let errorMessage = 'Please fix the following errors:<br>';
                    for (const field in result.errors) {
                        errorMessage += `• ${result.errors[field][0]}<br>`;
                    }
                    messageDiv.innerHTML = errorMessage;
                } else {
                    messageDiv.textContent = result.message;
                }
                messageDiv.className = 'alert alert-danger';
                messageDiv.style.display = 'block';
            }
        } catch (error) {
            messageDiv.textContent = 'There was an error submitting your message. Please try again.';
            messageDiv.className = 'alert alert-danger';
            messageDiv.style.display = 'block';
        } finally {
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
            
            // Scroll to message
            messageDiv.scrollIntoView({ behavior: 'smooth' });
            
            // Hide message after 10 seconds
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 10000);
        }
    });
});
</script>

@endsection