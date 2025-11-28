@php
    $howWeWorks = \App\Models\HowWeWork::active()->ordered()->get();
@endphp

<section class="section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <h2>HOW WE WORK</h2>
            <p>A roofing project can be a significant undertaking that requires careful planning and execution, and understanding the key steps involved can help ensure a successful and durable outcome. Each phase is carefully executed to ensure your roof is done fast and flawlessly.</p>
        </div>

        <div class="process-steps">
            @foreach($howWeWorks as $step)
                <div class="process-step-card">
                    <div class="step-header">
                        <div class="step-icon">
                            <i class="{{ $step->icon }}"></i>
                        </div>
                    </div>
                    <h4>{{ $step->title }}</h4>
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
        margin-bottom: 25px;
    }
    
    .step-icon {
        width: 100px;
        height: 100px;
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