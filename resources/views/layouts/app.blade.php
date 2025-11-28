<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | {{ setting('app_name') }}</title>
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Link to Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap" rel="stylesheet">
    <link href="{{ asset('public/css/fonts.css') }}" rel="stylesheet">
    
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

    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-dark: #2c2c2c;
            --primary-brown: #5e4b3a;
            --accent-gold: #d4af37;
            --light-text: #f8f9fa;
            --dark-text: #212529;
        }
        
        body {
            font-family: 'Nunito Sans', sans-serif;
            background-color: #f8f9fa;
            color: var(--dark-text);
        }
        
        
        /* For chapters or large numbers, use 'The Seasons' font */
        h1, h2, h3, .chapter-title {
            font-family: 'Nunito Sans', sans-serif;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        .admin-sidebar {
            width: 250px;
            background-color: var(--primary-dark);
            color: white;
            transition: all 0.3s;
            position: fixed;
            height: 100vh;
            z-index: 1000;
        }
        
        .admin-content {
            flex: 1;
            margin-left: 250px;
            min-height: 100vh;
            transition: all 0.3s;
        }
        
        .admin-navbar {
            background-color: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.15);
            padding: 0.75rem 1.5rem;
        }
        
        .sidebar-header {
            background-color: rgba(0, 0, 0, 0.2);
        }
        
        .sidebar-logo {
            font-size: 1.5rem;
        }
        
        .text-gold {
            color: var(--accent-gold);
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            color: white;
            background-color: rgba(0, 0, 0, 0.2);
            border-left: 3px solid var(--accent-gold);
        }
        
        .nav-link i {
            width: 20px;
            text-align: center;
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
        }
        
        .page-title {
            color: var(--primary-dark);
            font-weight: 600;
            font-size: 1.5rem;
        }
        
        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(33, 40, 50, 0.1);
            margin-bottom: 1.5rem;
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1rem 1.5rem;
            font-weight: 600;
        }
        
        .border-left-primary {
            border-left: 4px solid #4e73df;
        }
        
        .border-left-success {
            border-left: 4px solid #1cc88a;
        }
        
        .border-left-info {
            border-left: 4px solid #36b9cc;
        }
        
        .border-left-warning {
            border-left: 4px solid #f6c23e;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--primary-dark);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }
        
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
        }
        
        .btn-outline-gold {
            border-color: var(--accent-gold);
            color: var(--accent-gold);
        }
        
        .btn-outline-gold:hover {
            background-color: var(--accent-gold);
            color: white;
        }
        
        .dashboard-container {
            padding: 1.5rem;
            min-height: 100vh;
            background-color: #f8fafc;
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }
        }

        @media (max-width: 992px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            
            .admin-sidebar.active {
                transform: translateX(0);
            }
            
            .admin-content {
                margin-left: 0;
            }
            
            .admin-content.active {
                margin-left: 250px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        @include('backend.inc.sidebar')

        <!-- Main Content -->
        <div class="admin-content" id="adminContent">
            <!-- Top Navigation Bar -->
            @include('backend.inc.nav')

            

            <!-- Page Content -->
            <div class="container-fluid py-4">
                @yield('content')
            </div>
        </div>
    </div>
    

    @include('frontend.partials.toaster')

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('adminSidebar').classList.toggle('active');
            document.getElementById('adminContent').classList.toggle('active');
        });
    </script>
    
    
    
    @stack('scripts')
</body>
</html>