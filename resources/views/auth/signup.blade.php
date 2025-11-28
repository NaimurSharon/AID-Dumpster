<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Find Work or Hire Professionals</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Favicon -->
    @if(setting('favicon'))
        <!-- Modern browsers -->
        <link rel="icon" href="{{ setting('favicon') }}" type="image/x-icon" style="border-radius:50%;">
        <!-- iOS devices -->
        <link rel="apple-touch-icon" href="{{ setting('favicon') }}">
    @else
        <link rel="icon" href="{{ asset('public/uploads/4.webp') }}" type="image/x-icon" style="border-radius:50%;">
        <link rel="apple-touch-icon" href="{{ asset('public/uploads/4.webp') }}">
    @endif
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap');
        :root {
            --primary: #2d5f8b;
            --primary-dark: #0d7400;
            --secondary: #6fc247;
            --dark: #222;
            --gray: #5e6d55;
            --light-gray: #f2f7f2;
            --white: #fff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito Sans', sans-serif;
        }

        body {
            background-color: #f9f9f7;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            padding: 20px 0;
            text-align: center;
        }

        .logo {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .tagline {
            font-size: 1.5rem;
            color: var(--gray);
            margin-bottom: 40px;
        }

        .signup-options {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .option-card {
            background-color: var(--white);
            border-radius: 8px;
            padding: 30px;
            width: 350px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .option-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        .option-card.selected {
            border-color: var(--primary);
            background-color: var(--light-gray);
        }

        .option-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .option-title {
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .option-description {
            color: var(--gray);
            margin-bottom: 20px;
        }

        .action-buttons {
            text-align: center;
            margin-top: 30px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .login-link {
            margin-top: 20px;
            color: var(--gray);
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Responsive styles */
        @media (max-width: 768px) {
            .signup-options {
                flex-direction: column;
                align-items: center;
            }
            
            .option-card {
                width: 100%;
                max-width: 350px;
            }
            
            .tagline {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">{{setting('app_name')}}</div>
            <p class="tagline">Join as a Client or Service Provider</p>
        </header>

        <div class="signup-options">
            <div class="option-card" id="clientOption" onclick="selectOption('client')">
                <div class="option-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <h3 class="option-title">I'm a client, hiring for a project</h3>
                <p class="option-description">Find skilled professionals to complete your projects</p>
            </div>

            <div class="option-card" id="freelancerOption" onclick="selectOption('freelancer')">
                <div class="option-icon">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h3 class="option-title">I'm a Service Provider, looking for work</h3>
                <p class="option-description">Find projects that match your skills and get paid</p>
            </div>
        </div>

        <div class="action-buttons">
            <input type="hidden" name="user_type" id="userType" value="">
            <button class="btn-primary" id="createAccountBtn" disabled onclick="redirectToSignup()">Create Account</button>
            <p class="login-link">Already have an account? <a href="{{ route('login') }}">Log In</a></p>
        </div>
    </div>

    <script>
        function selectOption(type) {
            // Update UI
            document.getElementById('clientOption').classList.remove('selected');
            document.getElementById('freelancerOption').classList.remove('selected');
            
            if (type === 'client') {
                document.getElementById('clientOption').classList.add('selected');
                document.getElementById('createAccountBtn').textContent = 'Continue as Client';
            } else {
                document.getElementById('freelancerOption').classList.add('selected');
                document.getElementById('createAccountBtn').textContent = 'Continue as Contractor';
            }
            
            // Set the hidden input value
            document.getElementById('userType').value = type;
            
            // Enable the button
            document.getElementById('createAccountBtn').disabled = false;
        }
    </script>
    
    <script>
        function redirectToSignup() {
            const userType = document.getElementById('userType').value;
    
            if (userType === 'client') {
                window.location.href = "{{ route('consumer.signup') }}";
            } else if (userType === 'freelancer') {
                window.location.href = "{{ route('contractor.signup') }}";
            }
        }
    </script>

</body>
</html>