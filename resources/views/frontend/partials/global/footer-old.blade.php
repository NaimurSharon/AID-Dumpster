@php
use App\Models\FooterSection;
use App\Models\FooterSetting;

$footerSettings = FooterSetting::first();
$footerSections = FooterSection::with(['links' => function($query) {
    $query->where('is_active', true)->orderBy('order');
}])
->where('is_active', true)
->orderBy('order')
->get();

// Use auto-layout columns that distribute space evenly
$columnClass = 'col-md'; // Bootstrap auto-layout columns
@endphp

<!-- Footer -->
<footer class="footer text-white py-5" style="position: relative; background-image: url('{{ $footerSettings->background_image ? asset('public/storage/' . $footerSettings->background_image) : asset('public/storage/uploads/footer.webp') }}'); background-size: cover; background-position: center; background-attachment: fixed; background-color: {{ $footerSettings->background_color ?? '#1a365d' }}; color: {{ $footerSettings->text_color ?? 'white' }};">
    <!-- Footer Content -->
    <div class="container position-relative">
        <div class="row">
            @if($footerSections->count() > 0)
                @foreach($footerSections as $section)
                    <div class="{{ $columnClass }} mb-4 {{ $section->type === 'logo' ? 'text-center text-md-start' : '' }}" style="min-width: 250px;">
                        <h5 class="fw-bold mb-3">{{ $section->title }}</h5>

                        @switch($section->type)
                            @case('logo')
                                @if(!empty(setting('footer_logo')))
                                    <img src="{{ asset('public/storage/' . setting('footer_logo')) }}" 
                                         class="img-fluid mb-3" 
                                         style="max-height: 140px;" 
                                         alt="Logo">
                                    <h6 class="mb-3 fw-bold">Share Your Experience</h6>
                                    <p class="small mb-3">Help others by sharing your Dumpster experience with AID Dumpster</p>
                                    
                                    <a href="https://www.google.com/maps/place//data=!4m3!3m2!1s0xa3e4785c4401aa7b:0xc5f1d624e27fad7a!12e1?source=g.page.m.ia._&laa=nmx-review-solicitation-ia2" 
                                       target="_blank" 
                                       class="btn btn-warning btn-sm fw-bold text-dark">
                                        <i class="fab fa-google me-2"></i>
                                        Write a Google Review
                                    </a>
                                @else
                                    <div class="brand-text mb-3">
                                        <span style="color: {{ $footerSettings->text_color ?? 'white' }}; font-size: 1.5rem; font-weight: bold;">
                                            {{ setting('app_name') }}
                                        </span>
                                    </div>
                                @endif

                                <div class="d-flex gap-3 justify-content-center justify-content-md-start mt-3">
                                    @php
                                        $socialLinks = [
                                            'facebook_url' => 'facebook-f',
                                            'instagram_url' => 'instagram',
                                            'linkedin_url' => 'linkedin-in',
                                            'twitter_url' => 'twitter',
                                            'youtube_url' => 'youtube'
                                        ];
                                    @endphp

                                    @foreach($socialLinks as $key => $icon)
                                        @if(!empty(setting($key)))
                                            <a href="{{ setting($key) }}" target="_blank" class="text-white">
                                                <i class="fab fa-{{ $icon }} fa-lg"></i>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                                @break

                            @case('links')
                                <ul class="list-unstyled d-flex flex-column gap-2">
                                    @foreach($section->links as $link)
                                        <li>
                                            <a href="{{ $link->url }}" 
                                               class="text-decoration-none text-white">
                                                {{ $link->title }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                                @break

                            @case('contact')
                                <div class="contact-content">
                                    {!! nl2br(e($section->content)) !!}
                                    <br>
                                    <a href="{{ route('contact') }}" class="btn btn-outline-light mt-3">
                                        CONTACT US
                                    </a>
                                </div>
                                @break

                            @default
                                <div class="section-content">
                                    {!! nl2br(e($section->content)) !!}
                                </div>
                        @endswitch
                    </div>
                @endforeach
            @else
                <!-- Fallback if no sections are active -->
                <div class="col-12 text-center">
                    <p>No footer sections available.</p>
                </div>
            @endif
        </div>

        <div class="text-start mt-4 pt-3">
            <p class="mb-0">{!! $footerSettings->copyright_text_formatted !!}</p>
        </div>
    </div>
</footer>

<style>
    /* Ensure the links are styled nicely */
    .text-start p a {
        color: #007bff;
        text-decoration: none;
    }
    
    .text-start p a:hover {
        color: #0056b3;
        text-decoration: underline;
    }
    
    .text-start {
        padding-top: 20px;
        padding-bottom: 10px;
    }
    
    /* Auto-layout columns styling */
    .footer .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }
    
    .footer .row > .col-md {
        flex: 1;
        min-width: 250px;
        margin-bottom: 2rem;
    }
    
    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .text-start p {
            font-size: 14px;
        }
        
        .footer .row > .col-md {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const yearElements = document.querySelectorAll('[id="current-year"]');
        yearElements.forEach(el => {
            el.textContent = new Date().getFullYear();
        });
    });
</script>