<footer class="modern-footer">
    <div class="footer-container">
        <!-- Main Footer Content -->
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-brand-col">
                <div class="footer-brand">
                    <span class="footer-logo">{{ setting('app_name', 'Curated-By K') }}</span>
                    <span class="footer-divider"></span>
                </div>
                <p class="footer-about">
                    {{ setting('footer_text', 'Connecting elite clients with top-tier, curated service providers to elevate every aspect of their lifestyle') }}
                </p>
                
                <div class="footer-newsletter">
                    <h5>Subscribe to Our Newsletter</h5>
                    <div class="newsletter-form">
                        <input type="email" placeholder="Your email address" class="newsletter-input">
                        <button class="newsletter-btn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick Links Column -->
            <div class="footer-links-col">
                <h5 class="footer-heading">About Us</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('about.us') }}" class="footer-link">Our Story</a></li>
                    <li><a href="{{ route('about.us') }}#service" class="footer-link">Services</a></li>
                </ul>
            </div>

            <!-- Contact Column -->
            <div class="footer-contact-col">
                <h5 class="footer-heading">Connect With Us</h5>
                <div class="social-links">
                    @if(setting('facebook_url'))
                        <a href="{{ setting('facebook_url') }}" class="social-link" target="_blank">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    @endif
                    @if(setting('instagram_url'))
                        <a href="{{ setting('instagram_url') }}" class="social-link" target="_blank">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif
                    @if(setting('pinterest_url'))
                        <a href="{{ setting('pinterest_url') }}" class="social-link" target="_blank">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                    @endif
                    @if(setting('whatsapp_number'))
                        <a href="https://wa.me/{{ setting('whatsapp_number') }}" class="social-link" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    @endif
                    @if(setting('tiktok_url'))
                        <a href="{{ setting('tiktok_url') }}" class="social-link" target="_blank">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    @endif
                </div>

                <div class="contact-info">
                    @if(setting('address'))
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ setting('address') }}</span>
                        </div>
                    @endif
                    @if(setting('phone_number'))
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>{{ setting('phone_number') }}</span>
                        </div>
                    @endif
                    @if(setting('contact_email'))
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>{{ setting('contact_email') }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Footer Divider -->
        <div class="footer-divider-line"></div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="copyright">
                &copy; {{ now()->year }} {{ setting('app_name', 'Curated-ByK Services') }}. All rights reserved.
            </div>
            
            <div class="legal-links">
                @php
                    $detailPages = App\Models\Page::where('type', 'detail')->get();
                @endphp
        
                @foreach($detailPages as $page)
                    @if(!$loop->first)
                        <span class="legal-separator">|</span>
                    @endif
                    <a href="{{ route('page.show', $page->slug) }}" class="legal-link">
                        {{ $page->title }}
                    </a>
                @endforeach
                
                @if($detailPages->isEmpty())
                    <a href="{{ route('terms.conditions') }}" class="legal-link">Terms & Conditions</a>
                    <span class="legal-separator">|</span>
                    <a href="{{ route('privacy.policy') }}" class="legal-link">Privacy Policy</a>
                    <span class="legal-separator">|</span>
                    <a href="{{ route('cookie.policy') }}" class="legal-link">Cookie Policy</a>
                @endif
            </div>
        </div>
    </div>
</footer>

<style>
/* Modern Footer Styles */
.modern-footer {
    background-color: #1a1a2e;
    color: #e8e5de;
    padding: 60px 0 30px;
    font-family: 'Nunito Sans', sans-serif;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 40px;
    margin-bottom: 50px;
}

.footer-brand-col {
    grid-column: span 1;
}

.footer-brand {
    margin-bottom: 25px;
}

.footer-logo {
    font-family: 'TheSeasons', serif;
    font-weight: 500;
    font-size: 1.8rem;
    color: #f4f1de;
    display: block;
}

.footer-divider {
    display: block;
    width: 60px;
    height: 2px;
    background: #f4f1de;
    margin: 15px 0;
}

.footer-about {
    font-size: 1rem;
    line-height: 1.7;
    margin-bottom: 30px;
    color: #d8d4c8;
}

.footer-newsletter h5 {
    font-family: 'TheSeasons', serif;
    font-weight: 500;
    font-size: 1.2rem;
    color: #fff;
    margin-bottom: 15px;
}

.newsletter-form {
    display: flex;
    border: 1px solid #b7a99a;
    border-radius: 4px;
    overflow: hidden;
}

.newsletter-input {
    flex: 1;
    padding: 12px 15px;
    background: rgba(214, 204, 189, 0.1);
    border: none;
    color: #fff;
    font-family: 'Nunito Sans', sans-serif;
}

.newsletter-input:focus {
    outline: none;
    background: rgba(214, 204, 189, 0.2);
}

.newsletter-btn {
    background: #4361ee;
    color: white;
    border: none;
    padding: 0 20px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-btn:hover {
    background: #3a56d4;
}

.footer-heading {
    font-family: 'TheSeasons', serif;
    font-weight: 500;
    font-size: 1.3rem;
    color: #fff;
    margin-bottom: 25px;
    position: relative;
    padding-bottom: 10px;
}

.footer-heading::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 1px;
    background: #f4f1de;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

/* Maintain the existing hover effect for About Us links */
.footer-link {
    color: #d8d4c8;
    text-decoration: none;
    display: block;
    padding: 8px 0;
    transition: all 0.3s ease;
    position: relative;
    font-size: 1rem;
}

.footer-link:hover {
    color: #f4f1de;
    padding-left: 10px;
}

.footer-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 0;
    height: 1px;
    background: #f4f1de;
    transition: width 0.3s ease;
}

.footer-link:hover::before {
    width: 8px;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
}

.social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(214, 204, 189, 0.1);
    color: #e8e5de;
    transition: all 0.3s ease;
    text-decoration: none;
}

.social-link:hover {
    background: #4361ee;
    color: white;
    transform: translateY(-3px);
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.95rem;
    color: #d8d4c8;
}

.contact-item i {
    color: #f4f1de;
    width: 20px;
    text-align: center;
}

.footer-divider-line {
    height: 1px;
    background: rgba(183, 169, 154, 0.3);
    margin-bottom: 30px;
}

.footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.copyright {
    font-size: 0.9rem;
    color: #b7a99a;
}

.legal-links {
    display: flex;
    gap: 15px;
    align-items: center;
}

.legal-link {
    color: #d8d4c8;
    text-decoration: none;
    font-size: 0.9rem;
    transition: color 0.3s ease;
}

.legal-link:hover {
    color: #f4f1de;
}

.legal-separator {
    color: #b7a99a;
    font-size: 0.9rem;
}

/* Responsive Styles */
@media (max-width: 992px) {
    .footer-grid {
        grid-template-columns: 1fr 1fr;
    }
    
    .footer-contact-col {
        grid-column: span 2;
    }
}

@media (max-width: 768px) {
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .footer-contact-col {
        grid-column: span 1;
    }
    
    .footer-bottom {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .legal-links {
        flex-wrap: wrap;
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .modern-footer {
        padding: 40px 0 20px;
    }
    
    .footer-heading {
        font-size: 1.2rem;
        margin-bottom: 20px;
    }
    
    .footer-logo {
        font-size: 1.5rem;
    }
}
</style>