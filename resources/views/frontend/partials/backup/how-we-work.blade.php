<!--How we work -->

<section class="section-padding bg-light">
    <div class="container">
        <div class="section-header">
            <h2>HOW WE WORK</h2>
            <p>A roofing project can be a significant undertaking that requires careful planning and execution, and understanding the key steps involved can help ensure a successful and durable outcome. Each phase is carefully executed to ensure your roof is done fast and flawlessly.</p>
        </div>
        <div class="process-steps">
            @foreach($howWeWork as $index => $item)
            <div class="process-step-card">
                <div class="step-header">
                    <div class="step-icon">
                        <i class="{{ $item['icon'] }}"></i>
                    </div>
                    <div class="step-number">0{{ $index + 1 }}</div>
                </div>
                <h4>{{ $item['title'] }}</h4>
                <p>{{ $item['description'] }}</p>
            </div>
            @endforeach
            
            @if(empty($howWeWork))
            <div class="col-12 text-center">
                <p>No process information available yet.</p>
            </div>
            @endif
        </div>
    </div>
</section>

@push('styles')

<style>

/* Process Steps */
    .process-steps {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }
    
    .process-step-card {
        background: white;
        padding: 40px 30px;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        text-align: center;
        transition: var(--transition);
        position: relative;
    }
    
    .process-step-card:hover {
        transform: translateY(-10px);
    }
    
    .step-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    
    .step-icon {
        width: 70px;
        height: 70px;
        background: var(--light);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--primary);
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
            grid-template-columns: repeat(1fr, 1fr);
        }
    }
</style>