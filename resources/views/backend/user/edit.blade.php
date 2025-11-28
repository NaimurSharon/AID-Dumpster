@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Edit Profile</h4>
                        <span class="badge bg-light text-primary">{{ ucfirst($profile->user_type) }}</span>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.user.update', $user->id) }}" enctype="multipart/form-data" id="profile-form">

                        @csrf
                        @method('PUT')

                        <!-- Progress Steps -->
                        <div class="steps mb-4">
                            <div class="step-progress">
                                <div class="step-progress-bar" role="progressbar"></div>
                            </div>
                            <div class="steps-container">
                                <div class="step active" data-step="1">
                                    <div class="step-icon">1</div>
                                    <div class="step-label">Account</div>
                                </div>
                                <div class="step" data-step="2">
                                    <div class="step-icon">2</div>
                                    <div class="step-label">Personal</div>
                                </div>
                                @if($profile->user_type === 'contractor' && $contractorProfile)
                                <div class="step" data-step="3">
                                    <div class="step-icon">3</div>
                                    <div class="step-label">Business</div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Step 1: User Information -->
                        <div class="step-content active" data-step="1">
                            <h5 class="mb-3 text-primary">Account Information</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                               name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" placeholder="Full Name">
                                        <label for="name">Full Name</label>
                                        @error('name')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                               name="email" value="{{ old('email', $user->email) }}" required autocomplete="email" placeholder="Email Address">
                                        <label for="email">Email Address</label>
                                        @error('email')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                               name="password" autocomplete="new-password" placeholder="New Password">
                                        <label for="password">New Password (leave blank to keep current)</label>
                                        <small class="form-text text-muted">Minimum 8 characters</small>
                                        @error('password')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="password-confirm" type="password" class="form-control" 
                                               name="password_confirmation" autocomplete="new-password" placeholder="Confirm Password">
                                        <label for="password-confirm">Confirm New Password</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary" disabled>Previous</button>
                                <button type="button" class="btn btn-primary next-step">Next</button>
                            </div>
                        </div>

                        <!-- Step 2: Profile Information -->
                        <div class="step-content" data-step="2">
                            <h5 class="mb-3 text-primary">Personal Information</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                               name="first_name" value="{{ old('first_name', $profile->first_name) }}" required placeholder="First Name">
                                        <label for="first_name">First Name</label>
                                        @error('first_name')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                               name="last_name" value="{{ old('last_name', $profile->last_name) }}" required placeholder="Last Name">
                                        <label for="last_name">Last Name</label>
                                        @error('last_name')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" 
                                               name="phone" value="{{ old('phone', $profile->phone) }}" placeholder="Phone Number">
                                        <label for="phone">Phone Number</label>
                                        @error('phone')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="profile_picture" class="form-label">Profile Picture</label>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                @if($profile->profile_picture)
                                                    <img src="{{ $profile->profile_picture }}" 
                                                         alt="Current Profile Picture" 
                                                         class="rounded-circle border" 
                                                         style="width: 80px; height: 80px; object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 80px; height: 80px;">
                                                        <i class="bi bi-person fs-4 text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <input id="profile_picture" type="file" 
                                                       class="form-control @error('profile_picture') is-invalid @enderror" 
                                                       name="profile_picture" accept="image/*">
                                                @error('profile_picture')
                                                    <div class="invalid-feedback">
                                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                                    </div>
                                                @enderror
                                                @if($profile->profile_picture)
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="remove_profile_picture" id="remove_profile_picture">
                                                        <label class="form-check-label text-muted" for="remove_profile_picture">
                                                            Remove current photo
                                                        </label>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input id="address" type="text" class="form-control @error('address') is-invalid @enderror" 
                                               name="address" value="{{ old('address', $profile->address) }}" placeholder="Address">
                                        <label for="address">Address</label>
                                        @error('address')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input id="city" type="text" class="form-control @error('city') is-invalid @enderror" 
                                               name="city" value="{{ old('city', $profile->city) }}" placeholder="City">
                                        <label for="city">City</label>
                                        @error('city')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input id="state" type="text" class="form-control @error('state') is-invalid @enderror" 
                                               name="state" value="{{ old('state', $profile->state) }}" placeholder="State">
                                        <label for="state">State</label>
                                        @error('state')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <input id="zip_code" type="text" class="form-control @error('zip_code') is-invalid @enderror" 
                                               name="zip_code" value="{{ old('zip_code', $profile->zip_code) }}" placeholder="Zip Code">
                                        <label for="zip_code">Zip Code</label>
                                        @error('zip_code')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary prev-step">Previous</button>
                                @if($profile->user_type === 'contractor' && $contractorProfile)
                                    <button type="button" class="btn btn-primary next-step">Next</button>
                                @else
                                    <button type="submit" class="btn btn-success">Update Profile</button>
                                @endif
                            </div>
                        </div>

                        <!-- Step 3: Contractor Information -->
                        @if($profile->user_type === 'contractor' && $contractorProfile)
                        <div class="step-content" data-step="3">
                            <h5 class="mb-3 text-primary">Business Information</h5>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="company_name" type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                               name="company_name" value="{{ old('company_name', $contractorProfile->company_name) }}" required placeholder="Company Name">
                                        <label for="company_name">Company Name</label>
                                        @error('company_name')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="business_license" type="text" class="form-control @error('business_license') is-invalid @enderror" 
                                               name="business_license" value="{{ old('business_license', $contractorProfile->business_license) }}" placeholder="Business License">
                                        <label for="business_license">Business License Number</label>
                                        @error('business_license')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="years_experience" type="number" class="form-control @error('years_experience') is-invalid @enderror" 
                                               name="years_experience" value="{{ old('years_experience', $contractorProfile->years_experience) }}" placeholder="Years of Experience">
                                        <label for="years_experience">Years of Experience</label>
                                        @error('years_experience')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="logo" class="form-label">Company Logo</label>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                @if($contractorProfile->logo)
                                                    <img src="{{ $contractorProfile->logo }}" 
                                                         alt="Company Logo" 
                                                         class="rounded border" 
                                                         style="width: 80px; height: 80px; object-fit: contain;">
                                                @else
                                                    <div class="rounded bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 80px; height: 80px;">
                                                        <i class="bi bi-building fs-4 text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <input id="logo" type="file" 
                                                       class="form-control @error('logo') is-invalid @enderror" 
                                                       name="logo" accept="image/*">
                                                @error('logo')
                                                    <div class="invalid-feedback">
                                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                                    </div>
                                                @enderror
                                                @if($contractorProfile->logo)
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" 
                                                               name="remove_logo" id="remove_logo">
                                                        <label class="form-check-label text-muted" for="remove_logo">
                                                            Remove current logo
                                                        </label>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <textarea id="insurance_info" class="form-control @error('insurance_info') is-invalid @enderror" 
                                                  name="insurance_info" style="height: 100px" placeholder="Insurance Information">{{ old('insurance_info', $contractorProfile->insurance_info) }}</textarea>
                                        <label for="insurance_info">Insurance Information</label>
                                        @error('insurance_info')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="website" type="url" class="form-control @error('website') is-invalid @enderror" 
                                               name="website" value="{{ old('website', $contractorProfile->website) }}" placeholder="Website">
                                        <label for="website">Website</label>
                                        @error('website')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <textarea id="specialties" class="form-control @error('specialties') is-invalid @enderror" 
                                                  name="specialties" style="height: 100px" placeholder="Specialties">{{ old('specialties', $contractorProfile->specialties) }}</textarea>
                                        <label for="specialties">Specialties (comma separated)</label>
                                        <small class="text-muted">E.g., Plumbing, Electrical, Roofing</small>
                                        @error('specialties')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <textarea id="service_areas" class="form-control @error('service_areas') is-invalid @enderror" 
                                                  name="service_areas" style="height: 100px" placeholder="Service Areas">{{ old('service_areas', $contractorProfile->service_areas) }}</textarea>
                                        <label for="service_areas">Service Areas (comma separated)</label>
                                        <small class="text-muted">E.g., New York, Boston, Chicago</small>
                                        @error('service_areas')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea id="about" class="form-control @error('about') is-invalid @enderror" 
                                                  name="about" style="height: 120px" placeholder="About Your Business">{{ old('about', $contractorProfile->about) }}</textarea>
                                        <label for="about">About Your Business</label>
                                        <small class="text-muted">Tell potential clients about your company</small>
                                        @error('about')
                                            <div class="invalid-feedback">
                                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="button" class="btn btn-outline-secondary prev-step">Previous</button>
                                <button type="submit" class="btn btn-success">Update Profile</button>
                            </div>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .steps {
        position: relative;
        margin-bottom: 2rem;
    }
    
    .step-progress {
        height: 4px;
        background-color: #e9ecef;
        margin: 20px 0;
        position: relative;
    }
    
    .step-progress-bar {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 0;
        background-color: #0d6efd;
        transition: width 0.3s ease;
    }
    
    .steps-container {
        display: flex;
        justify-content: space-between;
        position: relative;
    }
    
    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 1;
    }
    
    .step-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .step-label {
        font-size: 0.875rem;
        color: #6c757d;
        text-align: center;
    }
    
    .step.active .step-icon {
        background-color: #0d6efd;
        color: white;
    }
    
    .step.active .step-label {
        color: #0d6efd;
        font-weight: 500;
    }
    
    .step-content {
        display: none;
    }
    
    .step-content.active {
        display: block;
        animation: fadeIn 0.5s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .form-floating label {
        transition: all 0.2s ease;
    }
    
    .form-control:focus ~ label, 
    .form-control:not(:placeholder-shown) ~ label {
        transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
        opacity: 0.8;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Step navigation
        const form = document.getElementById('profile-form');
        const steps = document.querySelectorAll('.step');
        const stepContents = document.querySelectorAll('.step-content');
        const progressBar = document.querySelector('.step-progress-bar');
        const nextButtons = document.querySelectorAll('.next-step');
        const prevButtons = document.querySelectorAll('.prev-step');
        
        let currentStep = 1;
        const totalSteps = steps.length;
        
        // Initialize progress
        updateProgress();
        
        // Next button click handler
        nextButtons.forEach(button => {
            button.addEventListener('click', function() {
                if (validateStep(currentStep)) {
                    currentStep++;
                    updateProgress();
                }
            });
        });
        
        // Previous button click handler
        prevButtons.forEach(button => {
            button.addEventListener('click', function() {
                currentStep--;
                updateProgress();
            });
        });
        
        function updateProgress() {
            // Update step indicators
            steps.forEach(step => {
                const stepNumber = parseInt(step.dataset.step);
                step.classList.toggle('active', stepNumber === currentStep);
            });
            
            // Update content sections
            stepContents.forEach(content => {
                const contentStep = parseInt(content.dataset.step);
                content.classList.toggle('active', contentStep === currentStep);
            });
            
            // Update progress bar
            const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
            progressBar.style.width = `${progressPercentage}%`;
        }
        
        function validateStep(step) {
            let isValid = true;
            const currentContent = document.querySelector(`.step-content[data-step="${step}"]`);
            
            // Check all required fields in current step
            const requiredFields = currentContent.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                }
            });
            
            // Additional validation can be added here
            
            return isValid;
        }
        
        // Real-time validation for fields
        form.addEventListener('input', function(e) {
            if (e.target.hasAttribute('required')) {
                if (e.target.value.trim()) {
                    e.target.classList.remove('is-invalid');
                } else {
                    e.target.classList.add('is-invalid');
                }
            }
        });
        
        // Preview image before upload
        document.getElementById('profile_picture')?.addEventListener('change', function(e) {
            previewImage(e.target, document.querySelector('.step-content[data-step="2"] .rounded-circle'));
        });
        
        document.getElementById('logo')?.addEventListener('change', function(e) {
            previewImage(e.target, document.querySelector('.step-content[data-step="3"] .rounded'));
        });
        
        function previewImage(input, imgElement) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgElement.src = e.target.result;
                    imgElement.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    });
</script>
@endpush