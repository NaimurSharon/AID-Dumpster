<!--warranty-section -->
@php
    $homeData = App\Models\HomePage::first();

    $warranty_title = $homeData->warranty_title ?? [];
    $warranty_content    = $homeData->warranty_content ?? [];
    $warranty_badge_text     = $homeData->warranty_badge_text ?? [];
@endphp

<!-- Warranty Guarantee Section -->
<section class="section-padding warranty-section" style="background: linear-gradient(rgba(26, 54, 93, 0.9), rgba(26, 54, 93, 0.9)), url('{{ asset('public/storage/' . $homeData->warranty_background_image) }}') no-repeat top center/cover;">

    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="text-white">{{ $warranty_title }}</h2>
                <p class="text-white">{!! nl2br($warranty_content) !!}</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="warranty-badge">
                    {{ $warranty_badge_text }}
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Warranty Section */
    .warranty-section {
        background: linear-gradient(rgba(26, 54, 93, 0.9), rgba(26, 54, 93, 0.9)), url('{{ asset('public/storage/' . $homeData->warranty_background_image) }}') no-repeat center center/cover;
        padding: 100px 0;
        color: white;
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