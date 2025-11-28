<!--Estimator -->
<section id="quote" class="section-padding estimator-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h2>{{ $homeData->estimator_title }}</h2>
                <p class="lead">{{ $homeData->estimator_subtitle }}</p>
                <p>Whether you need repairs, replacement, or a completely new roof, our cost estimator will help you understand the investment required for your specific project.</p>
                <div class="estimator-form">
                    <h4 class="mb-4">{{ $homeData->estimator_form_title }}</h4>
                    <form  action="{{ route('estimator-leads.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Zip Code</label>
                            <input type="text" name="zip_code" class="form-control" placeholder="Enter your zip code">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Roof Size</label>
                            <select name="roof_size" class="form-select">
                                <option value="" selected>Select approximate size</option>
                                <option value="Small (less than 1,000 sq ft)">Small (less than 1,000 sq ft)</option>
                                <option value="Medium (1,000 - 2,000 sq ft)">Medium (1,000 - 2,000 sq ft)</option>
                                <option value="Large (2,000 - 3,000 sq ft)">Large (2,000 - 3,000 sq ft)</option>
                                <option value="Extra Large (3,000+ sq ft)">Extra Large (3,000+ sq ft)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Roof Type</label>
                            <select name="roof_type" class="form-select">
                                <option value="" selected>Select roof type</option>
                                <option value="Asphalt Shingle">Asphalt Shingle</option>
                                <option value="Metal">Metal</option>
                                <option value="Tile">Tile</option>
                                <option value="Flat">Flat</option>
                                <option value="Not Sure">Not Sure</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Upload Photos (Optional)</label>
                            <input type="file" name="photos[]" class="form-control" multiple accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary text-white w-100">{{ $homeData->estimator_button_text }}</button>
                    </form>
                    <div id="formMessage" class="alert alert-success mt-3" style="display: none;"></div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="{{ asset('public/storage/' . $homeData->estimator_image) }}" alt="Roofing Professional" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    /* Cost Estimator Section - Matching the provided page */
    .estimator-section {
        background-color: #f8f9fa;
    }
    
    .estimator-form {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
    }
    
    .form-control, .form-select {
        padding: 15px;
        border-radius: 5px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #1a365d;
        box-shadow: 0 0 0 3px rgba(26, 54, 93, 0.1);
        outline: none;
    }
    
    .form-label {
        font-weight: 600;
        color: #212529;
        margin-bottom: 8px;
        display: block;
    }
    
    /* Section padding and titles */
    .section-padding {
        padding: 80px 0;
    }
    
    /* Alert styles */
    .alert-success {
        color: #0f5132;
        background-color: #d1e7dd;
        border-color: #badbcc;
    }
    
    .alert-danger {
        color: #842029;
        background-color: #f8d7da;
        border-color: #f5c2c7;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .section-padding {
            padding: 60px 0;
        }
        
        .estimator-form {
            padding: 20px;
        }
    }
</style>
@endpush

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('estimatorForm');
    const messageDiv = document.getElementById('formMessage');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;
        submitButton.textContent = 'Processing...';
        submitButton.disabled = true;
        
        try {
            const formData = new FormData(form);
            
            const response = await fetch('{{ route("estimator-leads.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                messageDiv.textContent = result.message;
                messageDiv.className = 'alert alert-success mt-3';
                messageDiv.style.display = 'block';
                form.reset();
            } else {
                throw new Error(result.message || 'Something went wrong');
            }
        } catch (error) {
            messageDiv.textContent = error.message || 'There was an error submitting your request. Please try again.';
            messageDiv.className = 'alert alert-danger mt-3';
            messageDiv.style.display = 'block';
        } finally {
            submitButton.textContent = originalText;
            submitButton.disabled = false;
            
            // Hide message after 5 seconds
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }
    });
});
</script>