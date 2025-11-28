@extends('frontend.layout.app')

@section('title', 'Cookie Policy | Curated by K')

@section('content')
    <div class="legal-container">
        <div class="legal-header text-light">
            <h1 class="legal-title text-light" style="font-family:'TheSeasons', sans-serif;">COOKIE POLICY</h1>
            <p class="legal-date text-light">Effective Date: 10th April 2025</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">1. Introduction</h2>
            <p class="legal-text">At Curated by K, we use cookies and similar technologies to enhance your browsing experience, improve our website functionality, and personalise content. This Cookie Policy explains how we use cookies, what types we use, and how you can manage your preferences.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">2. What Are Cookies?</h2>
            <p class="legal-text">Cookies are small text files stored on your device when you visit a website. They help websites recognise users, remember preferences, and collect analytical data. Cookies may be set by us (first-party cookies) or by third-party services (third-party cookies) to support specific website functions.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">3. Types of Cookies We Use</h2>
            <ul class="legal-list">
                <li><strong>3.1 Essential Cookies</strong> – These cookies are necessary for our website to function properly. They enable core functionalities such as security, authentication, and accessibility.</li>
                <li><strong>3.2 Performance & Analytics Cookies</strong> – These cookies collect information on how visitors interact with our site, helping us analyse traffic and improve user experience (e.g., Google Analytics).</li>
                <li><strong>3.3 Functionality Cookies</strong> – These remember your preferences, such as language settings, to provide a more personalised experience.</li>
                <li><strong>3.4 Marketing & Advertising Cookies</strong> – These track user activity to deliver relevant advertisements and measure the effectiveness of marketing campaigns.</li>
                <li><strong>3.5 Third-Party Cookies</strong> – Some features, like embedded content from social media or external platforms, may use third-party cookies beyond our control.</li>
            </ul>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">4. How We Use Cookies</h2>
            <p class="legal-text">We use cookies to:</p>
            <ul class="legal-list">
                <li>Ensure website functionality and security.</li>
                <li>Analyse visitor behaviour and improve user experience.</li>
                <li>Remember user preferences and login details.</li>
                <li>Provide targeted content and advertisements.</li>
            </ul>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">5. Managing Cookies</h2>
            <p class="legal-text">You have control over cookies and can manage or delete them through your browser settings. Most browsers allow you to:</p>
            <ul class="legal-list">
                <li>Block or delete all cookies.</li>
                <li>Disable third-party cookies.</li>
                <li>Receive notifications when a cookie is set.</li>
            </ul>
            <p class="legal-text">However, disabling essential cookies may affect website functionality. You can also manage cookie preferences through our cookie consent banner when visiting our website.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">6. Third-Party Services</h2>
            <p class="legal-text">We may use third-party services that deploy cookies, such as analytics providers and advertising networks. These providers have their own privacy policies governing their cookie usage.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">7. Changes to This Policy</h2>
            <p class="legal-text">We may update this Cookie Policy periodically. Any changes will be posted on this page, and continued use of our website implies acceptance of the revised policy.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">8. Contact Us</h2>
            <p class="legal-text">For questions regarding this Cookie Policy, please contact us at: <a href="mailto:info@curated-byk.com" class="text-light">info@curated-byk.com</a></p>
            <p class="legal-text">By using our website, you consent to our use of cookies as described in this policy.</p>
        </div>
    </div>
    
    <style>
        /* Add your existing styles here */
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
    font-weight: 300; /* Light */
    font-style: normal;
}

@font-face {
    font-family: 'TheSeasons';
    src: url('/public/fonts/Fontspring-DEMO-theseasons-ltit.otf') format('opentype');
    font-weight: 300; /* Light */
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
        .legal-container {
            max-width: 1000px;
            margin: 3rem auto;
            padding: 60px 20px;
        }
        .legal-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .legal-title {
            font-family: "Nunito Sans", sans-serif;
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .legal-date {
            font-family: "Nunito Sans", sans-serif;
            font-weight: 400;
            font-size: 1rem;
            margin-bottom: 30px;
        }
        .legal-section {
            margin-bottom: 40px;
        }
        .section-title {
            font-family: "Nunito Sans", sans-serif;
            font-weight: 600;
            font-size: 1.3rem;
            margin-bottom: 15px;
        }
        .legal-text {
            font-family: "Nunito Sans", sans-serif;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 15px;
        }
        .legal-list {
            list-style-type: none;
            padding-left: 20px;
        }
        .legal-list li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 25px;
            font-family: "Nunito Sans", sans-serif;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        .legal-list li:before {
            content: "•";
            position: absolute;
            left: 0;
            font-size: 1.3rem;
            line-height: 1;
        }
        @media (max-width: 768px) {
            .legal-container {
                padding: 40px 15px;
            }
            .legal-title {
                font-size: 1.7rem;
            }
            .section-title {
                font-size: 1.2rem;
            }
            .legal-text, .legal-list li {
                font-size: 1rem;
            }
        }
    </style>
@endsection