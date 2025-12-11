<footer class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="main-footer-box">
                    <!-- Footer Logo -->
                    <div class="footer-logo">
                        <img src="{{ asset('images/t_and_a.png') }}" alt="" class="img-fluid" style="max-height: 40px;">
                    </div>

                    <!-- Footer Contact Details -->
                    <div class="footer-contact-details">
                        <div class="footer-contact-item">
                            <div class="icon-box"><img src="{{ asset('images/icon-phone.svg') }}" alt=""></div>
                            <div class="footer-contact-item-content">
                                <p>phone number</p>
                                <h3><a href="tel:{{ $distributor->contact ?? '#' }}">{{ $distributor->contact ?? 'N/A' }}</a></h3>
                            </div>
                        </div>
                        <div class="footer-contact-item">
                            <div class="icon-box"><img src="{{ asset('images/icon-mail.svg') }}" alt=""></div>
                            <div class="footer-contact-item-content">
                                <p>email address</p>
                                <h3><a href="mailto:{{ $distributor->email ?? '' }}">{{ $distributor->email ?? 'N/A' }}</a></h3>
                            </div>
                        </div>
                        <div class="footer-contact-item">
                            <div class="icon-box"><img src="{{ asset('images/icon-location.svg') }}" alt=""></div>
                            <div class="footer-contact-item-content">
                                <p>location</p>
                                <h3><a href="{{ route('contact') }}">
                                    {{ \Illuminate\Support\Str::limit($distributor->address ?? 'Not Available', 40, '...') }}
                                </a></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 about">
                <div class="about-footer footer-links">
                    <h3>About Solutions</h3>
                    <p>We provide advanced Security and CCTV solutions, ensuring 24/7 protection with high-quality systems.</p>
                    <div class="footer-social-links">
                        <ul>
                            <li>
                                <a href="https://x.com/cofe_official" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 1227" width="18" height="18" fill="currentColor">
                                    <path d="M857 0H1039L678 522L1098 1227H780L530 843L241 1227H59L439 678L34 0H363L590 357L857 0ZM802 1107H891L321 114H232L802 1107Z"/>
                                    </svg>
                                </a>
                            </li>
                            <li><a href="https://www.facebook.com/cofeofficial" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/cofe_official/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <div class="footer-links">
                    <h3>Quick link</h3>
                    <ul>
                        <li><a href="{{ route('home') }}">home</a></li>
                        <li><a href="{{ route('about') }}">about us</a></li>
                        <li><a href="{{ route('services') }}">services</a></li>
                        <li><a href="{{ route('downloads.certificates') }}">Certificates</a></li>
                        <li><a href="{{ route('downloads.datasheets') }}">Datasheets</a></li>
                        <li><a href="{{ route('downloads.manuals') }}">Manuals</a></li>
                        <li><a href="{{ route('downloads.promotions') }}">Promotions</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <div class="footer-links">
                    <h3>services</h3>
                    <ul>
                        @foreach ($mainCategories as $main)
                            <li><a href="{{ route('products.by-main-category', $main->slug) }}"> {{ $main->name }} </a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="newsletter-form footer-links">
                    <h3>Get the App</h3>
                    <p>Manage your security smarter and faster. Download our mobile app for Android and iOS.</p>
                    <div class="app-download-buttons">
                        <a href="https://play.google.com/store/apps/details?id=com.connect.cofeonline.smart&pcampaignid=web_share" target="_blank" rel="noopener noreferrer">
                            <img src={{ asset('images/playstore.png') }} alt="Download on Google Play" style="height: 45px; margin-bottom:10px;">
                        </a>
                        <a href="https://apps.apple.com/in/app/cofe-online/id6459793724" target="_blank" rel="noopener noreferrer">
                            <img src={{ asset('images/apple.png') }} alt="Download on Google Play" style="height: 45px; margin-bottom:10px;">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="footer-copyright-text">
                        <p>Copyright © 2025 All Rights Reserved.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="footer-privacy-policy">
                        <ul>
                            <li><a href="{{route('help')}}">help</a></li>
                            <li><a href="{{route('privacy.policy')}}">privacy policy</a></li>
                            <li><a href="{{route('terms.conditions')}}">term's & condition</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<style>
    @media (max-width: 768px) {
        .about{
         margin-top: 80px;
        }     
    }
</style>
