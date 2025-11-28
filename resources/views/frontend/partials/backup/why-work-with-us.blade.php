<!--why-work-with-us -->

@php
    $homeData = App\Models\HomePage::first();

    $features = $homeData->features ?? [];
@endphp

<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <h2>WHY WORK WITH AID</h2>
            <p>Discover what sets us apart from other roofing contractors</p>
        </div>
        <div class="features-grid">
            @foreach($features as $index => $feature)
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="{{ $feature['icon'] }}"></i>
                </div>
                <h4>{{ $feature['title'] }}</h4>
                <p>{{ $feature['description'] }}</p>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="#quote" class="btn btn-primary">{{ $homeData->why_work_button_text }}</a>
        </div>
    </div>
</section>

<style>
    /* Features Grid */
    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }
    
    .feature-card {
        background: white;
        padding: 40px 30px;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        text-align: center;
        transition: all 0.3s ease;;
    }
    
    .feature-card:hover {
        transform: translateY(-10px);
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        background: var(--light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: var(--primary);
        margin: 0 auto 25px;
        transition: all 0.3s ease;;
    }
    
    .feature-card:hover .feature-icon {
        background: var(--primary);
        color: white;
    }
    
    .feature-card h4 {
        font-size: 1.4rem;
        margin-bottom: 15px;
        color: var(--primary);
    }
    
    .feature-card p {
        color: var(--gray);
        line-height: 1.7;
    }
    
    @media (max-width: 992px) {
        .features-grid {
            grid-template-columns: repeat(1fr, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .features-grid {
            grid-template-columns: 1fr;
        }
    }
</style>