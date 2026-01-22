@extends('newTemp.layout.main')

@section('title', 'Home - T&A IT SOLUTIONS')
 
@section('content')

<!--Start Hero-->
<section class="hero-card-web mobile-app-" id="home">
    <!-- Animated text strip (TOP of hero) -->
    <div class="container-fluid p-0">
    <div class="text-ticker">
        <div class="ticker-track">
            <span> Hire Pre-Vetted Engineers (2-week Risk-Free Trial)</span>
            <span> Build Your Agentic AI</span>
            <span> Competitive Pricing</span>
            <span> Book a Strategy Call</span>

            <!-- duplicate for infinite loop -->
            <span> Hire Pre-Vetted Engineers (2-week Risk-Free Trial)</span>
            <span> Build Your Agentic AI</span>
            <span> Competitive Pricing</span>
            <span> Book a Strategy Call</span>
        </div>
    </div>
    </div>
    <div class="hero-main-rp container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6 v-center pl-0 pr-0">
                <div class="hero-heading-sec2 niwax" data-rellax-speed="3">
                    <h1 class="wow fadeIn" data-wow-delay="0.2s">T&A IT Solutions – Your Software Development Partner</h1>
                    <p class="wow fadeIn" data-wow-delay="0.4s"> We are a software development company, and we work accordingly to deliver advanced technology and future-ready solutions for business growth.</p>
                    <div class="content-sec  d-flex mt30 v-center text-w wow fadeIn" data-wow-delay="0.6s">
                        <div class="mr25"><a href="#" class="btn-main bg-btn4 lnk">Start a Project <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a></div>
                        <div class="video-intro-pp v-center"><a class="video-link play-video" href="https://www.youtube.com/watch?v=SZEflIVnhH8?autoplay=1&amp;rel=0"><span class="triangle-play"></span></a></div>
                        <div class="title-hero-oth v-center"><p> Schedule a Strategy Call</p></div>
                    </div>
                    <div class="awrd-sec text-w mt40 wow fadeIn" data-wow-delay="0.8s">
                        <h5>Our Achievements</h5>
                        <div class="bages-slider owl-carousel mt20">
                            <div class="img-badge-"><a href="#"> <img src="{{ asset('newTemp/images/icons/badge1.png') }}" alt="T&A IT SOLUTIONS mobile app development company" class="img100w"></a> </div>
                            <div class="img-badge-"><a href="#"> <img src="{{ asset('newTemp/images/icons/badge2.png') }}" alt="T&A IT SOLUTIONS mobile app development company" class="img100w"></a> </div>
                            <div class="img-badge-"><a href="#"> <img src="{{ asset('newTemp/images/icons/badge3.png') }}" alt="T&A IT SOLUTIONS mobile app development company" class="img100w"></a> </div>
                            <div class="img-badge-"><a href="#"> <img src="{{ asset('newTemp/images/icons/badge4.png') }}" alt="T&A IT SOLUTIONS mobile app development company" class="img100w"></a> </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 v-center">
                <div class="app-hero-bnr wow fadeIn" data-wow-delay="0.4s"> <img src="{{ asset('newTemp/images/hero/mobile_hero_banner.png') }}" alt="T&A IT SOLUTIONS mobile app development company" class="img-fluid"> </div>
            </div>
        </div>
    </div>
</section>
<!--End Hero-->
<div class="weworkfor pt20 pb20 dark-bg2">
    <div class="container">
        <div class="logo-weworkfor owl-carousel">
            <div class="items"><img src="{{ asset('newTemp/images/client/clients-1.png') }}" alt="T&A IT SOLUTIONS html template" class="img100w"></div>
            <div class="items"><img src="{{ asset('newTemp/images/client/clients-2.png') }}" alt="T&A IT SOLUTIONS html template" class="img100w"></div>
            <div class="items"><img src="{{ asset('newTemp/images/client/clients-3.png') }}" alt="T&A IT SOLUTIONS html template" class="img100w"></div>
            <div class="items"><img src="{{ asset('newTemp/images/client/clients-4.png') }}" alt="T&A IT SOLUTIONS html template" class="img100w"></div>
            <div class="items"><img src="{{ asset('newTemp/images/client/clients-5.png') }}" alt="T&A IT SOLUTIONS html template" class="img100w"></div>
            <div class="items"><img src="{{ asset('newTemp/images/client/clients-6.png') }}" alt="T&A IT SOLUTIONS html template" class="img100w"></div>
            <div class="items"><img src="{{ asset('newTemp/images/client/clients-7.png') }}" alt="T&A IT SOLUTIONS html template" class="img100w"></div>
            <div class="items"><img src="{{ asset('newTemp/images/client/clients-8.png') }}" alt="T&A IT SOLUTIONS html template" class="img100w"></div>
        </div>
    </div>
</div>
<!--Start About-->
<section class="about-sec-app pad-tb pt60 dark-bg2" id="about">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="common-heading text-l">
                    <h2 class="mb30"><span class="text-second text-bold">T&A IT Solutions Your Software development Partner in Growth</h2>
                    <p class="mt10">T&A IT Solutions is a reliable software development company and a dedicated software development partner for businesses of all sizes. We focus on understanding real business needs and delivering practical solutions using advanced technology. Our goal is to build future-ready solutions that are secure, scalable, and support long-term business growth.
</p>
                </div>
                <div class="cta-card mt40">							
                    <a href="#" class="btn-outline lnk">Request A Quote<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="funfact">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-12 col-6">
                            <div class="funfct srcl1">
                                <img src="{{ asset('newTemp/images/icons/startup.svg') }}" alt="T&A IT SOLUTIONS app development template">
                                <span class="services-cuntr counter">20</span><span class="services-cuntr">+</span>
                                <p>Years Experience</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 col-6">
                            <div class="funfct srcl2">
                                <img src="{{ asset('newTemp/images/icons/team.svg') }}" alt="T&A IT SOLUTIONS app development template">
                                <span class="services-cuntr counter">250</span><span class="services-cuntr">+</span>
                                <p>Talented Squad</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 col-6">
                            <div class="funfct srcl3">
                                <img src="{{ asset('newTemp/images/icons/mobile.svg') }}" alt="T&A IT SOLUTIONS app development template">
                                <span class="services-cuntr counter">1200</span><span class="services-cuntr">+</span>
                                <p>Apps Developed</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 col-6">
                            <div class="funfct srcl4">
                                <img src="{{ asset('newTemp/images/icons/computers.svg') }}" alt="T&A IT SOLUTIONS app development template">
                                <span class="services-cuntr counter">100</span><span class="services-cuntr">%</span>
                                <p>Projects Delivered</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 col-6">
                            <div class="funfct srcl5">
                                <img src="{{ asset('newTemp/images/icons/world.svg') }}" alt="T&A IT SOLUTIONS app development template">
                                <span class="services-cuntr counter">120</span><span class="services-cuntr">+</span>
                                <p>Countries Served</p>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12 col-6">
                            <div class="funfct srcl1">
                                <img src="{{ asset('newTemp/images/icons/deal.svg') }}" alt="T&A IT SOLUTIONS app development template">
                                <span class="services-cuntr counter">100</span><span class="services-cuntr">%</span>
                                <p>Client Satisfaction</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End About-->
<!--Start Service-->
<section class="service-section-app pad-tb dark-bg2" id="services">
    <div class="sctxt">Our Sevicess</div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="common-heading ptag">
                    <h2>We Offer as Software Development Company</h2>
                    <p class="mb30">We provide a wide range of software development services, including mobile app development, web development, and eCommerce development, delivering scalable and reliable solutions for your business.</p>
                </div>
            </div>
        </div>
        <div class="row upset">
            <div class="col-lg-4 col-md-6 mt30 wow fadeIn" data-wow-delay="0.2s">
                <div class="service-card-app hoshd">
                    <h4>Mobile App Development Services</h4>
                    <ul class="-service-list mt10">
                        <li> <a href="#">iPhone</a> </li>
                        <li> <a href="#">Android</a> </li>
                        <li> <a href="#">Cross Platform</a> </li>
                    </ul>
                    <div class="tec-icon mt30">
                        <ul class="servc-icon-sldr">
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/android.svg') }}" alt="img"></div> </a></li>
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/apple.svg') }}" alt="img"></div> </a></li>
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/tablet.svg') }}" alt="img"></div> </a></li>
                        </ul>
                    </div>
                    <p class="mt20">We offer end-to-end mobile app development services for iOS, Android, and cross-platform solutions.
                         As a trusted software development company, we build high-performance, secure, and scalable mobile applications tailored to your business goals.
                         Our apps deliver seamless user experiences, modern UI/UX design, and long-term reliability across all devices.</p>
                    <a href="javascript:void(0)" class="mt20 link-prbs">Read More <i class="fas fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mt30 wow fadeIn" data-wow-delay="0.5s">
                <div class="service-card-app hoshd">
                    <h4>Web Development</h4>
                    <ul class="-service-list mt10">
                        <li> <a href="#">UI/UX</a> </li>
                        <li> <a href="#">PHP</a> </li>
                        <li> <a href="#">Java</a> </li>
                        <li> <a href="#">WordPress</a></li>
                    </ul>
                    <div class="tec-icon mt30">
                        <ul class="servc-icon-sldr">
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/ux.svg') }}" alt="img"></div></a></li>
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/php.svg') }}" alt="img"></div></a></li>
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/java.svg') }}" alt="img"></div></a></li>
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/wordpress.svg') }}" alt="img"></div></a></li>
                        </ul>
                    </div>
                    <p class="mt20">Our web development services focus on creating fast, responsive and visually engaging websites that strengthen your online presence.
                         We specialize in custom website development using modern technologies, ensuring high performance, strong security, and scalable architecture.
                         From business websites to complex web applications, we deliver solutions that drive results.</p>
                    <a href="javascript:void(0)" class="mt20 link-prbs">Read More <i class="fas fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mt30 wow fadeIn" data-wow-delay="0.8s">
                <div class="service-card-app hoshd">
                    <h4>eCommerce Development</h4>
                    <ul class="-service-list mt10">
                        <li> <a href="#">Magento</a> </li>
                        <li> <a href="#">Shopify</a> </li>
                        <li> <a href="#">Woo-commerce</a></li>
                    </ul>
                    <div class="tec-icon mt30">
                        <ul class="servc-icon-sldr">
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/magento.svg') }}" alt="img"></div></a></li>
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/shopify.svg') }}" alt="img"></div></a></li>
                            <li><a href="#"><div class="img-iconbb"><img src="{{ asset('newTemp/images/icons/woocommerce.svg') }}" alt="img"></div></a></li>
                        </ul>
                    </div>
                    <p class="mt20">We provide powerful eCommerce development solutions that help businesses sell online effectively.
                         Our team builds secure, user-friendly, and conversion-focused eCommerce websites with smooth navigation, secure payment integration, and easy product management.
                         Whether you need a Shopify store or a custom WooCommerce solution, we help you grow your online business.
                        </p>
                    <a href="javascript:void(0)" class="mt20 link-prbs">Read More <i class="fas fa fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Service-->
 <!-- Explore software developement solution image+content section -->
<section class="ta-sw-hero-section">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <div class="col-12">
                <div class="ta-sw-hero-wrapper">

                    {{-- Background Image --}}
                    <div class="ta-sw-hero-image-container">
                        <img 
                            src="{{ asset('images/hero-custom-image.png') }}" 
                            alt="T&A Software Solutions"
                            class="ta-sw-hero-bg-image"
                        >
                    </div>

                    {{-- Overlay Content --}}
                    <div class="ta-sw-hero-overlay">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-6 offset-lg-6">
                                    <div class="ta-sw-hero-content-box">

                                        <h1 class="ta-sw-hero-title">
                                            Custom Software Development Company for Global Businesses
                                        </h1>

                                        <h2 class="ta-sw-hero-subtitle">
                                            End-to-End Web & Mobile App and Testing Solutions Built for Top-Notch Performance
                                        </h2>

                                        <p class="ta-sw-hero-description">
                                            Designing and developing software is not just about writing code. Instead, it's about rolling out business-centric solutions that maximize success.
                                        </p>

                                        <div class="ta-sw-hero-features">
                                            <div class="ta-sw-hero-feature-item">
                                                <strong>Web Development:</strong> Utilize modern frameworks.
                                            </div>

                                            <div class="ta-sw-hero-feature-item">
                                                <strong>Mobile App Development:</strong> Android, iOS & cross-platform.
                                            </div>

                                            <div class="ta-sw-hero-feature-item">
                                                <strong>Software Testing & QA:</strong> Secure & scalable solutions.
                                            </div>
                                        </div>

                                        <div class="ta-sw-hero-cta">
                                            <a href="{{ route('contact') }}" class="ta-sw-hero-btn">
                                                Explore Our Software Development Services
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
 <!--End Explore software developement solution image+content section -->
 <!-- Data and Analytics content+image section  -->
<section class="ta-sw-ai-section">
    <div class="ta-sw-ai-wrapper">

        {{-- Background Image --}}
        <div class="ta-sw-ai-image-wrap">
            <img
                src="{{ asset('images/Cloud-ai-image.png') }}"
                alt="AI Cloud Data Analytics"
                class="ta-sw-ai-bg-img"
            >
        </div>

        {{-- Content Overlay --}}
        <div class="ta-sw-ai-overlay">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="ta-sw-ai-content-box">

                            <h2 class="ta-sw-ai-title">
                                Harness the Power of AI, Cloud & Data Analytics
                            </h2>

                            <h3 class="ta-sw-ai-subtitle">
                                Faster & Secure Digital Transformation at Scale
                            </h3>

                            <p class="ta-sw-ai-description">
                                Modern organizations can’t rely on obsolete software. They need AI-powered automation,
                                cloud-native solutions, and data-backed insights for business growth. We enable leading
                                companies to innovate, modernize, and integrate with advanced cloud architecture,
                                open/private AI models, and instant analytics.
                            </p>

                            <div class="ta-sw-ai-features">
                                <div class="ta-sw-ai-feature-item">
                                    <strong>Cloud Services:</strong> Multi/hybrid cloud strategy, DevSecOps/DevOps
                                    automation, and cloud migration.
                                </div>

                                <div class="ta-sw-ai-feature-item">
                                    <strong>AI Solutions:</strong> Intelligent automation, GenAI / Agentic AI models,
                                    and AI-based product development.
                                </div>

                                <div class="ta-sw-ai-feature-item">
                                    <strong>Data & Analytics:</strong> Actionable real-time insights, custom BI
                                    dashboards, and predictive analytics.
                                </div>
                            </div>

                            <div class="ta-sw-ai-cta">
                                <a href="{{ route('contact') }}" class="ta-sw-ai-btn">
                                    Transform Cloud & AI Journey
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
<!-- Data and Analytics content+image section end -->
<!--why choose-->
<section class="why-choos-lg pad-tb deep-dark">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="common-heading text-l">
                    <h2 class="mb20 text-second text-bold">Why The T&A IT SOLUTIONS </h2>

                    <div class="itm-media-object mt40 tilt-3d">
                        <div class="media">
                            <div class="img-ab- base" data-tilt data-tilt-max="20" data-tilt-speed="1000"><img src="{{ asset('newTemp/images/icons/computers.svg') }}" alt="icon" class="layer"></div>
                            <div class="media-body">
                                <h4>Architecture-first development approach</h4>
                                <p>We design system architecture upfront using modular, microservices-based, and API-driven frameworks.
                             This ensures high availability, scalability, maintainability, and seamless integration across distributed and cloud-based systems.</p>
                            </div>
                        </div>
                        <div class="media mt40">
                            <div class="img-ab- base" data-tilt data-tilt-max="20" data-tilt-speed="1000"><img src="{{ asset('newTemp/images/icons/worker.svg') }}" alt="icon" class="layer"></div>
                            <div class="media-body">
                                <h4>Agile, scalable, and future-proof solution</h4>
                                <p> Our agile software development process enables iterative delivery, continuous integration, and scalable deployments—allowing your solutions to evolve with changing business needs and emerging technologies.</p>
                            </div>
                        </div>
                        <div class="media mt40">
                            <div class="img-ab- base" data-tilt data-tilt-max="20" data-tilt-speed="1000"> <img src="{{ asset('newTemp/images/icons/deal.svg') }}" alt="icon" class="layer"></div>
                            <div class="media-body">
                                <h4>Industry-standard security & compliance</h4>
                                <p>We follow secure coding practices, role-based access control, data encryption, vulnerability testing, and compliance-aligned frameworks to ensure data protection, system resilience and regulatory compliance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div  data-tilt data-tilt-max="5" data-tilt-speed="1000" class="single-image bg-shape-dez wow fadeIn" data-wow-duration="2s"><img src="{{ asset('newTemp/images/about/about-company.jpg') }}" alt="image" class="img-fluid"></div>
                <p class="text-center mt30">We innovate technology to drive business growth, streamline operations, and transform ideas into real, impactful digital solutions.</p>
                <div class="cta-card mt60 text-center">
                    <h3 class="mb20">Let's Start a  <span class="text-second text-bold">New Project</span> Together</h3>
                    <p>Turn your ideas into <strong>robust, future-ready software solutions</strong> with advanced technology, strategic architecture, and agile development.</p>
                    <a href="#" class="btn-outline lnk mt30"> <strong>Request A Quote </strong>   <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End why choose-->
<!--Start Portfolio-->
<!-- <section class="portfolio-section pad-tb" id="work">
    <div class="container">
        <div class="row justify-content-center ">
            <div class="col-lg-8">
                <div class="common-heading">
                    <span>Our Work</span>
                    <h2 class="mb20">Our Latest Creative Work</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-sm-6 col mt40 wow fadeIn" data-wow-delay="0.2s">
                <div class="isotope_item up-hor">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/app-img1.jpg') }}" alt="image" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info-div shdo">
                        <h4><a href="#">Pets Care & Training App</a></h4>
                        <p>iOs, Android</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt40 wow fadeIn" data-wow-delay="0.4s">
                <div class="isotope_item up-hor">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/app-img2.jpg') }}" alt="image" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info-div shdo">
                        <h4><a href="#">Car Rental App</a></h4>
                        <p>Graphic, Print</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt40 wow fadeIn" data-wow-delay="0.6s">
                <div class="isotope_item up-hor">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/app-img3.jpg') }}" alt="image" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info-div shdo">
                        <h4><a href="#">Event Management App</a></h4>
                        <p>Graphic, Print</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt40 wow fadeIn" data-wow-delay="0.8s">
                <div class="isotope_item up-hor">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/app-img4.jpg') }}" alt="image" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info-div shdo">
                        <h4><a href="#">Restaurant App</a></h4>
                        <p>iOs, Android</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt40 wow fadeIn" data-wow-delay="1s">
                <div class="isotope_item up-hor">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/app-img5.jpg') }}" alt="image" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info-div shdo">
                        <h4><a href="#">Restaurant / Hotel App</a></h4>
                        <p>Graphic, Print</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt40 wow fadeIn" data-wow-delay="1.2s">
                <div class="isotope_item up-hor">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/app-img6.jpg') }}" alt="image" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info-div shdo">
                        <h4><a href="#">Super Mart App</a></h4>
                        <p>Graphic, Print</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!--End Portfolio-->

<!-- languagesSection-->
<section class=".languages-section-container">
    <h1>Your Technology Partner with Diverse Expertise</h1>
    <p class="subtitle">Top 1% experts well-versed in varied modern-day, software development technologies.</p>

    <div class="tech-grid">
        <div class="tech-item">
            <div class="tech-icon ai-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.2" />
                    <text x="12" y="16" text-anchor="middle" fill="currentColor" font-size="10" font-weight="bold">AI</text>
                </svg>
            </div>
            <span class="tech-name">AI</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon python-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <path fill="#3776AB" d="M14.25.18l.9.2.73.26.59.3.45.32.34.34.25.34.16.33.1.3.04.26.02.2-.01.13V8.5l-.05.63-.13.55-.21.46-.26.38-.3.31-.33.25-.35.19-.35.14-.33.1-.3.07-.26.04-.21.02H8.77l-.69.05-.59.14-.5.22-.41.27-.33.32-.27.35-.2.36-.15.37-.1.35-.07.32-.04.27-.02.21v3.06H3.17l-.21-.03-.28-.07-.32-.12-.35-.18-.36-.26-.36-.36-.35-.46-.32-.59-.28-.73-.21-.88-.14-1.05-.05-1.23.06-1.22.16-1.04.24-.87.32-.71.36-.57.4-.44.42-.33.42-.24.4-.16.36-.1.32-.05.24-.01h.16l.06.01h8.16v-.83H6.18l-.01-2.75-.02-.37.05-.34.11-.31.17-.28.25-.26.31-.23.38-.2.44-.18.51-.15.58-.12.64-.1.71-.06.77-.04.84-.02 1.27.05zm-6.3 1.98l-.23.33-.08.41.08.41.23.34.33.22.41.09.41-.09.33-.22.23-.34.08-.41-.08-.41-.23-.33-.33-.22-.41-.09-.41.09zm13.09 3.95l.28.06.32.12.35.18.36.27.36.35.35.47.32.59.28.73.21.88.14 1.04.05 1.23-.06 1.23-.16 1.04-.24.86-.32.71-.36.57-.4.45-.42.33-.42.24-.4.16-.36.09-.32.05-.24.02-.16-.01h-8.22v.82h5.84l.01 2.76.02.36-.05.34-.11.31-.17.29-.25.25-.31.24-.38.2-.44.17-.51.15-.58.13-.64.09-.71.07-.77.04-.84.01-1.27-.04-1.07-.14-.9-.2-.73-.25-.59-.3-.45-.33-.34-.34-.25-.34-.16-.33-.1-.3-.04-.25-.02-.2.01-.13v-5.34l.05-.64.13-.54.21-.46.26-.38.3-.32.33-.24.35-.2.35-.14.33-.1.3-.06.26-.04.21-.02.13-.01h5.84l.69-.05.59-.14.5-.21.41-.28.33-.32.27-.35.2-.36.15-.36.1-.35.07-.32.04-.28.02-.21V6.07h2.09l.14.01zm-6.47 14.25l-.23.33-.08.41.08.41.23.33.33.23.41.08.41-.08.33-.23.23-.33.08-.41-.08-.41-.23-.33-.33-.23-.41-.08-.41.08z" />
                </svg>
            </div>
            <span class="tech-name">Python</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon java-icon">
                <svg width="70" height="70" viewBox="0 0 50 50">
                    <path fill="#007396" d="M28.5 37c-1.2 0.5-2.6 0.9-4.2 0.9 -3.6 0-5.6-1.5-5.6-4.4 0-2.9 2.1-5 5.8-6.3l4 9.8zM27.5 23c-1 0-1.8-0.8-1.8-1.9 0-1 0.8-1.8 1.8-1.8s1.8 0.8 1.8 1.8C29.3 22.2 28.5 23 27.5 23z" />
                    <path fill="#EA2D2E" d="M38.5 27.5c-0.7-1.3-1.8-2.4-3-3.2 -1.2-0.8-2.5-1.4-3.9-1.7 -0.4-0.1-0.8-0.1-1.1-0.1 0.3-0.5 0.4-1.1 0.4-1.7 0-1.9-1.5-3.4-3.4-3.4s-3.4 1.5-3.4 3.4c0 0.6 0.2 1.2 0.4 1.7 -0.4 0-0.7 0.1-1.1 0.1 -1.4 0.3-2.7 0.9-3.9 1.7 -1.2 0.8-2.3 1.9-3 3.2C15.8 29 15.5 30.7 15.5 32.5c0 3.9 2.9 6.9 8.1 6.9 2.1 0 4-0.5 5.4-1.2l-4.8-11.8c-2.4 0.9-3.7 2.3-3.7 4.1 0 1.7 1.2 2.6 3.3 2.6 1.1 0 2.1-0.3 2.9-0.6l1.8 4.4c1.5-0.7 2.8-1.7 3.8-2.9 1-1.2 1.8-2.6 2.2-4.2C34.9 28.5 35.2 27 38.5 27.5z" />
                </svg>
            </div>
            <span class="tech-name">JAVA</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon powerbi-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <rect x="2" y="10" width="4" height="12" fill="#F2C811" />
                    <rect x="8" y="6" width="4" height="16" fill="#F2C811" />
                    <rect x="14" y="2" width="4" height="20" fill="#F2C811" />
                </svg>
            </div>
            <span class="tech-name">Power BI</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon azure-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <path fill="#0089D6" d="M5.5 21L12 18l6.5 3v-3.5L12 14l-6.5 3.5V21zM12 2L5.5 5.5v7L12 16l6.5-3.5v-7L12 2z" />
                </svg>
            </div>
            <span class="tech-name">Microsoft Azure</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon devops-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <path fill="url(#grad1)" d="M12 2L2 7v10c0 5.5 4.5 10 10 10s10-4.5 10-10V7L12 2z" />
                    <defs>
                        <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#FF6B35;stop-opacity:1" />
                            <stop offset="50%" style="stop-color:#4A9FD8;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#F7931E;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <span class="tech-name">DevOps</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon ios-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z" />
                </svg>
            </div>
            <span class="tech-name">IOS</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon flutter-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <path fill="#02569B" d="M14.314 0L2.3 12 6 15.7 21.684.013h-7.357zm.014 11.072L7.857 17.53l6.47 6.47H21.7l-6.46-6.468 6.46-6.46h-7.37z" />
                </svg>
            </div>
            <span class="tech-name">Flutter</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon dotnet-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" fill="#512BD4" />
                    <text x="12" y="16" text-anchor="middle" fill="white" font-size="8" font-weight="bold">.NET</text>
                </svg>
            </div>
            <span class="tech-name">.Net Core</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <rect width="24" height="24" fill="#F7DF1E" />
                    <text x="12" y="17" text-anchor="middle" fill="#000000" font-size="14" font-weight="bold">JS</text>
                </svg>
            </div>
            <span class="tech-name">Java Script</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon react-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="2" fill="#61DAFB" />
                    <ellipse cx="12" cy="12" rx="10" ry="4" stroke="#61DAFB" stroke-width="1" fill="none" />
                    <ellipse cx="12" cy="12" rx="10" ry="4" stroke="#61DAFB" stroke-width="1" fill="none" transform="rotate(60 12 12)" />
                    <ellipse cx="12" cy="12" rx="10" ry="4" stroke="#61DAFB" stroke-width="1" fill="none" transform="rotate(120 12 12)" />
                </svg>
            </div>
            <span class="tech-name">React</span>
        </div>

        <div class="tech-item">
            <div class="tech-icon php-icon">
                <svg width="70" height="70" viewBox="0 0 24 24">
                    <ellipse cx="12" cy="12" rx="11" ry="6" fill="#777BB4" />
                    <text x="12" y="15" text-anchor="middle" fill="white" font-size="7" font-weight="bold">PHP</text>
                </svg>
            </div>
            <span class="tech-name">PHP</span>
        </div>
    </div>
</section>

<section class="cta-section">
    <button class="cta-btn">Create Technology Breakthroughs</button>
</section>
<!-- end of languages section -->

<!--Start Clients-->
<!-- <section class="clients-section-app pad-tb" id="clients">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading text-w">
                    <span>Our happy customers</span>
                    <h2 class="mb30">Some of our Clients</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="client-logoset">
                    <ul class="row text-center clearfix apppg">
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay=".2s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo1.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Shutter, USA</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay=".4s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo2.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Hipster, USA</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay=".6s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo3.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Happy, USA</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay=".8s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo4.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Opera Tours, USA</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay="1s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo5.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Royale Stone, UK</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay="1.2s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo6.png') }}" alt="clients" class="img-fluid"></div>
                            <p>QTP, Australia</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay="1.4s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo7.png') }}" alt="clients" class="img-fluid"></div>
                            <p>PAPA, Malaysia</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay="1.6s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo8.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Coffee, Australia</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay="1.8s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo9.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Bakery, India</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay="2s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo10.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Iconico, India</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay="2.2s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo11.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Tom N Jerry, UK</p>
                        </li>
                        <li class="col-lg-2 col-md-3 col-sm-4 col-6 mt30 wow fadeIn" data-wow-delay="2.4s">
                            <div class="brand-logo hoshd"><img src="{{ asset('newTemp/images/client/logo12.png') }}" alt="clients" class="img-fluid"></div>
                            <p>Arch, India</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section> -->
<!--End Clients-->
<!-- Start Badges
<section class="badges-section pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading w-tdxt">
                    <span>WE MAKE RELATIONSHIPS</span>
                    <h2>Ranked as #1 Top Web & App Development Companies</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 col-6 wow fadeIn" data-wow-delay=".2s">
                <div class="badges-content">
                    <img src="{{ asset('newTemp/images/about/badges-a.png') }}" alt="budges"  class="img-fluid">
                    <p>ABC DEF Industry Leader</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 wow fadeIn" data-wow-delay=".4s">
                <div class="badges-content">
                    <img src="{{ asset('newTemp/images/about/badges-b.png') }}" alt="budges"  class="img-fluid">
                    <p>Best eCommerce Development Company</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 wow fadeIn" data-wow-delay=".6s">
                <div class="badges-content">
                    <img src="{{ asset('newTemp/images/about/badges-c.png') }}" alt="budges"  class="img-fluid">
                    <p>ABC DEF High Performer Winner</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-6 wow fadeIn" data-wow-delay=".8s">
                <div class="badges-content">
                    <img src="{{ asset('newTemp/images/about/badges-d.png') }}" alt="budges"  class="img-fluid">
                    <p>Top App Developer 2019-20</p>
                </div>
            </div>
        </div>
        <div class="-cta-btn mt70">
            <div class="free-cta-title v-center wow fadeInUp" data-wow-delay="1s">
                <p>We <span>Promise.</span> We <span>Deliver.</span></p>
                <a href="#" class="btn-main bg-btn2 lnk">Let's Work Together
                    <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
            </div>
        </div>
    </div>
</section> -->
<!--End Badges-->
<!--Start work-category-->
<section class="work-category pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading ptag">
                    <span>We Have Worked Across Multiple Industries</span>
                    <h2>Industries We Serve</h2>
                    <p>As a trusted software development company,
                     we provide custom web and mobile solutions across diverse industries, ensuring performance, security and scalability</p>
                </div>
            </div>
        </div>
        <div class="row mt30">
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="0.1s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/house.svg') }}" alt="img">
                    <h6>Real estate</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="0.3s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/travel-case.svg') }}" alt="img">
                    <h6>Tour &amp; Travels</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="0.5s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/video-tutorials.svg') }}" alt="img">
                    <h6>Education</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="0.7s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/taxi.svg') }}" alt="img">
                    <h6>Transport</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="0.9s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/event.svg') }}" alt="img">
                    <h6>Event</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="1.1s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/smartphone.svg') }}" alt="img">
                    <h6>eCommerce</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="1.3s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/joystick.svg') }}" alt="img">
                    <h6>Game</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="1.5s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/healthcare.svg') }}" alt="img">
                    <h6>Healthcare</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="1.7s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/money-growth.svg') }}" alt="img">
                    <h6>Finance</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="1.9s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/baker.svg') }}" alt="img">
                    <h6>Restaurant</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="2.1s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/mobile-app.svg') }}" alt="img">
                    <h6>On-Demand</h6>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-6 wow fadeIn" data-wow-delay="2.3s">
                <div class="industry-workfor hoshd"><img src="{{ asset('newTemp/images/icons/groceries.svg') }}" alt="img">
                    <h6>Grocery</h6>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End  work-category-->
<!--Start CTA-->
<section class="cta-area pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading">
                    <span>Your Trusted Partner for Custom Software & Digital Solutions</span>
                    <h2>From web development and mobile apps to UI/UX design and enterprise software, we deliver secure, scalable solutions that drive real business growth.</h2>
                    <a href="javascript:void(0)" class="btn-outline">Schedule a Free Consultation <i class="fas fa-chevron-right fa-icon"></i></a>
                    <p class="cta-call">Or call us now <a href="tel:+1234567890"><i class="fas fa-phone-alt"></i> (123) 456 7890</a></p>
                </div>
            </div>
        </div>
    </div>
    <div class="shape shape-a1"><img src="{{ asset('newTemp/images/shape/shape-3.svg') }}" alt="shape"/></div>
    <div class="shape shape-a2"><img src="{{ asset('newTemp/images/shape/shape-4.svg') }}" alt="shape"/></div>
    <div class="shape shape-a3"><img src="{{ asset('newTemp/images/shape/shape-13.svg') }}" alt="shape"/></div>
    <div class="shape shape-a4"><img src="{{ asset('newTemp/images/shape/shape-11.svg') }}" alt="shape"/></div>
</section>
<!--End CTA-->
<!--Start Testinomial-->
<section class="testinomial-section-app bg-none pad-tb" id="review">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="common-heading text-l">
                    <span>What our clients say about T&A IT SOLUTIONS.</span>
                    <h2>Over 1200+ Satisfied Clients and Growing</h2>
                </div>
                <div class="review-title-ref mt40">
                    <h4>Read More Reviews</h4>
                </div>
                <div class="row mt30 justify-content-center">
                    <a href="#" target="blank" class="wow fadeIn col-lg-4 col-4" data-wow-delay=".2s"><img src="{{ asset('newTemp/images/about/reviews-icon-1.png') }}" alt="review" class="img-fluid"></a>
                    <a href="#" target="blank" class="wow fadeIn col-lg-4 col-4" data-wow-delay=".4s"><img src="{{ asset('newTemp/images/about/reviews-icon-2.png') }}" alt="review" class="img-fluid"></a>
                    <a href="#" target="blank" class="wow fadeIn col-lg-4 col-4" data-wow-delay=".6s"><img src="{{ asset('newTemp/images/about/reviews-icon-3.png') }}" alt="review" class="img-fluid"></a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="pl50">
                    <div class="shape shape-a1"><img src="{{ asset('newTemp/images/shape/shape-3.svg') }}" alt="shape"></div>
                    <div class="testimonial-card-a tcd owl-carousel">
                        <div class="testimonial-card">
                            <div class="tt-text">
                                <p>“T&A IT Solutions has been an excellent software development company to work with. As our software development partner, they delivered high-quality, reliable, and future-ready solutions. Their team understands business needs, communicates clearly, and ensures projects are completed on time. We highly recommend them for anyone looking for practical and scalable software solutions.”</p>
                            </div>
                            <div class="client-thumbs mt30">
                                <div class="media v-center upset">
                                    <div class="user-image bdr-radius"><img src="{{ asset('newTemp/images/user-thumb/girl.jpg') }}" alt="girl" class="img-fluid rounded-circle" /></div>
                                    <div class="media-body user-info v-center">
                                        <h5>Mike Smith</h5>
                                        <p>Founder at Itawa Real eState</p>
                                        <i class="fas fa-quote-right posiqut"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="testimonial-card">
                            <div class="tt-text">
                                <p>
“Working with T&A IT Solutions was a great experience for us. From the initial discussion to final delivery, their team was responsive, transparent, and easy to work with. They took the time to understand our business needs and delivered exactly what we were looking for. The quality of work and ongoing support have been excellent, and we truly value them as a long-term technology partner.”
</p>
                            </div>
                            <div class="client-thumbs mt30">
                                <div class="media v-center upset">
                                    <div class="user-image bdr-radius"><img src="{{ asset('newTemp/images/user-thumb/girl.jpg') }}" alt="girl" class="img-fluid rounded-circle" /></div>
                                    <div class="media-body user-info v-center">
                                        <h5>Mike Smith</h5>
                                        <p>Founder at Itawa Real eState</p>
                                        <i class="fas fa-quote-right posiqut"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Testinomial-->

<!--Start Location-->
{{-- <section class="our-office pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading">
                    <span>Our Locations</span>
                    <h2>Our Office</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-sm-6 shape-loc wow fadeIn" data-wow-delay=".2s">
                <div class="office-card hoshd">
                    <div class="landscp">
                        <img src="{{ asset('newTemp/images/location/sydeny.png') }}" alt="location" class="img-fluid" />
                    </div>
                    <div class="info-text-div">
                        <h4>India</h4>
                        <h6 class="mt10">Registered Office</h6>
                        <p>232, 21st East Street, Kamaraj Nagar, Jaipur, Rajasthan 303030</p>
                        <ul class="-address-list mt10">
                            <li><a href="mailto:info@businessname.com"><i class="fas fa-envelope"></i> info@businessname.com</a></li>
                            <li><a href="tel:+10000000000"><i class="fas fa-phone-alt"></i> +1 0000 000 000</a> </li>
                        </ul>
                        
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 shape-loc wow fadeIn" data-wow-delay=".4s">
                <div class="office-card hoshd">
                    <div class="landscp">
                        <img src="{{ asset('newTemp/images/location/rome.png') }}" alt="location" class="img-fluid" />
                    </div>
                    <div class="info-text-div">
                        <h4>Italy</h4>
                        <h6 class="mt10">Registered Office</h6>
                        <p>9988 Piazzetta Scalette Rubiani 99, Rome, 84090</p>
                        <ul class="-address-list mt10">
                            <li><a href="mailto:info@businessname.com"><i class="fas fa-envelope"></i> info@businessname.com</a></li>
                            <li><a href="tel:+10000000000"><i class="fas fa-phone-alt"></i> +1 0000 000 000</a> </li>
                        </ul>
                        
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 shape-loc wow fadeIn" data-wow-delay=".6s">
                <div class="office-card hoshd">
                    <div class="landscp">
                        <img src="{{ asset('newTemp/images/location/newyork.png') }}" alt="location" class="img-fluid" />
                    </div>
                    <div class="info-text-div">
                        <h4>Paris</h4>
                        <h6 class="mt10">Registered Office</h6>
                        <p>603 FA Forest Avenue, New York, USA 10021</p>
                        <ul class="-address-list mt10">
                            <li><a href="mailto:info@businessname.com"><i class="fas fa-envelope"></i> info@businessname.com</a></li>
                            <li><a href="tel:+10000000000"><i class="fas fa-phone-alt"></i> +1 0000 000 000</a> </li>
                        </ul>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<!--End Location-->

@endsection
