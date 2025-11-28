<!-- FAQ Section -->

@php
    $faqs = App\Models\Faq::where('is_active', true)
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();
@endphp

<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Find answers to common questions about our roofing services</p>
        </div>
        <div class="faq-container">
            @foreach($faqs as $index => $faq)
            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h4>{{ $faq->question }}</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>{{ $faq->answer }}</p>
                </div>
            </div>
            @endforeach
            
            @if($faqs->isEmpty())
            <div class="text-center">
                <p>No FAQs available yet.</p>
            </div>
            @endif
        </div>
    </div>
</section>

@push('scripts')
<script>
    function toggleFAQ(element) {
        const faqItem = element.parentElement;
        faqItem.classList.toggle('active');
    }
    
    // Initialize first FAQ as open by default
    document.addEventListener('DOMContentLoaded', function() {
        const firstFaq = document.querySelector('.faq-item');
        if (firstFaq) {
            firstFaq.classList.add('active');
        }
    });
</script>
@endpush

<style>
    /* FAQ Section */
    .faq-container {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .faq-item {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        margin-bottom: 20px;
        overflow: hidden;
    }
    
    .faq-question {
        padding: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .faq-question:hover {
        background: var(--light);
    }
    
    .faq-question h4 {
        margin: 0;
        font-size: 1.2rem;
        color: var(--primary);
    }
    
    .faq-question i {
        transition: all 0.3s ease;
    }
    
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }
    
    .faq-answer {
        padding: 0 25px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .faq-item.active .faq-answer {
        padding: 0 25px 25px;
        max-height: 500px;
    }
    
    .faq-answer p {
        margin: 0;
        line-height: 1.7;
        color: var(--gray);
    }
</style>