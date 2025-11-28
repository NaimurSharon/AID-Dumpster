@php
    // Get latest projects
    $projects = App\Models\Project::where('status', 'completed')
        ->where('is_featured', true)
        ->orderBy('order', 'asc') 
        ->get();
        
     $howWeWorks = \App\Models\HowWeWork::active()->ordered()->get();
@endphp

<section class="combined-section section-padding">
    <div class="combined-bg bg-image"></div>
    <div class="container content-wrapper">
        <!-- Projects Section -->
        <div class="section-title">
            <h2>LET'S HELP YOU WITH YOUR NEXT PROJECT</h2>
            <p>We make roofing stress-free with our expertise and commitment to quality</p>
        </div>
        <div class="row">
            @foreach($projects as $project)
                <div class="col-md-6">
                    <div class="service-box">
                        <a href="{{ route('projects.show', $project->slug) }}" class='text-decoration-none  text-white'>
                        <div class="service-img" style="background-image: url('{{ asset('public/storage/' . $project->featured_image) }}');">
                        </div>
                        <div class="service-content">
                            <h3>{{ $project->title }}</h3>
                        </div>
                        </a>
                    </div>
                </div>
            @endforeach
            <!--<div class="text-center mt-4">-->
            <!--    <a href="{{ route('projects.index') }}" class="btn btn-primary hero-btn">-->
            <!--        View Projects-->
            <!--    </a>-->
            <!--</div>-->
        </div>
        
        <!-- How We Work Section -->
        <div class="section-header text-center" style="margin: 80px 0 0 0;">
            <h2>HOW WE WORK</h2>
            <p class='text-dark'>A roofing project can be a significant undertaking that requires careful planning and execution, and understanding the key steps involved can help ensure a successful and durable outcome. Each phase is carefully executed to ensure your roof is done fast and flawlessly.</p>
        </div>

        <div class="process-steps">
            @foreach($howWeWorks as $step)
                <div class="process-step-card">
                    <div class="step-header">
                        <div class="step-icon">
                            <i class="{{ $step->icon }}"></i>
                        </div>
                    </div>
                    <h6>{{ $step->title }}</h6>
                    <p>{{ $step->description }}</p>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('cost-estimator') }}" class="btn btn-primary">GET A QUICK QUOTE</a>
        </div>
    </div>
</section>

<style>
    .combined-section {
        position: relative;
    }
    
    .combined-bg {
        position: absolute;
        top: 25%;
        left: 0;
        width: 100%;
        height: 75%;
    }

    .content-wrapper {
        position: relative;
        z-index: 2;
    }
    
    /* Service Boxes */
    .service-box {
        background-color: #1a365d!important;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        margin-bottom: 30px;
    }
    
    .service-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }
    
    .service-img {
        height: 200px;
        background-size: cover;
        background-position: center;
    }
    
    .service-content {
        padding: 0.5rem;
        text-align:center;
    }
    
    /* Process Steps */
    .process-steps {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        margin-top: 40px;
    }

    
    .process-step-card {
        padding: 0 30px;
        border-radius: var(--border-radius);
        text-align: center;
        transition: var(--transition);
        position: relative;
    }
    
    .step-header {
        display: flex;
        align-items: center;
    }
    
    .step-icon {
        width: 100px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3.5rem;
        color: var(--primary);
        margin: 0 auto;
    }
    
    .step-number {
        font-size: 3rem;
        font-weight: 800;
        color: var(--light-gray);
        line-height: 1;
    }
    
    .process-step-card h4 {
        font-size: 1.4rem;
        margin-bottom: 15px;
        color: var(--primary);
    }
    
    .process-step-card p {
        color: var(--gray);
        line-height: 1.7;
    }
    
    @media (max-width: 992px) {
        .process-steps {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 576px) {
        .process-steps {
            grid-template-columns: 1fr;
        }
    }
</style>