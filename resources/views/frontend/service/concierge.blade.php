@extends('frontend.layout.app')

@section('title', 'Concierge Request |')

@section('content')

<div class="concierge-request-container">
    <div class="concierge-hero">
        <div class="container">
            <h1 class="theSeason">Custom Service Request</h1>
            <p class="nunito_sans">Tell us about your special requirements and we'll create a personalized service for you</p>
        </div>
    </div>

    <div class="concierge-form-wrapper">
        <div class="container">
            <div class="concierge-form-card">
                <form method="POST" action="{{ route('concierge.store') }}" class="concierge-request-form">
                    @csrf
                    
                    <div class="form-section">
                        <h2><i class="fas fa-user"></i> Your Information</h2>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="requestName" class="nunito_sans">Full Name*</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="name" id="requestName" class="nunito_sans" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="requestEmail" class="nunito_sans">Email*</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" name="email" id="requestEmail" class="nunito_sans" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="requestPhone" class="nunito_sans">Phone*</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" name="phone" id="requestPhone" class="nunito_sans" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="requestDate" class="nunito_sans">Preferred Date</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-calendar"></i>
                                    <input type="date" name="preferred_date" id="requestDate" class="nunito_sans" min="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!--<div class="form-section">-->
                    <!--    <h2><i class="fas fa-concierge-bell"></i> Service Details</h2>-->
                        
                        
                    <!--    <div class="form-row">-->
                    <!--        <div class="form-group">-->
                    <!--            <label for="guestCount" class="nunito_sans">Number of Guests</label>-->
                    <!--            <select name="guest_count" id="guestCount" class="nunito_sans">-->
                    <!--                @foreach(range(1, 50) as $i)-->
                    <!--                <option value="{{ $i }}" {{ $i === 1 ? 'selected' : '' }}>{{ $i }} {{ $i === 1 ? 'person' : 'people' }}</option>-->
                    <!--                @endforeach-->
                    <!--            </select>-->
                    <!--        </div>-->
                            
                    <!--        <div class="form-group">-->
                    <!--            <label for="budgetRange" class="nunito_sans">Budget Range</label>-->
                    <!--            <select name="budget_range" id="budgetRange" class="nunito_sans">-->
                    <!--                <option value="flexible">Flexible</option>-->
                    <!--                <option value="500-1000">$500 - $1,000</option>-->
                    <!--                <option value="1000-2500">$1,000 - $2,500</option>-->
                    <!--                <option value="2500-5000">$2,500 - $5,000</option>-->
                    <!--                <option value="5000+">$5,000+</option>-->
                    <!--            </select>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                    
                    <div class="form-section">
                        <h2><i class="fas fa-clipboard-list"></i> Service Requirements</h2>
                        
                        <div class="form-group">
                            <label for="specialRequests" class="nunito_sans">Detailed Requirements*</label>
                            <textarea name="requirements" id="specialRequests" rows="10" class="nunito_sans" required placeholder="Please describe in detail what you're looking for..."></textarea>
                            <small class="nunito_sans">Be as specific as possible about your needs and expectations</small>
                        </div>
                    </div>
                    
                    <div class="form-footer">
                        <div class="form-checkbox">
                            <input type="checkbox" id="agreeTerms" required>
                            <label for="agreeTerms" class="nunito_sans">I agree to the <a href="{{ route('page.show', 'terms-and-conditions') }}">terms</a> and <a href="{{ route('page.show', 'privacy-policy') }}">privacy policy</a></label>
                        </div>
                        
                        <button type="submit" class="submit-btn nunito_sans">
                            <i class="fas fa-paper-plane"></i> Submit Request
                        </button>
                        
                        <div class="response-time nunito_sans">
                            <i class="fas fa-clock"></i> We'll respond within 24 hours
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --dark-grey: #1a1a1a;
    --darker-grey: #121212;
    --cream-1: #d7ccbd;
    --cream-2: #e4ded4;
    --cream-3: #2a2a2a;
    --taupe: #b6a08a;
    --light-text: #f0f0f0;
    --medium-text: #cccccc;
}

@import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap');

@font-face {
    font-family: 'TheSeasons';
    src: url('/public/fonts/Fontspring-DEMO-theseasons-reg.otf') format('opentype');
    font-weight: normal;
    font-style: normal;
}

@font-face {
    font-family: 'TheSeasons';
    src: url('/public/fonts/Fontspring-DEMO-theseasons-it.otf') format('opentype');
    font-weight: normal;
    font-style: italic;
}

@font-face {
    font-family: 'TheSeasons';
    src: url('/public/fonts/Fontspring-DEMO-theseasons-lt.otf') format('opentype');
    font-weight: 300;
    font-style: normal;
}

@font-face {
    font-family: 'TheSeasons';
    src: url('/public/fonts/Fontspring-DEMO-theseasons-ltit.otf') format('opentype');
    font-weight: 300;
    font-style: italic;
}

@font-face {
    font-family: 'TheSeasons';
    src: url('/public/fonts/Fontspring-DEMO-theseasons-bd.otf') format('opentype');
    font-weight: bold;
    font-style: normal;
}

@font-face {
    font-family: 'TheSeasons';
    src: url('/public/fonts/Fontspring-DEMO-theseasons-bdit.otf') format('opentype');
    font-weight: bold;
    font-style: italic;
}

.theSeason {
    font-family: 'TheSeasons', sans-serif !important;
    color: var(--cream-1);
}

.nunito_sans {
    font-family: 'Nunito Sans', sans-serif !important;
    color: var(--light-text);
}

.concierge-request-container {
    font-family: 'Nunito Sans', sans-serif;
    background-color: var(--darker-grey);
    min-height: 100vh;
}

.concierge-hero {
    background-color: var(--dark-grey);
    padding: 100px 0;
    text-align: center;
    border-bottom: 1px solid var(--taupe);
}

.concierge-hero h1 {
    font-size: 2.8rem;
    margin-bottom: 20px;
    letter-spacing: 1px;
}

.concierge-hero p {
    font-size: 1.2rem;
    max-width: 700px;
    margin: 0 auto;
    color: var(--medium-text);
}

.concierge-form-wrapper {
    padding: 0 20px 80px;
}

.concierge-form-card {
    background: var(--dark-grey);
    border-radius: 8px;
    max-width: 900px;
    margin: -60px auto 0;
    overflow: hidden;
    border: 1px solid var(--cream-3);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.concierge-request-form {
    padding: 50px;
}

.form-section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 1px solid var(--cream-3);
}

.form-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.form-section h2 {
    font-size: 1.5rem;
    margin-bottom: 25px;
    color: var(--cream-1);
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'TheSeasons', sans-serif;
    letter-spacing: 0.5px;
}

.form-section h2 i {
    color: var(--taupe);
}

.form-row {
    display: flex;
    gap: 30px;
    margin-bottom: 20px;
}

.form-row:last-child {
    margin-bottom: 0;
}

.form-group {
    flex: 1;
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: var(--cream-1);
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--taupe);
}

.input-with-icon input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 14px 15px 14px 45px;
    border: 1px solid var(--cream-3);
    border-radius: 6px;
    font-family: 'Nunito Sans', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
    background-color: rgba(0, 0, 0, 0.2);
    color: var(--light-text);
}

.form-group select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23b6a08a' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 12px;
    background-color: rgba(0, 0, 0, 0.2);
}

.input-with-icon input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--taupe);
    box-shadow: 0 0 0 3px rgba(182, 160, 138, 0.2);
    background-color: rgba(0, 0, 0, 0.3);
}

.form-group textarea {
    min-height: 160px;
    padding: 15px;
    resize: vertical;
}

.form-group small {
    display: block;
    margin-top: 8px;
    font-size: 0.85rem;
    color: var(--medium-text);
}

.form-footer {
    margin-top: 50px;
    text-align: center;
}

.form-checkbox {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    gap: 10px;
}

.form-checkbox input {
    width: 18px;
    height: 18px;
    accent-color: var(--taupe);
}

.form-checkbox label {
    font-size: 0.95rem;
    color: var(--medium-text);
}

.form-checkbox a {
    color: var(--taupe);
    text-decoration: none;
    font-weight: 500;
}

.form-checkbox a:hover {
    text-decoration: underline;
}

.submit-btn {
    background: var(--taupe);
    color: var(--darker-grey);
    border: none;
    border-radius: 6px;
    padding: 16px 35px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    letter-spacing: 0.5px;
}

.submit-btn:hover {
    background: var(--cream-1);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(182, 160, 138, 0.4);
}

.response-time {
    font-size: 0.9rem;
    color: var(--medium-text);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.response-time i {
    color: var(--taupe);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .concierge-hero {
        padding: 120px 20px;
    }
    
    .concierge-hero h1 {
        font-size: 2.2rem;
    }
    
    .concierge-hero p {
        font-size: 1rem;
    }
    
    .concierge-request-form {
        padding: 30px;
    }
    
    .form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .form-section h2 {
        font-size: 1.3rem;
    }
    
    .submit-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize date picker with unavailable dates
    const unavailableDates = @json($unavailableDates ?? []);
    const dateInput = document.getElementById('requestDate');
    
    if (dateInput && typeof flatpickr !== 'undefined') {
        flatpickr(dateInput, {
            minDate: "today",
            disable: unavailableDates,
            dateFormat: "Y-m-d",
            static: true
        });
    }
});
</script>
@endpush

@endsection