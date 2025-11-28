<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset | {{ setting('app_name') }}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- Favicon -->
    @if(setting('favicon'))
        <!-- Navegadores modernos -->
        <link rel="icon" href="{{ setting('favicon') }}" type="image/x-icon" style="border-radius:50%;">
        <!-- Dispositivos iOS -->
        <link rel="apple-touch-icon" href="{{ setting('favicon') }}">
    @else
        <link rel="icon" href="{{ asset('public/uploads/4.webp') }}" type="image/x-icon" style="border-radius:50%;">
        <link rel="apple-touch-icon" href="{{ asset('public/uploads/4.webp') }}">
    @endif
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('public/css/app.css') }}" rel="stylesheet">
</head>
<div class="luxury-auth-container">
    <div class="luxury-auth-card">
        <!-- Logo -->
        <div class="luxury-auth-header">
            <a href="{{route('home')}}" class="luxury-logo">
                <span>{{ setting('app_name') }}</span>
                <div class="luxury-logo-underline"></div>
            </a>
            <p class="luxury-auth-subtitle">Reset your password</p>
        </div>

        <!-- Info Text -->
        <div class="luxury-info-text">
            Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="luxury-status-message" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="luxury-auth-form">
            @csrf

            <!-- Email -->
            <div class="luxury-form-group">
                <label for="email" class="luxury-input-label">Email Address</label>
                <div class="luxury-input-container">
                    <i class="fas fa-envelope luxury-input-icon"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" 
                        class="luxury-text-input" required autofocus autocomplete="email"
                        placeholder="your@email.com">
                </div>
                <x-input-error :messages="$errors->get('email')" class="luxury-input-error" />
            </div>

            <!-- Submit Button -->
            <button type="submit" class="luxury-auth-button">
                <span>Email Password Reset Link</span>
                <i class="fas fa-paper-plane luxury-button-icon"></i>
            </button>

            <!-- Back to Login Link -->
            <p class="luxury-auth-footer">
                Remember your password?
                <a href="{{ route('login') }}" class="luxury-auth-link">Sign in here</a>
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
    padding: 0 2rem 2rem 2rem;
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
    margin-bottom: 2rem;
}

.luxury-logo {
    font-family: 'Nunito Sans', serif;
    font-weight: 700;
    text-decoration: none;
    font-size: 2rem;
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

.luxury-info-text {
    font-family: 'Nunito Sans', serif;
    font-size: 1rem;
    color: var(--gray);
    margin-bottom: 1.5rem;
    line-height: 1.5;
    text-align: center;
}

.luxury-status-message {
    font-family: 'Nunito Sans', serif;
    font-size: 1rem;
    padding: 0.75rem 1rem;
    margin-bottom: 1.5rem;
    background: rgba(45, 95, 139, 0.1);
    border-left: 3px solid var(--primary);
    color: var(--primary-dark);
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

.luxury-input-error {
    font-family: 'Nunito Sans', serif;
    font-size: 0.9rem;
    color: #ff6b6b;
    margin-top: 0.5rem;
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
    
    .luxury-info-text {
        font-size: 0.95rem;
    }
}
</style>