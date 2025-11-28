@extends('frontend.layout.app')

@section('title', 'Terms and Conditions | Curated by K')

@section('content')
    <div class="legal-container">
        <div class="legal-header">
            <h1 class="legal-title text-light" style="font-family:'TheSeasons', sans-serif;">TERMS AND CONDITIONS</h1>
            <p class="legal-date text-light">Effective Date: 10th April 2025</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">1. Introduction</h2>
            <p class="legal-text">Welcome to Curated by K. These Terms and Conditions govern your use of our website and services, including access to our exclusive network of vetted service providers. By accessing or using our website, you agree to comply with these Terms. If you do not agree, please refrain from using our services.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">2. Definitions</h2>
            <ul class="legal-list">
                <li><strong>"We", "Us", "Our"</strong> refers to Curated by K.</li>
                <li><strong>"User", "Member"</strong> means any individual who accesses or uses the website, including registered members and service providers.</li>
                <li><strong>"Service Provider"</strong> refers to vetted professionals offering services through our platform.</li>
                <li><strong>"Booking Services"</strong> refers to the functionality enabling users to request and manage services from providers.</li>
            </ul>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">3. Eligibility & Membership</h2>
            <ul class="legal-list">
                <li><strong>3.1</strong> Users must be at least 18 years old to apply for membership.</li>
                <li><strong>3.2</strong> Membership is subject to an application process and approval. We reserve the right to accept or decline applicants at our sole discretion.</li>
                <li><strong>3.3</strong> Members are responsible for maintaining the confidentiality of their account login details.</li>
            </ul>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">4. Use of the Platform</h2>
            <ul class="legal-list">
                <li><strong>4.1</strong> Members agree to use the platform lawfully and respectfully.</li>
                <li><strong>4.2</strong> Misuse, including fraudulent bookings, abusive communication, or breach of policies, may result in account suspension or termination.</li>
                <li><strong>4.3</strong> We may modify or remove content or services without prior notice.</li>
            </ul>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">5. Bookings & Payments</h2>
            <ul class="legal-list">
                <li><strong>5.1</strong> Members may book services via the platform, subject to availability.</li>
                <li><strong>5.2</strong> Fees, payment methods, and cancellation terms are outlined at the time of booking.</li>
                <li><strong>5.3</strong> Payments are securely processed through our third-party payment provider. We are not liable for any issues arising from third-party systems.</li>
            </ul>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">6. Service Providers</h2>
            <ul class="legal-list">
                <li><strong>6.1</strong> All providers are vetted by us prior to being listed. However, each provider operates independently and is solely responsible for the services they deliver.</li>
                <li><strong>6.2</strong> We do not guarantee outcomes of services and disclaim liability for disputes between users and providers.</li>
                <li><strong>6.3</strong> Providers must comply with our Service Provider Agreement and uphold standards of professionalism and discretion.</li>
            </ul>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">7. Cancellations & Refunds</h2>
            <ul class="legal-list">
                <li><strong>7.1</strong> Cancellation and refund terms vary by service and are stated at the point of booking.</li>
                <li><strong>7.2</strong> Members must review cancellation windows to avoid fees.</li>
                <li><strong>7.3</strong> Refunds are subject to approval and may be processed within 7–10 working days.</li>
            </ul>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">8. Intellectual Property</h2>
            <p class="legal-text">All website content, branding, and materials are owned by Curated by K or licensed for use. Users may not copy, reproduce, or distribute content without our express permission.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">9. Privacy & Data Protection</h2>
            <p class="legal-text">We handle your personal data in accordance with our Privacy Policy. By using our site, you consent to such processing.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">10. Limitation of Liability</h2>
            <p class="legal-text">We are not liable for indirect or consequential losses arising from use of the platform or services. Our total liability is limited to the amount paid by you for the specific service in question.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">11. Termination</h2>
            <p class="legal-text">We reserve the right to suspend or terminate access to the platform at our discretion for breach of these Terms.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">12. Governing Law</h2>
            <p class="legal-text">These Terms are governed by the laws of England and Wales. Any disputes shall be subject to the exclusive jurisdiction of the courts of England and Wales.</p>
        </div>
        
        <div class="legal-section text-light">
            <h2 class="section-title text-light">13. Contact Us</h2>
            <p class="legal-text">If you have any questions regarding these Terms and Conditions, please contact us at: <a href="mailto:info@curated-byk.com" class="text-light">info@curated-byk.com</a></p>
            <p class="legal-text">By using our website and services, you agree to these Terms and Conditions.</p>
        </div>
    </div>
    
    <style>
        /* Add your existing styles here */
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
 body{
     font-family: "Nunito Sans", sans-serif;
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