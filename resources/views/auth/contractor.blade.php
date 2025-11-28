<!-- Contractor Registration Container -->
<div class="contractor-registration-container">
    <!-- Progress Steps -->
    <div class="registration-progress">
        <div class="progress-steps">
            <div class="step active" data-step="1">
                <div class="step-number">1</div>
                <div class="step-label">Basic Info</div>
            </div>
            <div class="step" data-step="2">
                <div class="step-number">2</div>
                <div class="step-label">Account Details</div>
            </div>
            <div class="step" data-step="3">
                <div class="step-number">3</div>
                <div class="step-label">Company Info</div>
            </div>
            <div class="step" data-step="4">
                <div class="step-number">4</div>
                <div class="step-label">Location</div>
            </div>
            <div class="step" data-step="5">
                <div class="step-number">5</div>
                <div class="step-label">Complete</div>
            </div>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="width: 20%;"></div>
        </div>
    </div>

    <!-- Registration Form -->
    <div class="registration-form-container">
        <form id="contractorRegistrationForm" action="{{ route('contractor.register') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Step 1: Basic Info -->
            <div class="form-step active" data-step="1">
                <div class="step-header">
                    <h2>Tell us about yourself</h2>
                    <p>This information helps us personalize your experience</p>
                </div>
                
                <div class="form-grid">
                    <!-- Profile Picture -->
                    <div class="form-group profile-picture-group">
                        <div class="profile-upload-container">
                            <div class="profile-preview" id="profilePreview">
                                <i class="fas fa-user"></i>
                            </div>
                            <input type="file" name="profile_picture" id="contractorProfilePicture" accept="image/*">
                            <label for="contractorProfilePicture" class="upload-label">
                                <i class="fas fa-camera"></i> Upload Photo
                            </label>
                        </div>
                        <div class="upload-note">JPEG, PNG, WEBP at least 300x300 pixels</div>
                    </div>
                    
                    <!-- Name Fields -->
                    <div class="form-group">
                        <label for="contractorFirstName">First Name*</label>
                        <input type="text" id="contractorFirstName" name="first_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contractorLastName">Last Name*</label>
                        <input type="text" id="contractorLastName" name="last_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contractorPhone">Phone Number*</label>
                        <input type="tel" id="contractorPhone" name="phone" required>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-next">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Step 2: Account Details -->
            <div class="form-step" data-step="2">
                <div class="step-header">
                    <h2>Create your account</h2>
                    <p>Set up your login credentials</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="contractorEmail">Email Address*</label>
                        <input type="email" id="contractorEmail" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contractorPassword">Password*</label>
                        <div class="password-container">
                            <input type="password" id="contractorPassword" name="password" required>
                            <button type="button" class="toggle-password" aria-label="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar">
                                <div class="strength-fill" data-strength="0"></div>
                            </div>
                            <div class="strength-text">Weak</div>
                        </div>
                        <div class="password-hints">
                            <p>Your password must contain:</p>
                            <ul>
                                <li class="hint-length">At least 8 characters</li>
                                <li class="hint-uppercase">1 uppercase letter</li>
                                <li class="hint-number">1 number</li>
                                <li class="hint-special">1 special character</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="contractorPasswordConfirmation">Confirm Password*</label>
                        <div class="password-container">
                            <input type="password" id="contractorPasswordConfirmation" name="password_confirmation" required>
                            <button type="button" class="toggle-password" aria-label="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn-next">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Step 3: Company Info -->
            <div class="form-step" data-step="3">
                <div class="step-header">
                    <h2>Company Information</h2>
                    <p>Tell us about your business</p>
                </div>
                
                <div class="form-grid">
                    <!-- Company Logo -->
                    <div class="form-group company-logo-group">
                        <div class="company-logo-upload-container">
                            <div class="company-logo-preview" id="companyLogoPreview">
                                <i class="fas fa-building"></i>
                            </div>
                            <input type="file" name="company_logo" id="companyLogo" accept="image/*">
                            <label for="companyLogo" class="upload-label">
                                <i class="fas fa-camera"></i> Upload Company Logo
                            </label>
                        </div>
                        <div class="upload-note">JPEG, PNG, WEBP at least 300x300 pixels</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="companyName">Company Name*</label>
                        <input type="text" id="companyName" name="company_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="businessLicense">Business License Number</label>
                        <input type="text" id="businessLicense" name="business_license">
                    </div>
                    
                    <div class="form-group">
                        <label for="yearsExperience">Years of Experience*</label>
                        <input type="number" id="yearsExperience" name="years_experience" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="specialties">Specialties*</label>
                        <textarea id="specialties" name="specialties" rows="3" required></textarea>
                        <small class="form-text">List your areas of expertise, separated by commas</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="serviceAreas">Service Areas*</label>
                        <textarea id="serviceAreas" name="service_areas" rows="3" required></textarea>
                        <small class="form-text">List the areas you serve, separated by commas</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="aboutCompany">About Your Company*</label>
                        <textarea id="aboutCompany" name="about" rows="5" required></textarea>
                        <small class="form-text">Minimum 50 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="companyWebsite">Website</label>
                        <input type="url" id="companyWebsite" name="website" placeholder="https://">
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn-next">Continue <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Step 4: Location -->
            <div class="form-step" data-step="4">
                <div class="step-header">
                    <h2>Business Location</h2>
                    <p>Where is your company based?</p>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="businessAddress">Street Address*</label>
                        <input type="text" id="businessAddress" name="address" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="businessCity">City*</label>
                        <input type="text" id="businessCity" name="city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="businessState">State/Province*</label>
                        <input type="text" id="businessState" name="state" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="businessZipCode">Zip/Postal Code*</label>
                        <input type="text" id="businessZipCode" name="zip_code" required>
                    </div>
                </div>
                
                <div class="form-group terms-group">
                    <div class="checkbox-container">
                        <input type="checkbox" id="contractorTermsCheck" name="terms" required>
                        <label for="contractorTermsCheck">
                            I agree to the <a href="{{route('terms.conditions')}}" target="_blank">Terms & Conditions</a> and 
                            <a href="{{route('privacy.policy')}}" target="_blank">Privacy Policy</a>
                        </label>
                    </div>
                </div>
                
                <div class="step-actions">
                    <button type="button" class="btn-prev"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="submit" class="btn-submit">Complete Registration</button>
                </div>
            </div>
            
            <!-- Step 5: Success (hidden initially) -->
            <div class="form-step success-step" data-step="5" style="display: none;">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="success-content">
                    <h2>Registration Complete!</h2>
                    <p>Your contractor account has been successfully created.</p>
                    <p>We've sent a confirmation email to <span class="user-email">user@example.com</span>.</p>
                    <p class="approval-notice">Your account is pending approval. We'll notify you once it's activated.</p>
                    <div class="success-actions">
                        <a href="{{ route('login') }}" class="btn-login">Go to Login</a>
                        <a href="{{ url('/') }}" class="btn-home">Return Home</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* Color Variables */
    @import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap');
    :root {
        --primary: #2d5f8b;
        --primary-light: #e8f0fe;
        --primary-dark: #1a4a72;
        --secondary: #37a000;
        --dark: #222;
        --gray: #6c757d;
        --light-gray: #f8f9fa;
        --white: #fff;
        --success: #28a745;
        --warning: #ffc107;
        --danger: #dc3545;
    }
    
    body{
        font-family: 'Nunito Sans', sans-serif;
    }
    
    /* Base Styles */
    .buyer-registration-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        font-family: 'Nunito Sans', sans-serif;
    }
    
    .registration-header {
        text-align: center;
        margin-bottom: 40px;
        font-family: 'Nunito Sans', sans-serif;
    }
    
    .registration-header h1 {
        font-size: 2.2rem;
        color: var(--primary);
        margin-bottom: 10px;
        font-weight: 700;
    }
    
    .registration-header p {
        font-size: 1.1rem;
        color: var(--gray);
    }
    
    /* Progress Steps */
    .registration-progress {
        margin-bottom: 50px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .progress-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-bottom: 15px;
    }
    
    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
        flex: 1;
    }
    
    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--light-gray);
        color: var(--gray);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        margin-bottom: 8px;
        border: 2px solid var(--light-gray);
        transition: all 0.3s ease;
    }
    
    .step-label {
        font-family: 'Nunito Sans', sans-serif;
        color: var(--gray);
        font-size: 0.9rem;
        text-align: center;
    }
    
    .step.active .step-number {
        background-color: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }
    
    .step.active .step-label {
        color: var(--primary);
        font-weight: 600;
    }
    
    .progress-bar {
        height: 4px;
        background-color: var(--light-gray);
        position: relative;
        z-index: 1;
        margin: 0 20px;
    }
    
    .progress-fill {
        height: 100%;
        background-color: var(--primary);
        transition: width 0.5s ease;
    }
    
    /* Form Styles */
    .registration-form-container {
        background-color: var(--white);
        border-radius: 10px;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
        padding: 40px;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .step-header {
        font-family: 'Nunito Sans', sans-serif;
        margin-bottom: 30px;
        text-align: center;
    }
    
    .step-header h2 {
        font-size: 1.8rem;
        color: var(--primary);
        margin-bottom: 10px;
    }
    
    .step-header p {
        color: var(--gray);
        font-size: 1rem;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .form-group {
        margin-bottom: 20px;
        font-family: 'Nunito Sans', sans-serif;
    }
    
    .form-group label {
    display: block;
    margin: 8px 0;
    font-weight: 600;
    }
    
    .form-group input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-group input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(45, 95, 139, 0.2);
        outline: none;
    }
    
    /* Profile Picture Upload */
    .profile-picture-group {
        grid-column: span 2;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .profile-upload-container {
        position: relative;
        margin-bottom: 15px;
    }
    
    .profile-preview {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background-color: var(--light-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin: 0 auto 15px;
        border: 3px solid var(--white);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .profile-preview i {
        font-size: 3rem;
        color: var(--gray);
    }
    
    .profile-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-upload-container input[type="file"] {
        display: none;
    }
    
    .upload-label {
        display: inline-block;
        padding: 8px 15px;
        background-color: var(--primary);
        border-radius: 30px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-align: center;
        font-family: 'Nunito Sans', sans-serif;
        color:white!important;
    }
    
    .upload-note {
        font-size: 0.85rem;
        color: var(--gray);
        text-align: center;
        margin-top: 10px;
    }
    
    /* Password Strength */
    .password-container {
        position: relative;
    }
    
    .password-container input {
        padding-right: 40px;
    }
    
    .toggle-password {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--gray);
        cursor: pointer;
    }
    
    .password-strength {
        margin-top: 8px;
    }
    
    .strength-bar {
        height: 4px;
        background-color: var(--light-gray);
        border-radius: 2px;
        overflow: hidden;
        margin-bottom: 5px;
    }
    
    .strength-fill {
        height: 100%;
        width: 0;
        transition: width 0.3s ease, background-color 0.3s ease;
    }
    
    .strength-text {
        font-size: 0.8rem;
        color: var(--gray);
    }
    
    .password-hints {
        margin-top: 15px;
        padding: 10px;
        background-color: var(--light-gray);
        border-radius: 6px;
    }
    
    .password-hints p {
        font-size: 0.9rem;
        margin-bottom: 8px;
        font-weight: 600;
    }
    
    .password-hints ul {
        list-style: none;
        padding-left: 0;
        margin: 0;
    }
    
    .password-hints li {
        font-size: 0.85rem;
        margin-bottom: 5px;
        position: relative;
        padding-left: 20px;
        color: var(--gray);
    }
    
    .password-hints li:before {
        content: "✗";
        position: absolute;
        left: 0;
        color: var(--danger);
    }
    
    .password-hints li.valid:before {
        content: "✓";
        color: var(--success);
    }
    
    /* Terms Checkbox */
    .terms-group {
        grid-column: span 2;
        margin-top: 20px;
    }
    
    .checkbox-container {
        display: flex;
        align-items: center;
    }
    
    .checkbox-container input {
        width: auto;
        margin-right: 10px;
    }
    
    .checkbox-container label {
        font-weight: normal;
        margin-bottom: 0;
    }
    
    .checkbox-container a {
        color: var(--primary);
        text-decoration: none;
    }
    
    .checkbox-container a:hover {
        text-decoration: underline;
    }
    
    /* Step Actions */
    .step-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 30px;
        grid-column: span 2;
    }
    
    .btn-prev, .btn-next, .btn-submit, .btn-login, .btn-home {
        padding: 12px 25px;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        font-size: 1rem;
    }
    
    .btn-prev {
        background-color: transparent;
        color: var(--primary);
        border: 1px solid var(--primary);
    }
    
    .btn-prev:hover {
        background-color: var(--primary-light);
    }
    
    .btn-next, .btn-submit {
        background-color: var(--primary);
        color: var(--white);
    }
    
    .btn-next:hover, .btn-submit:hover {
        background-color: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(45, 95, 139, 0.3);
    }
    
    /* Success Step */
    .success-step {
        text-align: center;
        padding: 40px 0;
    }
    
    .success-icon {
        font-size: 5rem;
        color: var(--success);
        margin-bottom: 20px;
    }
    
    .success-content h2 {
        font-size: 2rem;
        color: var(--primary);
        margin-bottom: 15px;
    }
    
    .success-content p {
        font-size: 1.1rem;
        color: var(--dark);
        margin-bottom: 10px;
    }
    
    .user-email {
        font-weight: 600;
        color: var(--primary);
    }
    
    .success-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 30px;
    }
    
    .btn-login {
        background-color: var(--primary);
        color: var(--white);
    }
    
    .btn-home {
        background-color: transparent;
        color: var(--primary);
        border: 1px solid var(--primary);
    }
    
    .btn-login:hover {
        background-color: var(--primary-dark);
    }
    
    .btn-home:hover {
        background-color: var(--primary-light);
    }
    
    /* Form Steps */
    .form-step {
        display: none;
    }
    
    .form-step.active {
        display: block;
    }
    
    .form-step {
        display: none;
        opacity: 0;
        transform: translateX(20px);
        transition: opacity 0.3s ease, transform 0.3s ease;
        position: absolute;
        width: calc(100% - 80px); /* Account for padding */
    }
    
    .form-step.active {
        display: block;
        opacity: 1;
        transform: translateX(0);
        position: relative;
    }
    
    /* Profile preview icon styling */
    .profile-preview i {
        font-size: 4rem;
        color: #a0a0a0;
    }
    
    /* Transition for the progress bar */
    .progress-fill {
        transition: width 0.5s cubic-bezier(0.65, 0, 0.35, 1);
    }
    
    /* Make sure the form container has relative positioning */
    .registration-form-container {
        position: relative;
        min-height: 500px; /* Ensure enough space for the form steps */
        overflow: hidden;
    }
    
    /* Add to your existing styles */
    .company-logo-group {
        grid-column: span 2;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .company-logo-upload-container {
        position: relative;
        margin-bottom: 15px;
    }
    
    .company-logo-preview {
        width: 200px;
        height: 200px;
        border-radius: 10px;
        background-color: var(--light-gray);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin: 0 auto 15px;
        border: 3px solid var(--white);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .company-logo-preview i {
        font-size: 3rem;
        color: var(--gray);
    }
    
    .company-logo-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    
    .approval-notice {
        color: var(--warning);
        font-weight: 600;
        margin-top: 15px;
        padding: 10px;
        background-color: rgba(255, 193, 7, 0.1);
        border-radius: 6px;
        display: inline-block;
    }
    
    /* Adjust form-grid for textareas */
    .form-grid textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s ease;
        min-height: 100px;
        resize: vertical;
    }
    
    .form-grid textarea:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(45, 95, 139, 0.2);
        outline: none;
    }
    
    .form-text {
        font-size: 0.85rem;
        color: var(--gray);
        display: block;
        margin-top: 5px;
    }
    /* Responsive Styles */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .profile-picture-group,
        .terms-group,
        .step-actions {
            grid-column: span 1;
        }
        
        .registration-form-container {
            padding: 25px;
        }
        
        .registration-header h1 {
            font-size: 1.8rem;
        }
        
        .step-header h2 {
            font-size: 1.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .progress-steps {
            flex-wrap: wrap;
        }
        
        .step {
            flex: 0 0 50%;
            margin-bottom: 15px;
        }
        
        .progress-bar {
            display: none;
        }
        
        .success-actions {
            flex-direction: column;
            gap: 10px;
        }
        
        .btn-prev, .btn-next, .btn-submit, .btn-login, .btn-home {
            width: 100%;
        }
    }
    
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form Steps Navigation
    const steps = document.querySelectorAll('.form-step');
    const progressSteps = document.querySelectorAll('.step');
    const progressFill = document.querySelector('.progress-fill');
    const nextButtons = document.querySelectorAll('.btn-next');
    const prevButtons = document.querySelectorAll('.btn-prev');
    const form = document.getElementById('contractorRegistrationForm');
    
    let currentStep = 1;
    const totalSteps = 5;
    
    // Initialize first step
    showStep(currentStep);
    
    // Next button click handler
    nextButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (validateStep(currentStep)) {
                currentStep++;
                updateProgress();
                showStep(currentStep);
            }
        });
    });
    
    // Previous button click handler
    prevButtons.forEach(button => {
        button.addEventListener('click', function() {
            currentStep--;
            updateProgress();
            showStep(currentStep);
        });
    });
    
    // Show specific step
    function showStep(step) {
        // Get current and next steps
        const currentActive = document.querySelector('.form-step.active');
        const nextStep = document.querySelector(`.form-step[data-step="${step}"]`);
        
        if (currentActive) {
            // Fade out current step
            currentActive.style.opacity = '0';
            currentActive.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                currentActive.classList.remove('active');
                
                // Show next step after a short delay
                nextStep.classList.add('active');
                nextStep.style.opacity = '0';
                nextStep.style.transform = 'translateX(20px)';
                
                // Force reflow to enable transition
                void nextStep.offsetWidth;
                
                nextStep.style.opacity = '1';
                nextStep.style.transform = 'translateX(0)';
                
                // Scroll to top of form
                document.querySelector('.registration-form-container').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 200);
        } else {
            // Initial state
            nextStep.classList.add('active');
            nextStep.style.opacity = '1';
            nextStep.style.transform = 'translateX(0)';
        }
    }
    
    // Update progress bar
    function updateProgress() {
        const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
        progressFill.style.width = `${progressPercentage}%`;
    }
    
    // Validate current step before proceeding
    function validateStep(step) {
        let isValid = true;
        const currentStepElement = document.querySelector(`.form-step[data-step="${step}"]`);
        const inputs = currentStepElement.querySelectorAll('input[required], textarea[required]');
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('error');
                isValid = false;
            } else {
                input.classList.remove('error');
            }
        });
        
        // Special validation for password match
        if (step === 2) {
            const password = document.getElementById('contractorPassword');
            const confirmPassword = document.getElementById('contractorPasswordConfirmation');
            
            if (password.value !== confirmPassword.value) {
                confirmPassword.classList.add('error');
                alert('Passwords do not match!');
                isValid = false;
            }
        }
        
        // Validate about field length
        if (step === 3) {
            const about = document.getElementById('aboutCompany');
            if (about.value.length < 50) {
                about.classList.add('error');
                alert('About section must be at least 50 characters');
                isValid = false;
            }
        }
        
        return isValid;
    }
    
    // Profile picture preview
    const profilePictureInput = document.getElementById('contractorProfilePicture');
    const profilePreview = document.getElementById('profilePreview');
    
    if (profilePictureInput && profilePreview) {
        profilePictureInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePreview.innerHTML = `<img src="${e.target.result}" alt="Profile Preview">`;
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Company logo preview
    const companyLogoInput = document.getElementById('companyLogo');
    const companyLogoPreview = document.getElementById('companyLogoPreview');
    
    if (companyLogoInput && companyLogoPreview) {
        companyLogoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    companyLogoPreview.innerHTML = `<img src="${e.target.result}" alt="Company Logo Preview">`;
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Password strength indicator
    const passwordInput = document.getElementById('contractorPassword');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const strength = checkPasswordStrength(this.value);
            updatePasswordStrength(strength);
            updatePasswordHints(this.value);
        });
    }
    
    // Toggle password visibility
    const toggleButtons = document.querySelectorAll('.toggle-password');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    });
    
    // Check password strength
    function checkPasswordStrength(password) {
        let strength = 0;
        
        // Length
        if (password.length >= 8) strength++;
        
        // Contains uppercase
        if (/[A-Z]/.test(password)) strength++;
        
        // Contains number
        if (/[0-9]/.test(password)) strength++;
        
        // Contains special char
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        return strength;
    }
    
    // Update password strength UI
    function updatePasswordStrength(strength) {
        const strengthBar = document.querySelector('.strength-fill');
        const strengthText = document.querySelector('.strength-text');
        
        let width = 0;
        let color = '';
        let text = '';
        
        switch(strength) {
            case 0:
                width = 20;
                color = '#ff4d4d';
                text = 'Very Weak';
                break;
            case 1:
                width = 40;
                color = '#ff9933';
                text = 'Weak';
                break;
            case 2:
                width = 60;
                color = '#ffcc00';
                text = 'Moderate';
                break;
            case 3:
                width = 80;
                color = '#99cc33';
                text = 'Strong';
                break;
            case 4:
                width = 100;
                color = '#37a000';
                text = 'Very Strong';
                break;
        }
        
        strengthBar.style.width = `${width}%`;
        strengthBar.style.backgroundColor = color;
        strengthText.textContent = text;
        strengthText.style.color = color;
    }
    
    // Update password hints
    function updatePasswordHints(password) {
        const hints = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[^A-Za-z0-9]/.test(password)
        };
        
        for (const [key, value] of Object.entries(hints)) {
            const hintElement = document.querySelector(`.hint-${key}`);
            if (hintElement) {
                hintElement.classList.toggle('valid', value);
            }
        }
    }
    
    // Form submission handler
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validate all steps before submitting
            let isValid = true;
            for (let i = 1; i <= 4; i++) {
                if (!validateStep(i)) {
                    isValid = false;
                    break;
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                // Find the first invalid step and show it
                for (let i = 1; i <= 4; i++) {
                    const stepElement = document.querySelector(`.form-step[data-step="${i}"]`);
                    const inputs = stepElement.querySelectorAll('input[required], textarea[required]');
                    
                    for (const input of inputs) {
                        if (!input.value.trim()) {
                            currentStep = i;
                            updateProgress();
                            showStep(currentStep);
                            input.focus();
                            return;
                        }
                    }
                }
            }
        });
    }

    // Show success message if registration was successful
    @if(session('success'))
        currentStep = 5;
        updateProgress();
        showStep(currentStep);
        document.querySelector('.user-email').textContent = '{{ session("registered_email") }}';
    @endif
});
</script>