@extends('newTemp.layout.main')
@section('title', 'Services - T&A IT SOLUTIONS')
@section('content')
<!--Breadcrumb Area-->
<section class="breadcrumb-areav2" data-background="{{ asset('newTemp/images/banner/6.jpg') }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="bread-titlev2">
                    <h1 class="wow fadeInUp text-light" data-wow-delay=".2s"> Looking for a Premium and Creative Website Design?</h1>
                    <p class="mt20 wow fadeInUp text-light" data-wow-delay=".4s"> We craft visually stunning and highly functional websites that capture attention and deliver an exceptional user experience.</p>
                    <a href="{{ route('contact') }}" class="btn-main bg-btn2 lnk mt20 wow zoomInDown" data-wow-delay=".6s">Get Quote <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="statistics-wrap bg-gradient5">
    <div class="container">
        <div class="row small t-ctr mt0">
            <div class="col-lg-3 col-sm-6">
                <div class="statistics">
                    <div class="statistics-img">
                        <img src="{{ asset('newTemp/images/icons/deal.svg') }}" alt="happy" class="img-fluid">
                    </div>
                    <div class="statnumb">
                        <span class="counter">450</span>
                        <p>Happy Clients</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="statistics">
                    <div class="statistics-img">
                        <img src="{{ asset('newTemp/images/icons/computers.svg') }}" alt="project" class="img-fluid">
                    </div>
                    <div class="statnumb counter-number">
                        <span class="counter">48</span><span>k</span>
                        <p>Projects Done</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="statistics">
                    <div class="statistics-img">
                        <img src="{{ asset('newTemp/images/icons/worker.svg') }}" alt="work" class="img-fluid">
                    </div>
                    <div class="statnumb">
                        <span class="counter">95</span><span>k</span>
                        <p>Hours Worked</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6">
                <div class="statistics mb0">
                    <div class="statistics-img">
                        <img src="{{ asset('newTemp/images/icons/customer-service.svg') }}" alt="support" class="img-fluid">
                    </div>
                    <div class="statnumb">
                        <span class="counter">24</span><span>/</span><span class="counter">7</span>
                        <p>Support Available</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--End Hero-->
<!--Start About-->
<section class="service pad-tb">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="image-block upset bg-shape wow fadeIn">
                    <img src="{{ asset('newTemp/images/about/square-image-1.jpg') }}" alt="image" class="img-fluid" />
                </div>
            </div>
            <div class="col-lg-8 block-1">
                <div class="common-heading text-l pl25">
                    <span>Overview</span>
                    <h2>Custom Software Engineering</h2>
                    <p>We provide custom software engineering services designed to match specific business requirements. Our team builds secure, scalable, and high-performance software that improves operations and supports long-term growth.</p>
                    <br>
                    <h2>Capabilities include:</h2>
                    <p>Web and mobile application development, enterprise software solutions, cloud and SaaS applications, system integration and migration, and ongoing maintenance and technical support delivered through a structured development approach.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End About-->
<!--Start Tech-->
<div class="techonology-used-">
    <div class="container">
        <ul class="h-scroll tech-icons">
            <li><a href="#"><img src="{{ asset('newTemp/images/icons/stack-icon1.png') }}" alt="icon"></a></li>
            <li><a href="#"><img src="{{ asset('newTemp/images/icons/stack-icon3.png') }}" alt="icon"></a></li>
            <li><a href="#"><img src="{{ asset('newTemp/images/icons/stack-icon4.png') }}" alt="icon"></a></li>
            <li><a href="#"><img src="{{ asset('newTemp/images/icons/stack-icon5.png') }}" alt="icon"></a></li>
            <li><a href="#"><img src="{{ asset('newTemp/images/icons/stack-icon6.png') }}" alt="icon"></a></li>
            <li><a href="#"><img src="{{ asset('newTemp/images/icons/stack-icon7.png') }}" alt="icon"></a></li>
            <li><a href="#"><img src="{{ asset('newTemp/images/icons/stack-icon8.png') }}" alt="icon"></a></li>
        </ul>
    </div>
</div>
<!--End Tech-->
<!--Start Service-->
<section class="service-block bg-gradient6 pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="common-heading ptag">
                    <span>Service</span>
                    <h2>Our Services</h2>
                    <p class="mb30">Delivering reliable and scalable software solutions that support business growth and long-term success.</p>
                </div>
            </div>
        </div>
        <div class="row upset link-hover">
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay=".2s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/logo-and-branding.svg') }}" alt="service" class="img-fluid" /></div>
                    <h4>Web & Platform Development</h4>
                    <p>We design and develop responsive, user-friendly web platforms that support business operations, improve performance, and deliver consistent digital experiences.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay=".4s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service2.svg') }}" alt="service" class="img-fluid" /></div>
                    <h4>Custom Software Engineering</h4>
                    <p>We develop tailored software solutions that address unique business requirements, ensuring security, scalability, and high performance throughout the development process.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay=".6s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service3.svg') }}" alt="service" class="img-fluid" /></div>
                    <h4>Mobile Application Engineering</h4>
                    <p> We create intuitive mobile applications for iOS and Android, delivering seamless experiences that enhance engagement and meet business goals.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay=".8s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service4.svg') }}" alt="service" class="img-fluid" /></div>
                    <h4>Cloud Solutions & Integration</h4>
                    <p>We provide cloud migration, cloud-native development, system integration, and infrastructure optimization to deliver scalable, efficient, and agile software solutions.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay="1s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service5.svg') }}" alt="service" class="img-fluid" /></div>
                    <h4>Managed Services & Support</h4>
                    <p>We offer proactive monitoring, maintenance, security updates, and continuous optimization to ensure long-term stability and high performance of your software solutions.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay="1.2s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service6.svg') }}" alt="service" class="img-fluid" /></div>
                    <h4>Website Redesign Service</h4>
                    <p>We provide website redesign services that improve UI/UX, responsiveness, performance, and functionality to deliver effective and measurable software solutions for business growth.</p>
                </div>
            </div>
        </div>
        <div class="-cta-btn mt70">
            <div class="free-cta-title v-center wow zoomInDown" data-wow-delay="1.3s">
                <p>Hire a <span>Dedicated Developer</span></p>
                <a href="#" class="btn-main bg-btn2 lnk">Hire Now<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
            </div>
        </div>
    </div>
</section>
<!--End Service-->
<!--Start Process-->
<section class="service-block pad-tb light-dark">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading ptag">
                    <span>Process</span>
                    <h2>Our Software Development Process</h2>
                    <p>Our development process follows a proven approach. We start by understanding your business needs and create a detailed project plan for successful execution.</p>
                </div>
            </div>
        </div>
        <div class="row upset justify-content-center mt60">
            <div class="col-lg-4 v-center order1">
                <div class="image-block1">
                    <img src="{{ asset('newTemp/images/process/process-1.jpg') }}" alt="Process" class="img-fluid" />
                </div>
            </div>
            <div class="col-lg-7 v-center order2">
                <div class="ps-block">
                    <span>1</span>
                    <h3>Requirement Gathering</h3>
                    <p> We gather detailed business and technical requirements to ensure software solutions are aligned with your goals, scalable, and designed for optimal performance.</p>
                </div>
            </div>
        </div>
        <div class="row upset justify-content-center mt60">
            <div class="col-lg-7 v-center order2">
                <div class="ps-block">
                    <span>2</span>
                    <h3>Prototype</h3>
                    <p>In this phase, we create a working model of the software to validate functionality, design, and workflow. It ensures the solution meets requirements and performs reliably before full-scale development.</p>
                </div>
            </div>
            <div class="col-lg-4 v-center order1">
                <div class="image-block1">
                    <img src="{{ asset('newTemp/images/process/process-2.jpg') }}" alt="Process" class="img-fluid" />
                </div>
            </div>
        </div>
        <div class="row upset justify-content-center mt60">
            <div class="col-lg-4 v-center order1">
                <div class="image-block1">
                    <img src="{{ asset('newTemp/images/process/process-3.jpg') }}" alt="Process" class="img-fluid" />
                </div>
            </div>
            <div class="col-lg-7 v-center order2">
                <div class="ps-block">
                    <span>3</span>
                    <h3>Deployment</h3>
                    <p>After launch, we ensure continuous support and maintenance to keep the software secure, updated, and performing optimally. Regular updates, bug fixes, and performance monitoring maintain reliability and adapt to changing business requirements</p>
                </div>
            </div>
        </div>
        <div class="row upset justify-content-center mt60">
            <div class="col-lg-7 v-center order2">
                <div class="ps-block">
                    <span>4</span>
                    <h3>Support & Maintenance</h3>
                    <p>We provide comprehensive support and maintenance services to ensure your software remains secure, efficient, and up-to-date. Our team monitors performance, resolves issues promptly, implements updates, and optimizes systems to keep your software running smoothly. This ongoing care ensures reliability, extends the software’s lifespan, and allows your business to adapt to evolving needs without disruptions.</p>
                </div>
            </div>
            <div class="col-lg-4 v-center order1">
                <div class="image-block1">
                    <img src="{{ asset('newTemp/images/process/process-4.jpg') }}" alt="Process" class="img-fluid" />
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Process-->
<!--Start Why Choose-->
<section class="service-block pad-tb bg-gradient7">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading ptag">
                    <span>We Deliver Our Best</span>
                    <h2>Why Choose T&A IT SOLUTIONS</h2>
                    <p class="mb30">We focus on understanding your business requirements and delivering practical, reliable software solutions that drive real results.</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-sm-6 mt30  wow fadeIn" data-wow-delay=".2s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/teama.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Reliable Service. In House Team</h4>
                        <p>T&A IT Solutions delivers dependable software development with a skilled in-house team. Keeping all work in-house ensures quality, consistency, and smooth communication throughout every project.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay=".5s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/link.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Trusted by People Like You</h4>
                        <p>T&A IT Solutions is trusted by businesses for delivering reliable, scalable software solutions that meet real needs, enhance performance, improve efficiency, ensure quality, support innovation, and drive long-term growth.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay=".8s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/tech.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Complete Technical Competency</h4>
                        <p>T&A IT Solutions provides full technical expertise across all stages of software development, delivering secure, robust, and high-performing solutions tailored to your business needs.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.1s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/hi.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Friendly & Cordial in Nature</h4>
                        <p>T&A IT Solutions builds strong client relationships with an approachable, communicative, and collaborative team for a smooth software development experience.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.4s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/badge.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Excellent Quality Delivered on Time</h4>
                        <p>T&A IT Solutions ensures high-quality software solutions are delivered on schedule, combining skilled teams and a structured process for reliable performance</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.7s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/tin.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Effective & Continuous Communication</h4>
                        <p>T&A IT Solutions keeps clients informed and aligned through clear, ongoing communication and regular updates throughout the development process.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="-cta-btn mt70">
            <div class="free-cta-title v-center wow zoomInDown" data-wow-delay="1.8s">
                <p>Let's Start a <span>New Project</span> Together</p>
                <a href="#" class="btn-main bg-btn2 lnk">Inquire Now<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
            </div>
        </div>
    </div>
</section>
<!--End Why Choose-->
<!-- languagesSection-->
<section class="hero-section">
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
            <div class="tech-icon">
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
<!--Stat Projects-->
<section class="featured-project pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="common-heading ptag">
                    <span>Our Projects</span>
                    <h2>Some of Our Works</h2>
                    <p class="mb0">We use modern software technologies to build reliable development solutions that support different business needs and help companies grow efficiently.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 wow fadeInUp" data-wow-delay=".2s">
                <div class="isotope_item hover-scale">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-1.jpg') }}" alt="portfolio" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info">
                        <h4><a href="#">Creative </a></h4>
                        <p>ios, design</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay=".4s">
                <div class="isotope_item hover-scale">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-2.jpg') }}" alt="portfolio" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info">
                        <h4><a href="#">Brochure Design</a></h4>
                        <p>Graphic, Print</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay=".6s">
                <div class="isotope_item hover-scale">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-3.jpg') }}" alt="portfolio" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info">
                        <h4><a href="#">Ecommerce Development</a></h4>
                        <p>Web application</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay=".8s">
                <div class="isotope_item hover-scale">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-4.jpg') }}" alt="portfolio" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info">
                        <h4><a href="#">Icon Pack</a></h4>
                        <p>Android & iOs, Design</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="1s">
                <div class="isotope_item hover-scale">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-5.jpg') }}" alt="portfolio" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info">
                        <h4><a href="#">Smart Watch</a></h4>
                        <p>UI/UX Design</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="1.2s">
                <div class="isotope_item hover-scale">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-6.jpg') }}" alt="portfolio" class="img-fluid" /> </a>
                    </div>
                    <div class="item-info">
                        <h4><a href="#">Brochure Design</a></h4>
                        <p>Graphic, Print</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 maga-btn mt60">
                <a href="javascript:void(0)" class="btn-outline">View More Projects <i class="fas fa-chevron-right fa-icon"></i></a>
            </div>
        </div>
    </div>
</section>
<!--End Projects-->
<!--Start reveiws-->
<section class="reviews-block bg-gradient5 pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading ptag">
                    <span>Service Testimonials</span>
                    <h2>Client Speaks</h2>
                    <p class="mb30">Check our customers success stories.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mt30">
                <div class="reviews-card pr-shadow">
                    <div class="row v-center">
                        <div class="col"> <span class="revbx-lr"><i class="fas fa-quote-left"></i></span> </div>
                        <div class="col"> <span class="revbx-rl"><img src="{{ asset('newTemp/images/client/envato.png') }}" alt="review service logo"></span> </div>
                    </div>
                    <div class="review-text">
                        <p>“T&A IT Solutions delivered our software project on time with excellent quality. Their team understood our needs and provided practical, scalable solutions.”</p>
                    </div>
                    <div class="-client-details-">
                        <div class="reviewer-text">
                            <h4>Sue Vaneer</h4>
                            <p>CEO <small>BrightTech Solutions</small></p>
                            <div class="star-rate">
                                <ul>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt30">
                <div class="reviews-card pr-shadow">
                    <div class="row v-center">
                        <div class="col"> <span class="revbx-lr"><i class="fas fa-quote-left"></i></span> </div>
                        <div class="col"> <span class="revbx-rl"><img src="{{ asset('newTemp/images/client/envato.png') }}" alt="review service logo"></span> </div>
                    </div>
                    <div class="review-text">
                        <p>“Working with T&A IT Solutions was seamless. Their professionalism, clear communication, and technical expertise made them a reliable partner for our development needs.”</p>
                    </div>
                    <div class="-client-details-">
                        <div class="reviewer-text">
                            <h4>Don Stairs</h4>
                            <p>Founder, <small>EcomMar</small></p>
                            <div class="star-rate">
                                <ul>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt30">
                <div class="reviews-card pr-shadow">
                    <div class="row v-center">
                        <div class="col"> <span class="revbx-lr"><i class="fas fa-quote-left"></i></span> </div>
                        <div class="col"> <span class="revbx-rl"><img src="{{ asset('newTemp/images/client/envato.png') }}" alt="review service logo"></span> </div>
                    </div>
                    <div class="review-text">
                        <p>“We are impressed with T&A IT Solutions’ ability to turn our ideas into functional software. Their team is skilled, responsive, and committed to delivering results that matter.”</p>
                    </div>
                    <div class="-client-details-">
                        <div class="reviewer-text">
                            <h4>Russ L. Rogers</h4>
                            <p>Business Owner, <small>HealthPlus</small></p>
                            <div class="star-rate">
                                <ul>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)" class="chked"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                    <li> <a href="javascript:void(0)"><i class="fas fa-star" aria-hidden="true"></i></a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End reviews-->
<!--Start CTA-->
<section class="cta-area pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading">
                    <span>Let's work together</span>
                    <h2>We Love to Listen to Your Requirements</h2>
                    <a href="javascript:void(0)" class="btn-outline">Estimate Project <i class="fas fa-chevron-right fa-icon"></i></a>
                    <p class="cta-call">Or call us now <a href="tel:+1234567890"><i class="fas fa-phone-alt"></i> (123) 456 7890</a></p>
                </div>
            </div>
        </div>
    </div>
    <div class="shape shape-a1"><img src="{{ asset('newTemp/images/shape/shape-3.svg') }}" alt="shape" /></div>
    <div class="shape shape-a2"><img src="{{ asset('newTemp/images/shape/shape-4.svg') }}" alt="shape" /></div>
    <div class="shape shape-a3"><img src="{{ asset('newTemp/images/shape/shape-13.svg') }}" alt="shape" /></div>
    <div class="shape shape-a4"><img src="{{ asset('newTemp/images/shape/shape-11.svg') }}" alt="shape" /></div>
</section>
<!--End CTA-->

@endsection