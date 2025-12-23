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
                    <img src="{{ asset('newTemp/images/about/square-image-1.jpg') }}" alt="image" class="img-fluid"/>
                </div>
            </div>
            <div class="col-lg-8 block-1">
                <div class="common-heading text-l pl25">
                    <span>Overview</span>
                    <h2>Custom Software Engineering</h2>
                    <p>We develop tailored software solutions that perfectly fit your business needs. Our team focuses on creating secure, scalable, and high-performance applications that streamline operations and drive growth.</p>
                    <br>
                    <h2>Capabilities include:</h2>
                    <p>Web & Mobile Application Development,Enterprise Software Solutions,Cloud & SaaS Applications, System Integration & Migration, Maintenance & Technical Support</p>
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
                    <p class="mb30">Delivering innovative and reliable IT solutions to help your business grow and succeed.</p>
                </div>
            </div>
        </div>
        <div class="row upset link-hover">
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay=".2s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/logo-and-branding.svg') }}" alt="service" class="img-fluid"/></div>
                    <h4>Web & Platform Development</h4>
                    <p>Our team creates responsive, user-friendly websites and platforms that enhance engagement and streamline digital operations.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay=".4s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service2.svg') }}" alt="service" class="img-fluid"/></div>
                    <h4>Custom Software Engineering</h4>
                    <p>We build tailored software solutions designed to meet your unique business needs, ensuring scalability, security, and high performance.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay=".6s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service3.svg') }}" alt="service" class="img-fluid"/></div>
                    <h4>Mobile Application Engineering</h4>
                    <p> We develop intuitive mobile apps across iOS and Android that provide seamless experiences and drive user satisfaction.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay=".8s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service4.svg') }}" alt="service" class="img-fluid"/></div>
                    <h4>Cloud Solutions & Integration</h4>
                    <p>Cloud migration, cloud-native development, system integration, and infrastructure optimization to improve agility and scalability.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay="1s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service5.svg') }}" alt="service" class="img-fluid"/></div>
                    <h4>Managed Services & Support</h4>
                    <p>Proactive monitoring, maintenance, security updates, and continuous optimization to ensure long-term stability and performance.</p>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt10 wow fadeInUp" data-wow-delay="1.2s">
                <div class="s-block">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/service6.svg') }}" alt="service" class="img-fluid"/></div>
                    <h4>Website Redesign Service</h4>
                    <p>Website redesign services that enhance UI/UX, responsiveness, performance, and SEO to deliver measurable business growth results.</p>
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
                    <h2>Our App Development Process</h2>
                    <p>Our design process follows a proven approach. We begin with a deep understanding of your needs and create a planning template.</p>
                </div>
            </div>
        </div>
        <div class="row upset justify-content-center mt60">
            <div class="col-lg-4 v-center order1">
                <div class="image-block1">
                    <img src="{{ asset('newTemp/images/process/process-1.jpg') }}" alt="Process" class="img-fluid"/>
                </div>
            </div>
            <div class="col-lg-7 v-center order2">
                <div class="ps-block">
                    <span>1</span>
                    <h3>Requirement Gathering</h3>
                    <p>Website redesign services that enhance UI/UX, responsiveness, performance, and SEO to deliver measurable business growth results.</p>
                </div>
            </div>
        </div>
        <div class="row upset justify-content-center mt60">
            <div class="col-lg-7 v-center order2">
                <div class="ps-block">
                    <span>2</span>
                    <h3>Prototype</h3>
                    <p>During deployment, we launch the application to the intended platforms, ensuring proper configuration, smooth installation, and full functionality. This phase guarantees that the app is ready for users and performs reliably in a real-world environment.</p>
                </div>
            </div>
            <div class="col-lg-4 v-center order1">
                <div class="image-block1">
                    <img src="{{ asset('newTemp/images/process/process-2.jpg') }}" alt="Process" class="img-fluid"/>
                </div>
            </div>
        </div>
        <div class="row upset justify-content-center mt60">
            <div class="col-lg-4 v-center order1">
                <div class="image-block1">
                    <img src="{{ asset('newTemp/images/process/process-3.jpg') }}" alt="Process" class="img-fluid"/>
                </div>
            </div>
            <div class="col-lg-7 v-center order2">
                <div class="ps-block">
                    <span>3</span>
                    <h3>Deployment</h3>
                    <p>After launch, we provide ongoing support and maintenance to ensure your app remains secure, up-to-date, and performs optimally. Regular updates, bug fixes, and performance monitoring help keep the application reliable and aligned with evolving business needs.</p>
                </div>
            </div>
        </div>
        <div class="row upset justify-content-center mt60">
            <div class="col-lg-7 v-center order2">
                <div class="ps-block">
                    <span>4</span>
                    <h3>Support & Maintenance</h3>
                    <p>Donec metus lorem, vulputate at sapien sit amet, auctor iaculis lorem. In vel hendrerit nisi. Vestibulum eget risus velit. Aliquam tristique libero at dui sodales, et placerat orci lobortis. Maecenas ipsum neque, elementum id dignissim et, imperdiet vitae mauris.</p>
                </div>
            </div>
            <div class="col-lg-4 v-center order1">
                <div class="image-block1">
                    <img src="{{ asset('newTemp/images/process/process-4.jpg') }}" alt="Process" class="img-fluid"/>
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
                    <p class="mb30">We focus on understanding your needs and delivering practical, reliable solutions that drive real results.</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-sm-6 mt30  wow fadeIn" data-wow-delay=".2s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/teama.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Reliable Service. In House Team</h4>
                        <p>We provide reliable IT services delivered by a dedicated in-house team, ensuring quality, consistency, and seamless project execution from start to finish.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay=".5s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/link.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Trusted by People Like You</h4>
                        <p>We are trusted by people like you for reliable services, transparent communication, and a strong commitment to delivering real business value consistently worldwide.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay=".8s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/tech.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Complete Technical Competency</h4>
                        <p>We deliver end-to-end technical expertise across modern technologies, enabling efficient development, seamless integration, and dependable performance.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.1s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/hi.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Friendly & Cordial in Nature</h4>
                        <p>We believe in building strong relationships through a friendly and approachable work culture,
                             making collaboration smooth, open and effective for our clients and teams.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.4s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/badge.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Excellent Quality Delivered on Time</h4>
                        <p>We are committed to delivering high-quality solutions within agreed timelines,
                             ensuring reliability, performance and complete client satisfaction on every project.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.7s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/tin.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Effective & Continuous Communication</h4>
                        <p>We ensure effective and continuous communication throughout the project,
                             keeping clients informed, aligned and confident at every stage of development.</p>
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
<!--Start Pricing-->
<section class="block-a1 pad-tb">
</section>
<!--End Pricing-->
<!--Stat Projects-->
<section class="featured-project pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="common-heading ptag">
                    <span>Our Projects</span>
                    <h2>Some of Our Works</h2>
                    <p class="mb0">We think big and have hands in all leading technology platforms to provide you wide array of services.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 wow fadeInUp" data-wow-delay=".2s">
                <div class="isotope_item hover-scale">
                    <div class="item-image">
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-1.jpg') }}" alt="portfolio" class="img-fluid"/> </a>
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
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-2.jpg') }}" alt="portfolio" class="img-fluid"/> </a>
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
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-3.jpg') }}" alt="portfolio" class="img-fluid"/> </a>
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
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-4.jpg') }}" alt="portfolio" class="img-fluid"/> </a>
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
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-5.jpg') }}" alt="portfolio" class="img-fluid"/> </a>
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
                        <a href="#"><img src="{{ asset('newTemp/images/portfolio/image-6.jpg') }}" alt="portfolio" class="img-fluid"/> </a>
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
                        <p>The T&A IT Solutions team understood our requirements well and provided a professional solution that made our daily work easier and better.</p>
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
                                    <li> <a href="javascript:void(0)" ><i class="fas fa-star" aria-hidden="true"></i></a> </li>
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
                        <p>From start to finish, the process was smooth and transparent. Their expertise helped us enhance efficiency and customer experience.</p>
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
                                    <li> <a href="javascript:void(0)" ><i class="fas fa-star" aria-hidden="true"></i></a> </li>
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
                        <p>The team at T&A IT Solutions was attentive and approachable. They transformed our ideas into a reliable and user-friendly platform.</p>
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
                                    <li> <a href="javascript:void(0)" ><i class="fas fa-star" aria-hidden="true"></i></a> </li>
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
    <div class="shape shape-a1"><img src="{{ asset('newTemp/images/shape/shape-3.svg') }}" alt="shape"/></div>
    <div class="shape shape-a2"><img src="{{ asset('newTemp/images/shape/shape-4.svg') }}" alt="shape"/></div>
    <div class="shape shape-a3"><img src="{{ asset('newTemp/images/shape/shape-13.svg') }}" alt="shape"/></div>
    <div class="shape shape-a4"><img src="{{ asset('newTemp/images/shape/shape-11.svg') }}" alt="shape"/></div>
</section>
<!--End CTA-->

@endsection
