@extends('frontend.layout.app')

@section('title', 'Privacy Policy | Curated by K')

@section('content')
    <div class="legal-container">
        <div class="legal-header">
            <h1 class="legal-title text-light" style="font-family:'TheSeasons', sans-serif;">PRIVACY POLICY</h1>
            <p class="legal-date text-light">Effective Date: 10th April 2025</p>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">1. Introduction</h2>
            <p class="legal-text text-light">Welcome to Curated by K ("Company", "we", "our", or "us"). Your privacy is important to us. This Privacy Policy outlines how we collect, use, store, and protect your personal information when you use our website https://www.curated-byk.com/ and services. By using our platform, you consent to the data practices described in this policy.</p>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">2. Information We Collect</h2>
            <p class="legal-text text-light">We collect the following types of personal data:</p>
            <ul class="legal-list text-light">
                <li><strong>Personal Identification Information</strong> – Name, email address, phone number, and business details (if applicable).</li>
                <li><strong>Payment Information</strong> – When processing payments, we may collect billing details; however, we do not store credit card details, as payments are processed securely via third-party payment processors.</li>
                <li><strong>User Profile & Account Information</strong> – Information provided during account creation, including preferences and booking history.</li>
                <li><strong>Communication Data</strong> – Messages, feedback, and interactions between users, service providers, and our platform.</li>
                <li><strong>Technical & Usage Data</strong> – IP address, device information, browser type, and website usage analytics.</li>
            </ul>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">3. How We Use Your Information</h2>
            <p class="legal-text text-light">We use your personal data for the following purposes:</p>
            <ul class="legal-list text-light">
                <li><strong>To Provide Services</strong> – Facilitating bookings between members and vetted service providers.</li>
                <li><strong>Account Management</strong> – Creating and maintaining user accounts and memberships.</li>
                <li><strong>Payments & Transactions</strong> – Processing payments and managing invoices.</li>
                <li><strong>Customer Support</strong> – Responding to inquiries and resolving disputes.</li>
                <li><strong>Marketing & Communication</strong> – Sending relevant updates, offers, and newsletters (you may opt-out at any time).</li>
                <li><strong>Security & Fraud Prevention</strong> – Ensuring compliance, preventing fraud, and maintaining the integrity of our platform.</li>
                <li><strong>Legal & Regulatory Compliance</strong> – Meeting legal obligations and responding to law enforcement requests where required.</li>
            </ul>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">4. Data Sharing & Third-Party Disclosure</h2>
            <p class="legal-text text-light">We do not sell or rent personal data. However, we may share data with:</p>
            <ul class="legal-list text-light">
                <li><strong>Service Providers</strong> – To facilitate bookings and transactions.</li>
                <li><strong>Payment Processors</strong> – For secure payment processing.</li>
                <li><strong>Legal Authorities</strong> – When required by law or in response to legal requests.</li>
                <li><strong>Business Transfers</strong> – In case of a merger, acquisition, or sale of assets, personal data may be transferred.</li>
            </ul>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">5. Data Retention & Security</h2>
            <p class="legal-text text-light"><strong>5.1 Retention</strong> – We retain personal data only as long as necessary to fulfil the purposes outlined in this policy.</p>
            <p class="legal-text text-light"><strong>5.2 Security Measures</strong> – We implement industry-standard security protocols to protect data against unauthorised access, loss, or misuse. However, no method of transmission over the internet is 100% secure.</p>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">6. Your Rights & Choices</h2>
            <p class="legal-text text-light">You have the right to:</p>
            <ul class="legal-list text-light">
                <li><strong>Access Your Data</strong> – Request details on the personal data we hold.</li>
                <li><strong>Correct Your Data</strong> – Update inaccurate or incomplete information.</li>
                <li><strong>Delete Your Data</strong> – Request deletion of your account and associated personal data.</li>
                <li><strong>Restrict Processing</strong> – Limit how we use your data in certain circumstances.</li>
                <li><strong>Object to Processing</strong> – Opt-out of marketing communications.</li>
                <li><strong>Data Portability</strong> – Request a copy of your data in a structured format.</li>
            </ul>
            <p class="legal-text text-light">To exercise these rights, contact us at <a href="mailto:info@curated-byk.com" class="text-light">info@curated-byk.com</a></p>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">7. Cookies & Tracking Technologies</h2>
            <p class="legal-text text-light"><strong>7.1 Cookies</strong> – Our website uses cookies to enhance user experience, track analytics, and personalise content. You can adjust cookie settings in your browser.</p>
            <p class="legal-text text-light"><strong>7.2 Third-Party Analytics</strong> – We use services like Google Analytics to understand user behaviour and improve our platform.</p>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">8. International Data Transfers</h2>
            <p class="legal-text text-light">If you access our services from outside the UK, your data may be transferred to and processed in the UK. We ensure such transfers comply with data protection laws.</p>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">9. Changes to This Privacy Policy</h2>
            <p class="legal-text text-light">We may update this Privacy Policy from time to time. Any significant changes will be communicated via our website or email. Continued use of our platform after changes are posted constitutes acceptance of the revised policy.</p>
        </div>
        
        <div class="legal-section">
            <h2 class="section-title text-light">10. Contact Us</h2>
            <p class="legal-text text-light">If you have any questions or concerns about this Privacy Policy, please contact us at: <a href="mailto:info@curated-byk.com" class="text-light">info@curated-byk.com</a></p>
            <p class="legal-text text-light">By using our website and services, you acknowledge that you have read, understood, and agreed to this Privacy Policy.</p>
        </div>
    </div>
    
    <style>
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
 @import url('https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap');
        /* Add your existing styles here */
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