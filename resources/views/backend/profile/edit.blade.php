@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')
<div class="profile-settings-container">
    <!-- Profile Information Section -->
    <div class="luxury-card profile-section">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-user-circle me-2 text-taupe"></i>Profile Information
            </h4>
            <div class="badge bg-taupe-10 text-taupe">
                <i class="fas fa-info-circle me-1"></i> Required fields are marked with *
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-form">
                @csrf
                @method('POST')
                
                <div class="row align-items-center">
                    <!-- Profile Picture Column -->
                    <div class="col-lg-3 text-center">
                        <div class="profile-picture-container mb-4">
                            @if(auth()->user()->avatar_original)
                                <img src="{{ uploaded_asset(auth()->user()->avatar_original) }}" 
                                     class="profile-avatar"
                                     onerror="this.onerror=null;this.src='{{ static_asset('assets/img/avatar-place.png') }}';">
                            @else
                                <div class="avatar-placeholder">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <!--<label class="avatar-upload-btn btn btn-taupe-outline mt-3">-->
                            <!--    <i class="fas fa-camera me-2"></i> Change Photo-->
                            <!--    <input type="file" name="avatar" class="d-none" accept="image/*">-->
                            <!--</label>-->
                            <!--<div class="avatar-hint text-muted small mt-2">-->
                            <!--    JPG, PNG up to 2MB-->
                            <!--</div>-->
                        </div>
                    </div>
                    
                    <!-- Profile Info Column -->
                    <div class="col-lg-9">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="name" id="name" class="form-control" 
                                           value="{{ old('name', auth()->user()->name) }}" required>
                                    <label for="name">Full Name *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" 
                                           value="{{ auth()->user()->email }}" readonly>
                                    <label for="email">Email Address *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="tel" name="phone" id="phone" class="form-control" 
                                           value="{{ old('phone', auth()->user()->phone) }}">
                                    <label for="phone">Phone Number</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" name="address" id="address" class="form-control" 
                                           value="{{ old('address', auth()->user()->address) }}">
                                    <label for="address">Address</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-taupe">
                                <i class="fas fa-save me-2"></i> Update Profile
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Change Password Section -->
    <div class="luxury-card password-section mt-4">
        <div class="card-header">
            <h4 class="mb-0">
                <i class="fas fa-lock me-2 text-taupe"></i>Change Password
            </h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.profile.password') }}" method="POST" class="password-form">
                @csrf
                @method('POST')
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="password" name="current_password" id="current_password" 
                                   class="form-control" required>
                            <label for="current_password">Current Password *</label>
                            <div class="password-toggle">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="password" name="new_password" id="new_password" 
                                   class="form-control" required>
                            <label for="new_password">New Password *</label>
                            <div class="password-toggle">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                        <div class="password-strength mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <small class="text-muted">Password strength</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-floating">
                            <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                                   class="form-control" required>
                            <label for="new_password_confirmation">Confirm Password *</label>
                            <div class="password-toggle">
                                <i class="fas fa-eye"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="password-requirements mt-3">
                    <h6 class="text-taupe">Password Requirements:</h6>
                    <ul class="list-unstyled">
                        <li class="requirement-item" data-requirement="length">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>At least 8 characters</span>
                        </li>
                        <li class="requirement-item" data-requirement="uppercase">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>At least 1 uppercase letter</span>
                        </li>
                        <li class="requirement-item" data-requirement="number">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>At least 1 number</span>
                        </li>
                        <li class="requirement-item" data-requirement="special">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>At least 1 special character</span>
                        </li>
                    </ul>
                </div>
                
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-taupe">
                        <i class="fas fa-key me-2"></i> Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --dark-grey: #323232;
    --cream-1: #d7ccbd;
    --cream-2: #e4ded4;
    --cream-3: #e8e5de;
    --taupe: #b6a08a;
    --pure-white: #FFFFFF;
}
.profile-settings-container {
    padding: 1.5rem;
}

.luxury-card {
    background-color: var(--pure-white);
    border-radius: 10px;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
    border: none;
    overflow: hidden;
}

.card-header {
    background-color: var(--pure-white);
    border-bottom: 1px solid var(--cream-2);
    padding: 1.25rem 1.5rem;
}

.card-header h4 {
    font-weight: 600;
    color: var(--dark-grey);
}

.card-body {
    padding: 1.5rem;
}

.profile-picture-container {
    position: relative;
    padding: 1rem;
}

.profile-avatar {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--cream-2);
    transition: all 0.3s ease;
}

.avatar-placeholder {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background-color: var(--taupe);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    font-weight: bold;
    margin: 0 auto;
    border: 3px solid var(--cream-2);
}

.avatar-upload-btn {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.avatar-hint {
    font-size: 0.8rem;
}

.form-floating {
    position: relative;
}

.form-floating .form-control {
    height: calc(3rem + 2px);
    padding: 1rem 1rem;
}

.form-floating label {
    color: var(--dark-grey);
    opacity: 0.8;
    padding: 1rem 1rem;
}

.password-toggle {
    position: absolute;
    top: 50%;
    right: 15px;
    transform: translateY(-50%);
    cursor: pointer;
    color: var(--taupe);
}

.password-strength .progress {
    background-color: var(--cream-2);
}

.password-strength .progress-bar {
    background-color: var(--taupe);
    transition: width 0.3s ease;
}

.password-requirements {
    background-color: var(--cream-2);
    padding: 1rem;
    border-radius: 8px;
}

.password-requirements h6 {
    font-weight: 600;
    margin-bottom: 0.75rem;
}

.requirement-item {
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
}

.requirement-item.unmet {
    color: var(--dark-grey);
}

.requirement-item.unmet i {
    color: var(--cream-1) !important;
}

.btn-taupe {
    background-color: var(--taupe);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-taupe:hover {
    background-color: #9c8a75;
    color: white;
}

.btn-taupe-outline {
    border: 1px solid var(--taupe);
    color: var(--taupe);
    padding: 0.5rem 1rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-taupe-outline:hover {
    background-color: var(--taupe);
    color: white;
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .profile-picture-container {
        margin-bottom: 2rem;
    }
    
    .profile-avatar, .avatar-placeholder {
        width: 120px;
        height: 120px;
    }
}

@media (max-width: 768px) {
    .card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .card-header .badge {
        margin-top: 0.5rem;
    }
    
    .password-section .col-md-4 {
        margin-bottom: 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Preview avatar image before upload
    const avatarInput = document.querySelector('input[name="avatar"]');
    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const avatarImg = document.querySelector('.profile-avatar');
                    if (avatarImg) {
                        avatarImg.src = event.target.result;
                    } else {
                        const placeholder = document.querySelector('.avatar-placeholder');
                        if (placeholder) {
                            placeholder.innerHTML = `<img src="${event.target.result}" class="profile-avatar">`;
                        }
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Password toggle visibility
    const passwordToggles = document.querySelectorAll('.password-toggle');
    passwordToggles.forEach(toggle => {
        toggle.addEventListener('click', function() {
            const input = this.closest('.form-floating').querySelector('input');
            if (input.type === 'password') {
                input.type = 'text';
                this.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                this.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });
    });
    
    // Password strength indicator
    const newPasswordInput = document.getElementById('new_password');
    if (newPasswordInput) {
        newPasswordInput.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.querySelector('.password-strength .progress-bar');
            const requirementItems = document.querySelectorAll('.requirement-item');
            
            // Reset all requirements
            requirementItems.forEach(item => {
                const icon = item.querySelector('i');
                icon.className = 'fas fa-check-circle text-success me-2';
            });
            
            let strength = 0;
            let totalRequirements = 0;
            let metRequirements = 0;
            
            // Check length requirement (8+ characters)
            if (password.length >= 8) {
                strength += 25;
                metRequirements++;
                document.querySelector('.requirement-item[data-requirement="length"] i')
                    .className = 'fas fa-check-circle text-success me-2';
            } else {
                document.querySelector('.requirement-item[data-requirement="length"] i')
                    .className = 'fas fa-times-circle text-danger me-2';
            }
            totalRequirements++;
            
            // Check uppercase requirement
            if (/[A-Z]/.test(password)) {
                strength += 25;
                metRequirements++;
                document.querySelector('.requirement-item[data-requirement="uppercase"] i')
                    .className = 'fas fa-check-circle text-success me-2';
            } else {
                document.querySelector('.requirement-item[data-requirement="uppercase"] i')
                    .className = 'fas fa-times-circle text-danger me-2';
            }
            totalRequirements++;
            
            // Check number requirement
            if (/\d/.test(password)) {
                strength += 25;
                metRequirements++;
                document.querySelector('.requirement-item[data-requirement="number"] i')
                    .className = 'fas fa-check-circle text-success me-2';
            } else {
                document.querySelector('.requirement-item[data-requirement="number"] i')
                    .className = 'fas fa-times-circle text-danger me-2';
            }
            totalRequirements++;
            
            // Check special character requirement
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
                strength += 25;
                metRequirements++;
                document.querySelector('.requirement-item[data-requirement="special"] i')
                    .className = 'fas fa-check-circle text-success me-2';
            } else {
                document.querySelector('.requirement-item[data-requirement="special"] i')
                    .className = 'fas fa-times-circle text-danger me-2';
            }
            totalRequirements++;
            
            // Update strength bar
            if (strengthBar) {
                strengthBar.style.width = strength + '%';
                
                // Change color based on strength
                if (strength < 50) {
                    strengthBar.style.backgroundColor = '#dc3545'; // Red
                } else if (strength < 75) {
                    strengthBar.style.backgroundColor = '#fd7e14'; // Orange
                } else {
                    strengthBar.style.backgroundColor = '#28a745'; // Green
                }
            }
        });
    }
});
</script>
@endpush