<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | {{ setting('app_name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Favicon -->
    @if(setting('favicon'))
        <!-- Modern browsers -->
        <link rel="icon" href="{{ asset('public/storage/' . setting('favicon')) }}" type="image/x-icon" style="border-radius:50%;">
        <!-- iOS devices -->
        <link rel="apple-touch-icon" href="{{ asset('public/storage/' . setting('favicon')) }}">
    @else
        <link rel="icon" href="{{ asset('public/uploads/4.webp') }}" type="image/x-icon" style="border-radius:50%;">
        <link rel="apple-touch-icon" href="{{ asset('public/uploads/4.webp') }}">
    @endif
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Load Fancybox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"/>
    
    <!-- Roofle Script -->
    <script src="https://app.roofle.com/roof-quote-pro-embedded-widget.js?id=Y4m5j2qoE_Aavif_TmaMp" async></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Service Schema --}}
    @if(setting('schema_local_business_enabled', 1))
        <script type="application/ld+json">
            {!! setting('schema_local_business') !!}
        </script>
    @endif
    <!-- Custom Styles -->
    <style>
        :root {
            --primary: #1a365d;
            --primary-dark: #0f2040;
            --secondary: #e9b949;
            --accent: #e94560;
            --light: #f8f9fa;
            --light-gray: #e9ecef;
            --dark: #2d3748;
            --gray: #718096;
            --btns: ##E2EED1;
            --border-radius: 12px;
            --box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            color: var(--dark);
            line-height: 1.6;
            padding-top: 100px; /* Added to prevent content from being hidden under fixed navbar */
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Roboto', sans-serif;
            font-weight: 700;
        }
        
        .btn-primary {
            background-color: #E2EED1;
            color: #1a365d;
            font-weight: 600;
            text-decoration:none;
            padding: 12px 30px;
            border-color:#E2EED1!important; 
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .btn:hover {
             color: #1a365d!important; 
             background-color: #E2EED1!important; 
             border-color:#E2EED1 !important; 
        }
        
        .btn-primary:active {
            background-color: #E2EED1;
        }
        
        .hero-btn{
            background-color: var(--btns);
            border-color: #d4a63a;
            color: #1a365d;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 30px;
            transition: all 0.3s;
        }
        
        .hero-btn:hover{
            background-color: var(--btns);
            color: #1a365d;
        }
        
        .hero-btn:active {
            color: #1a365d!important;
        }
        
        .bg-primary{
            background-color: #1a365d!important;
            color:white!important;
        }
        
        .bg-fixed {
            background-attachment: fixed!important;
            background-size: cover!important;
            background-position: center!important;
            background-repeat: no-repeat!important;
        }
        
        .bg-image {
            background-image: url('{{ asset('public/storage/' . setting('background-image')) }}') !important;
            background-size: cover!important;
            background-position: center;
            background-attachment: fixed!important;
        }
        
        .roof-cost-image {
            background-image: url('{{ asset('public/storage/' . setting('roof-cost')) }}') !important;
            background-size: cover!important;
            background-position: center;
            background-attachment: fixed!important;
        }
        
        
        /* General Styles */
        .section-padding {
            padding: 80px 0 80px 0;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-header h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--primary);
            position: relative;
            display: inline-block;
        }
        
        .section-header h2:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }
        
        .section-header p {
            font-size: 1.1rem;
            color: var(--gray);
            margin: 0 auto;
        }
        
        .section-title {
            margin-bottom: 50px;
            text-align: center;
        }
        
        .section-title h2 {
            position: relative;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--secondary);
        }
        
        .text-primary{
            color: var(--primary)!important;
        }
    
        
        /* Mobile-specific styles */
        @media (max-width: 767.98px) {
            body {
                padding-top: 70px; /* Reduced for mobile */
            }
        }
    </style>
</head>
<body>

    @include('frontend.partials.global.navbar')

    <main>
        @yield('content')
    </main>

    @include('frontend.partials.global.footer')
    
    @include('frontend.partials.toaster')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.css">
    @push('scripts')
    <script>
        // Fancybox initialization
        Fancybox.bind("[data-fancybox]", {
            Thumbs: {
                autoStart: true,
            },
            Toolbar: {
                display: {
                    left: [],
                    middle: [],
                    right: ["close"],
                },
            },
        });
        
        // FAQ accordion functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentElement;
                item.classList.toggle('active');
            });
        });
        
        // Form submission handling
        document.getElementById('estimatorForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formMessage = document.getElementById('formMessage');
            formMessage.textContent = 'Thank you! We will contact you shortly with your estimate.';
            formMessage.classList.add('success');
            formMessage.style.display = 'block';
            
            setTimeout(() => {
                formMessage.style.display = 'none';
            }, 5000);
            
            this.reset();
        });
        
        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const animateOnScroll = function(elements) {
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const screenPosition = window.innerHeight / 1.3;
                    
                    if (elementPosition < screenPosition) {
                        element.style.opacity = 1;
                        element.style.transform = 'translateY(0)';
                    }
                });
            };
            
            // Add animation to process steps and features
            const animatedElements = document.querySelectorAll('.process-step-card, .feature-card');
            animatedElements.forEach(element => {
                element.style.opacity = 0;
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            });
            
            window.addEventListener('scroll', () => {
                animateOnScroll(animatedElements);
            });
            
            // Initial check on page load
            animateOnScroll(animatedElements);
        });
    </script>
    <!-- Load Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script>
        // Initialize Fancybox if it exists
        if (typeof Fancybox !== 'undefined') {
            Fancybox.bind("[data-fancybox]", {});
        }
    </script>
    @endpush
    
    @stack('scripts')
</body>
</html>