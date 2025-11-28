<div class="luxury-auth-container">
    <div class="luxury-auth-card">
        <!-- Logo -->
        <div class="luxury-auth-header">
            <a href="{{route('home')}}" class="luxury-logo">
                <span>{{ setting('app_name') }}</span>
                <div class="luxury-logo-underline"></div>
            </a>
            <p class="luxury-auth-subtitle">Join our exclusive community</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="luxury-auth-form">
            @csrf

            <!-- Name -->
            <div class="luxury-form-group">
                <label for="name" class="luxury-input-label">Full Name</label>
                <div class="luxury-input-container">
                    <i class="fas fa-user luxury-input-icon"></i>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" 
                            class="luxury-text-input" required autofocus autocomplete="name"
                            placeholder="John Doe">
                </div>
                <x-input-error :messages="$errors->get('name')" class="luxury-input-error" />
            </div>

            <!-- Email -->
            <div class="luxury-form-group">
                <label for="email" class="luxury-input-label">Email Address</label>
                <div class="luxury-input-container">
                    <i class="fas fa-envelope luxury-input-icon"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" 
                            class="luxury-text-input" required autocomplete="username"
                            placeholder="your@email.com">
                </div>
                <x-input-error :messages="$errors->get('email')" class="luxury-input-error" />
            </div>

            <!-- Password -->
            <div class="luxury-form-group">
                <label for="password" class="luxury-input-label">Password</label>
                <div class="luxury-input-container">
                    <i class="fas fa-lock luxury-input-icon"></i>
                    <input id="password" type="password" name="password" 
                            class="luxury-text-input" required autocomplete="new-password"
                            placeholder="••••••••">
                    <button type="button" class="luxury-password-toggle">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="luxury-input-error" />
            </div>

            <!-- Confirm Password -->
            <div class="luxury-form-group">
                <label for="password_confirmation" class="luxury-input-label">Confirm Password</label>
                <div class="luxury-input-container">
                    <i class="fas fa-lock luxury-input-icon"></i>
                    <input id="password_confirmation" type="password" name="password_confirmation" 
                            class="luxury-text-input" required autocomplete="new-password"
                            placeholder="••••••••">
                    <button type="button" class="luxury-password-toggle">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="luxury-input-error" />
            </div>

            <!-- Terms Agreement -->
            <div class="luxury-form-group">
                <label class="luxury-checkbox-container">
                    <input type="checkbox" name="terms" id="terms" class="luxury-checkbox" required>
                    <span class="luxury-checkbox-label">I agree to the <a href="{{route('terms.conditions')}}" target='_blank' class="luxury-terms-link">Terms of Service</a> and <a href="{{route('privacy.policy')}}" target='_blank' class="luxury-terms-link">Privacy Policy</a></span>
                    <span class="luxury-checkmark"></span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="luxury-auth-button">
                <span>Create Account</span>
                <i class="fas fa-arrow-right luxury-button-icon"></i>
            </button>

            <!-- Divider -->
            <div class="luxury-divider">
                <span class="luxury-divider-text">or</span>
            </div>

            <!-- Login Link -->
            <p class="luxury-auth-footer">
                Already have an account? 
                <a href="{{ route('login') }}" class="luxury-auth-link">Sign in</a>
            </p>
        </form>
    </div>
</div>

<style>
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
}

body{
    margin:0;
}

.luxury-auth-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-light);
    padding: 2rem;
}

.luxury-auth-card {
    background: var(--white);
    border-radius: 12px;
    padding: 3rem;
    width: 100%;
    max-width: 500px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
    border: 1px solid var(--primary);
}

.luxury-auth-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.luxury-logo {
    font-family: 'Nunito Sans', serif;
    font-weight: 700;
    font-size: 2rem;
    text-decoration: none;
    color: var(--primary);
    position: relative;
    display: inline-block;
    margin-bottom: 0.5rem;
}

.luxury-logo-underline {
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--primary);
    transform: scaleX(0.8);
    transform-origin: center;
}

.luxury-auth-subtitle {
    font-family: 'Nunito Sans', serif;
    font-weight: 400;
    font-size: 1.1rem;
    color: var(--gray);
    margin-top: 0.5rem;
}

.luxury-form-group {
    margin-bottom: 1.5rem;
}

.luxury-input-label {
    display: block;
    font-family: 'Nunito Sans', serif;
    font-weight: 500;
    font-size: 1rem;
    color: var(--dark);
    margin-bottom: 0.5rem;
}

.luxury-input-container {
    position: relative;
    display: flex;
    align-items: center;
}

.luxury-input-icon {
    position: absolute;
    left: 15px;
    color: var(--primary);
    font-size: 1rem;
}

.luxury-text-input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    background: var(--light-gray);
    border: 1px solid var(--gray);
    border-radius: 6px;
    color: var(--dark);
    font-family: 'Nunito Sans', serif;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.luxury-text-input::placeholder {
    color: var(--gray);
}

.luxury-text-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 2px rgba(45, 95, 139, 0.3);
    background: var(--white);
    outline: none;
}

.luxury-password-toggle {
    position: absolute;
    right: 15px;
    background: transparent;
    border: none;
    color: var(--primary);
    cursor: pointer;
    font-size: 1rem;
    transition: color 0.3s ease;
}

.luxury-password-toggle:hover {
    color: var(--primary-dark);
}

.luxury-input-error {
    font-family: 'Nunito Sans', serif;
    font-size: 0.9rem;
    color: #ff6b6b;
    margin-top: 0.5rem;
}

.luxury-checkbox-container {
    display: block;
    position: relative;
    padding-left: 30px;
    cursor: pointer;
    font-family: 'Nunito Sans', serif;
    font-size: 0.95rem;
    color: var(--gray);
    user-select: none;
}

.luxury-checkbox {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
}

.luxury-checkmark {
    position: absolute;
    top: 0;
    left: 0;
    height: 20px;
    width: 20px;
    background: var(--light-gray);
    border: 1px solid var(--gray);
    border-radius: 4px;
    transition: all 0.3s ease;
}

.luxury-checkbox-container:hover .luxury-checkbox ~ .luxury-checkmark {
    border-color: var(--primary);
}

.luxury-checkbox:checked ~ .luxury-checkmark {
    background: var(--primary);
    border-color: var(--primary);
}

.luxury-checkmark:after {
    content: "";
    position: absolute;
    display: none;
}

.luxury-checkbox:checked ~ .luxury-checkmark:after {
    display: block;
}

.luxury-checkbox-container .luxury-checkmark:after {
    left: 7px;
    top: 3px;
    width: 5px;
    height: 10px;
    border: solid var(--white);
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

.luxury-auth-button {
    width: 100%;
    padding: 15px;
    background: var(--primary);
    color: var(--white);
    border: none;
    border-radius: 6px;
    font-family: 'Nunito Sans', serif;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: all 0.3s ease;
    margin: 1.5rem 0;
}

.luxury-auth-button:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(45, 95, 139, 0.3);
}

.luxury-button-icon {
    transition: transform 0.3s ease;
}

.luxury-auth-button:hover .luxury-button-icon {
    transform: translateX(3px);
}

.luxury-divider {
    display: flex;
    align-items: center;
    margin: 1.5rem 0;
}

.luxury-divider:before,
.luxury-divider:after {
    content: "";
    flex: 1;
    border-bottom: 1px solid var(--gray);
}

.luxury-divider-text {
    padding: 0 1rem;
    font-family: 'Nunito Sans', serif;
    font-size: 0.9rem;
    color: var(--gray);
}

.luxury-auth-footer {
    text-align: center;
    font-family: 'Nunito Sans', serif;
    font-size: 0.95rem;
    color: var(--gray);
    margin-top: 1.5rem;
}

.luxury-auth-link {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.luxury-auth-link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

.luxury-terms-link {
    color: var(--primary);
    text-decoration: none;
    transition: all 0.3s ease;
}

.luxury-terms-link:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

@media (max-width: 576px) {
    .luxury-auth-card {
        padding: 2rem 1.5rem;
    }
    
    .luxury-logo {
        font-size: 1.8rem;
    }
    
    .luxury-auth-subtitle {
        font-size: 1rem;
    }
}
</style>