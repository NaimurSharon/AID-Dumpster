@extends('layouts.frontend')

@section('title', $page->meta_title ?? $page->title)
@section('description', $page->meta_description)
@section('keywords', $page->meta_keywords)


@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap" rel="stylesheet">

<!-- Background Section -->
<section class="legal-section" style="background: linear-gradient(135deg, #1a365d 0%, #2d3748 50%, #4a5568 100%);">
    <div class="legal-container">
        <div class="legal-header">
            <h1 class="legal-title">{{ strtoupper($page->title) }}</h1>
            @if($page->created_at)
                <p class="legal-date">Last Updated: {{ $page->updated_at->format('jS F Y') }}</p>
            @endif
        </div>
        
        <div class="legal-content">
            {!! $page->content !!}
        </div>
    </div>
</section>
    
<style>
    @font-face {
        font-family: 'TheSeasons';
        src: url('/public/fonts/Fontspring-DEMO-theseasons-reg.otf') format('opentype');
        font-weight: normal;
        font-style: normal;
    }
    
    @import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap');
    
    /* Background Section */
    .legal-section {
        min-height: 100vh;
        padding: 80px 0;
        background: linear-gradient(135deg, #1a365d 0%, #2d3748 50%, #4a5568 100%);
        position: relative;
    }
    
    .legal-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.1;
    }
    
    .legal-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 60px 20px;
        color: #ffffff;
        font-family: "Nunito Sans", sans-serif;
        position: relative;
        z-index: 1;
    }
    
    .legal-header {
        text-align: center;
        margin-bottom: 50px;
        padding-bottom: 30px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .legal-title {
        font-family: "TheSeasons", sans-serif;
        font-weight: 700;
        font-size: 3rem;
        margin-bottom: 15px;
        color: #ffffff;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        letter-spacing: 1px;
    }
    
    .legal-date {
        font-weight: 400;
        font-size: 1.1rem;
        margin-bottom: 0;
        color: #e2e8f0;
        opacity: 0.9;
    }
    
    .legal-content {
        font-family: inherit;
        background: rgba(255, 255, 255, 0.05);
        padding: 40px;
        border-radius: 15px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }
    
    /* Force all text elements to use Nunito Sans with proper colors */
    .legal-content h1,
    .legal-content h2,
    .legal-content h3,
    .legal-content h4,
    .legal-content h5,
    .legal-content h6 {
        font-family: "Nunito Sans", sans-serif !important;
        color: #ffffff !important;
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    
    .legal-content h1 {
        font-size: 2rem;
        border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        padding-bottom: 0.5rem;
    }
    
    .legal-content h2 {
        font-weight: 600;
        font-size: 1.5rem;
        margin: 35px 0 20px;
        color: #e2e8f0 !important;
    }
    
    .legal-content h3 {
        font-size: 1.3rem;
        color: #cbd5e0 !important;
    }
    
    .legal-content p {
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 20px;
        color: #e2e8f0 !important;
    }
    
    .legal-content ul,
    .legal-content ol {
        margin-bottom: 25px;
        padding-left: 25px;
    }
    
    .legal-content ul {
        list-style-type: none;
    }
    
    .legal-content ol {
        list-style-type: decimal;
        color: #e2e8f0;
    }
    
    .legal-content ul li,
    .legal-content ol li {
        margin-bottom: 12px;
        position: relative;
        padding-left: 25px;
        font-size: 1.1rem;
        line-height: 1.7;
        color: #e2e8f0 !important;
    }
    
    .legal-content ul li:before {
        content: "•";
        position: absolute;
        left: 0;
        font-size: 1.5rem;
        line-height: 1;
        color: #63b3ed;
        font-weight: bold;
    }
    
    .legal-content ol li {
        padding-left: 10px;
    }
    
    .legal-content strong,
    .legal-content b {
        color: #ffffff !important;
        font-weight: 700;
    }
    
    .legal-content em,
    .legal-content i {
        color: #cbd5e0 !important;
        font-style: italic;
    }
    
    .legal-content a {
        color: #63b3ed !important;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border-bottom: 1px solid transparent;
    }
    
    .legal-content a:hover {
        color: #90cdf4 !important;
        border-bottom-color: #90cdf4;
    }
    
    .legal-content blockquote {
        border-left: 4px solid #63b3ed;
        padding-left: 20px;
        margin: 25px 0;
        font-style: italic;
        color: #cbd5e0 !important;
        background: rgba(99, 179, 237, 0.1);
        padding: 20px;
        border-radius: 0 8px 8px 0;
    }
    
    .legal-content code {
        background: rgba(0, 0, 0, 0.3);
        padding: 2px 6px;
        border-radius: 4px;
        font-family: 'Courier New', monospace;
        color: #f7fafc !important;
        font-size: 0.9em;
    }
    
    .legal-content pre {
        background: rgba(0, 0, 0, 0.4);
        padding: 20px;
        border-radius: 8px;
        overflow-x: auto;
        margin: 25px 0;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .legal-content pre code {
        background: none;
        padding: 0;
        border-radius: 0;
        color: #f7fafc !important;
    }
    
    .legal-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 25px 0;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        overflow: hidden;
    }
    
    .legal-content table th,
    .legal-content table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        color: #e2e8f0 !important;
    }
    
    .legal-content table th {
        background: rgba(99, 179, 237, 0.2);
        color: #ffffff !important;
        font-weight: 600;
    }
    
    .legal-content table tr:hover {
        background: rgba(255, 255, 255, 0.05);
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .legal-section {
            padding: 60px 0;
        }
        
        .legal-container {
            padding: 40px 15px;
        }
        
        .legal-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
        }
        
        .legal-title {
            font-size: 2.2rem;
        }
        
        .legal-content {
            padding: 25px 20px;
        }
        
        .legal-content h1 {
            font-size: 1.7rem;
        }
        
        .legal-content h2 {
            font-size: 1.3rem;
        }
        
        .legal-content p,
        .legal-content ul li,
        .legal-content ol li {
            font-size: 1rem;
        }
        
        .legal-content ul,
        .legal-content ol {
            padding-left: 20px;
        }
        
        .legal-content ul li {
            padding-left: 20px;
        }
    }
    
    @media (max-width: 480px) {
        .legal-title {
            font-size: 1.8rem;
        }
        
        .legal-content {
            padding: 20px 15px;
        }
        
        .legal-content h1 {
            font-size: 1.5rem;
        }
        
        .legal-content h2 {
            font-size: 1.2rem;
        }
    }
</style>
@endsection