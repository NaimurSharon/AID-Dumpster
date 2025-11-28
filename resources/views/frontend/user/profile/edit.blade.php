@extends('frontend.layout.user-app')

@section('content')
<div class="dashboard-container container-fluid px-4 pt-4">
    <div class="row justify-content-center">
        <div class="col-lg-12 m-0 p-0 w-100">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Edit Profile</h4>
                        <span class="badge bg-primary">{{ ucfirst(auth()->user()->profile->user_type) }}</span>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.profile.update', auth()->id()) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Left Column - Account Info -->
                            <div class="col-md-6 pe-md-4">
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Account Information</h5>
                                    
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                               name="name" value="{{ old('name', $user->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                               name="email" value="{{ old('email', $user->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="password" class="form-label">New Password</label>
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                               name="password" autocomplete="new-password">
                                        <small class="text-muted">Leave blank to keep current password</small>
                                        @error('password')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="password-confirm" class="form-label">Confirm New Password</label>
                                        <input id="password-confirm" type="password" class="form-control" 
                                               name="password_confirmation" autocomplete="new-password">
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Personal Information</h5>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="first_name" class="form-label">First Name</label>
                                            <input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                                   name="first_name" value="{{ old('first_name', $profile->first_name) }}" required>
                                            @error('first_name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="last_name" class="form-label">Last Name</label>
                                            <input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                                   name="last_name" value="{{ old('last_name', $profile->last_name) }}" required>
                                            @error('last_name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" 
                                               name="phone" value="{{ old('phone', $profile->phone) }}">
                                        @error('phone')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address</label>
                                        <input id="address" type="text" class="form-control @error('address') is-invalid @enderror" 
                                               name="address" value="{{ old('address', $profile->address) }}">
                                        @error('address')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="city" class="form-label">City</label>
                                            <input id="city" type="text" class="form-control @error('city') is-invalid @enderror" 
                                                   name="city" value="{{ old('city', $profile->city) }}">
                                            @error('city')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="state" class="form-label">State</label>
                                            <input id="state" type="text" class="form-control @error('state') is-invalid @enderror" 
                                                   name="state" value="{{ old('state', $profile->state) }}">
                                            @error('state')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="zip_code" class="form-label">Zip Code</label>
                                            <input id="zip_code" type="text" class="form-control @error('zip_code') is-invalid @enderror" 
                                                   name="zip_code" value="{{ old('zip_code', $profile->zip_code) }}">
                                            @error('zip_code')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Right Column - Profile Picture and Contractor Info -->
                            <div class="col-md-6 ps-md-4 border-start">
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Profile Picture</h5>
                                    
                                    <div class="d-flex align-items-start">
                                        <div class="me-4">
                                            @if($profile->profile_picture)
                                                <img src="{{ $profile->profile_picture }}" 
                                                     alt="Profile Picture" 
                                                     class="rounded-circle border" 
                                                     style="width: 120px; height: 120px; object-fit: cover;">
                                            @else
                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 120px; height: 120px;">
                                                    <i class="bi bi-person fs-3 text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="mb-3">
                                                <label for="profile_picture" class="form-label">Upload New Photo</label>
                                                <input id="profile_picture" type="file" 
                                                       class="form-control @error('profile_picture') is-invalid @enderror" 
                                                       name="profile_picture" accept="image/*">
                                                @error('profile_picture')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            @if($profile->profile_picture)
                                                <div class="form-check">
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
                                
                                @if($profile->user_type === 'contractor' && $contractorProfile)
                                <div class="mb-4">
                                    <h5 class="mb-3 text-dark">Business Information</h5>
                                    
                                    <div class="mb-3">
                                        <label for="company_name" class="form-label">Company Name</label>
                                        <input id="company_name" type="text" class="form-control @error('company_name') is-invalid @enderror" 
                                               name="company_name" value="{{ old('company_name', $contractorProfile->company_name) }}" required>
                                        @error('company_name')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="business_license" class="form-label">Business License Number</label>
                                        <input id="business_license" type="text" class="form-control @error('business_license') is-invalid @enderror" 
                                               name="business_license" value="{{ old('business_license', $contractorProfile->business_license) }}">
                                        @error('business_license')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="years_experience" class="form-label">Years of Experience</label>
                                        <input id="years_experience" type="number" class="form-control @error('years_experience') is-invalid @enderror" 
                                               name="years_experience" value="{{ old('years_experience', $contractorProfile->years_experience) }}">
                                        @error('years_experience')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="website" class="form-label">Website</label>
                                        <input id="website" type="url" class="form-control @error('website') is-invalid @enderror" 
                                               name="website" value="{{ old('website', $contractorProfile->website) }}">
                                        @error('website')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="specialties" class="form-label">Specialties</label>
                                        <textarea id="specialties" class="form-control @error('specialties') is-invalid @enderror" 
                                                  name="specialties" rows="2">{{ old('specialties', $contractorProfile->specialties) }}</textarea>
                                        <small class="text-muted">Comma separated list (e.g., Plumbing, Electrical, Roofing)</small>
                                        @error('specialties')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="service_areas" class="form-label">Service Areas</label>
                                        <textarea id="service_areas" class="form-control @error('service_areas') is-invalid @enderror" 
                                                  name="service_areas" rows="2">{{ old('service_areas', $contractorProfile->service_areas) }}</textarea>
                                        <small class="text-muted">Comma separated list of areas you serve</small>
                                        @error('service_areas')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="about" class="form-label">About Your Business</label>
                                        <textarea id="about" class="form-control @error('about') is-invalid @enderror" 
                                                  name="about" rows="3">{{ old('about', $contractorProfile->about) }}</textarea>
                                        @error('about')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="insurance_info" class="form-label">Insurance Information</label>
                                        <textarea id="insurance_info" class="form-control @error('insurance_info') is-invalid @enderror" 
                                                  name="insurance_info" rows="2">{{ old('insurance_info', $contractorProfile->insurance_info) }}</textarea>
                                        @error('insurance_info')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <div class="mb-4">
                                        <h6 class="mb-3 text-dark">Company Logo</h6>
                                        
                                        <div class="d-flex align-items-start">
                                            <div class="me-4">
                                                @if($contractorProfile->logo)
                                                    <img src="{{ $contractorProfile->logo }}" 
                                                         alt="Company Logo" 
                                                         class="rounded border" 
                                                         style="width: 120px; height: 120px; object-fit: contain;">
                                                @else
                                                    <div class="rounded bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 120px; height: 120px;">
                                                        <i class="bi bi-building fs-3 text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="mb-3">
                                                    <label for="logo" class="form-label">Upload New Logo</label>
                                                    <input id="logo" type="file" 
                                                           class="form-control @error('logo') is-invalid @enderror" 
                                                           name="logo" accept="image/*">
                                                    @error('logo')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                @if($contractorProfile->logo)
                                                    <div class="form-check">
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
                                @endif
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary px-4">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preview image before upload
        document.getElementById('profile_picture')?.addEventListener('change', function(e) {
            previewImage(e.target, document.querySelector('.rounded-circle'));
        });
        
        document.getElementById('logo')?.addEventListener('change', function(e) {
            previewImage(e.target, document.querySelector('.rounded'));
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