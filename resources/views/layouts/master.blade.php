<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description"
        content="{{ $metaDescription ?? 'COFE Solutions - Your partner in OEM and ODM services for networking devices, security systems, and solar-powered solutions.' }}">
    <meta name="keywords"
        content="{{ $metaKeywords ?? 'Cofe Solution, Camera, CCtv Camera, Camera manufacturers India, OEM ODM manufacturers India, Wi-Fi router OEM ODM services, CCTV ODM manufacturer India, modem OEM India, UPS OEM ODM services, OEM router manufacturers in Delhi, ODM for security devices India, networking product customization India, original equipment manufacturer for internet devices, customized surveillance systems India' }}">
    <meta name="author" content="Awaiken">
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CT2PNPBW48"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-CT2PNPBW48');
    </script>

    <title>@yield('title', 'COFE Solutions')</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 + Font Awesome CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/slicknav.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('css/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('css/mousecursor.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css" />

    @stack('styles')
</head>

<body>

    {{-- Preloader and Header --}}
    @include('partials.header')

    {{-- Main Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- WhatsApp Icon --}}
    <a href="https://wa.me/message/HKMJOVLZQDJ7G1" target="_blank" class="whatsapp-float">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
    <div class="quote">
        <a href="{{ route('oem.odm') }}#oem-odm-form" class="btn-default">get a quote</a>
    </div>

    {{-- Footer --}}
    @include('partials.footer')

    <!-- JavaScript Libraries -->
    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>

    <!-- Bootstrap 5 Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Other JS Plugins -->
    <script src="{{ asset('js/validator.min.js') }}"></script>
    <script src="{{ asset('js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('js/isotope.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/SmoothScroll.js') }}"></script>
    <script src="{{ asset('js/parallaxie.js') }}"></script>
    <script src="{{ asset('js/gsap.min.js') }}"></script>
    <script src="{{ asset('js/magiccursor.js') }}"></script>
    <script src="{{ asset('js/SplitText.js') }}"></script>
    <script src="{{ asset('js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('js/jquery.mb.YTPlayer.min.js') }}"></script>
    <script src="{{ asset('js/wow.min.js') }}"></script>
    <script src="{{ asset('js/function.js') }}"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <script>
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header.main-header');
            if (window.scrollY > 0) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    </script>
    <script>
        let scrollTimer;

        window.addEventListener('scroll', function() {
            document.body.classList.add('scrolling-active');

            clearTimeout(scrollTimer);
            scrollTimer = setTimeout(() => {
                document.body.classList.remove('scrolling-active');
            }, 500); // Hide scrollbar after 500ms of no scrolling
        });
    </script>
    @stack('scripts')
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif
    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '{{ $errors->first() }}',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Close'
                });
            });
        </script>
    @endif

    @if (!request()->cookie('cookie_consent'))
        <div id="cookie-banner" class="cookie">
            <div class="cookie-content">
                <div>
                    We use cookies to enhance your experience. By continuing, you agree to our use of cookies.
                </div>
                <div class="cookie-btn">
                    <button onclick="handleCookieConsent('accept')" class="btn-default1">Accept All</button>
                    <button onclick="handleCookieConsent('reject')" class="btn-default2">Reject All</button>
                </div>
            </div>
        </div>
    @endif
    <script>
        function handleCookieConsent(choice) {
            fetch("/cookie-consent", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    consent: choice
                })
            }).then(response => {
                if (response.ok) {
                    document.getElementById("cookie-banner").style.display = "none";
                }
            });
        }
    </script>
    {{-- our customer script --}}
    <script>
        window.addEventListener('load', function() {
            const carousel = document.querySelector('.customers-carousel');
            const prevButton = document.querySelector('.customers-carousel-prev');
            const nextButton = document.querySelector('.customers-carousel-next');
            const wrapper = document.querySelector('.customers-carousel-wrapper');

            let currentTranslate = 0;
            let autoSlideInterval;
            const logoWidth = 200; // 180px width + 20px gap
            const animationSpeed = 1; // pixels per frame
            const totalLogos = 10;

            // Clone logos for infinite effect
            function setupInfiniteCarousel() {
                const originalLogos = carousel.innerHTML;
                // Add logos 3 times for smooth infinite scrolling
                carousel.innerHTML = originalLogos + originalLogos + originalLogos;

                // Set initial position to middle set
                currentTranslate = -totalLogos * logoWidth;
                carousel.style.transform = `translateX(${currentTranslate}px)`;
                carousel.style.transition = 'none';
            }

            function moveCarousel() {
                currentTranslate -= animationSpeed;

                // When we've moved past the middle set, reset to beginning of middle set
                if (currentTranslate <= -(totalLogos * logoWidth * 2)) {
                    currentTranslate = -totalLogos * logoWidth;
                    carousel.style.transition = 'none';
                } else {
                    carousel.style.transition = 'none';
                }

                carousel.style.transform = `translateX(${currentTranslate}px)`;
            }

            function moveToNext() {
                currentTranslate -= logoWidth;

                if (currentTranslate <= -(totalLogos * logoWidth * 2)) {
                    currentTranslate = -totalLogos * logoWidth;
                    carousel.style.transition = 'none';
                    carousel.style.transform = `translateX(${currentTranslate}px)`;

                    // Add slight delay then animate to next position
                    setTimeout(() => {
                        currentTranslate -= logoWidth;
                        carousel.style.transition = 'transform 0.5s ease';
                        carousel.style.transform = `translateX(${currentTranslate}px)`;
                    }, 10);
                } else {
                    carousel.style.transition = 'transform 0.5s ease';
                    carousel.style.transform = `translateX(${currentTranslate}px)`;
                }
            }

            function moveToPrev() {
                currentTranslate += logoWidth;

                if (currentTranslate >= 0) {
                    currentTranslate = -(totalLogos * logoWidth);
                    carousel.style.transition = 'none';
                    carousel.style.transform = `translateX(${currentTranslate}px)`;

                    // Add slight delay then animate to prev position
                    setTimeout(() => {
                        currentTranslate += logoWidth;
                        carousel.style.transition = 'transform 0.5s ease';
                        carousel.style.transform = `translateX(${currentTranslate}px)`;
                    }, 10);
                } else {
                    carousel.style.transition = 'transform 0.5s ease';
                    carousel.style.transform = `translateX(${currentTranslate}px)`;
                }
            }

            function startAutoSlide() {
                autoSlideInterval = setInterval(() => {
                    moveToNext();
                }, 3000);
            }

            function stopAutoSlide() {
                clearInterval(autoSlideInterval);
            }

            nextButton.addEventListener('click', () => {
                stopAutoSlide();
                moveToNext();
                startAutoSlide();
            });

            prevButton.addEventListener('click', () => {
                stopAutoSlide();
                moveToPrev();
                startAutoSlide();
            });

            carousel.addEventListener('mouseenter', stopAutoSlide);
            carousel.addEventListener('mouseleave', startAutoSlide);

            // Initialize infinite carousel
            setupInfiniteCarousel();
            startAutoSlide();
        });
    </script>
</body>

</html>
