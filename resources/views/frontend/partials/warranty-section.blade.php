<!--warranty-section -->
@php
    $homeData = App\Models\HomePage::first();

    $warranty_title = $homeData->warranty_title ?? [];
    $warranty_content    = $homeData->warranty_content ?? [];
    $warranty_badge_text     = $homeData->warranty_badge_text ?? [];
@endphp

<!-- Warranty Guarantee Section -->
<section class="section-padding warranty-section">

    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="text-dark">{{ $warranty_title }}</h2>
                <p class="text-dark">{!! nl2br($warranty_content) !!}</p>
            </div>
            <div class="col-md-4 text-center">
                <img src="{{ asset('public/storage/uploads/warranty.webp') }}" 
                             class="img-fluid" 
                             style=" width: auto;">
            </div>
        </div>
    </div>
</section>

<style>
    /* Warranty Section */
    .warranty-section {
        padding: 100px 0;
        color: black;
    }
    
    .warranty-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .warranty-text {
        flex: 1;
        padding-right: 50px;
    }
    
    .warranty-text h2 {
        font-size: 2.5rem;
        margin-bottom: 20px;
    }
    
    .warranty-text p {
        font-size: 1.1rem;
        line-height: 1.8;
        opacity: 0.9;
    }
    
    .warranty-badge-container {
        flex-shrink: 0;
    }
    
    .warranty-badge {
        background: var(--secondary);
        color: var(--primary);
        width: 200px;
        height: 200px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 auto;
        box-shadow: 0 0 0 10px rgba(233, 185, 73, 0.3);
    }
    
    @media (max-width: 992px) {
        .warranty-content {
            flex-direction: column;
            text-align: center;
        }
    }
    
    @media (max-width: 576px) {
        .warranty-badge {
            width: 150px;
            height: 150px;
            font-size: 1.2rem;
        }
    }
</style>