@extends('newTemp.layout.main')

@section('title', 'About - T&A IT SOLUTIONS')

@section('content')

    <!--Breadcrumb Area-->
    <section class="breadcrumb-area banner-4 text-l banner-1">
        <div class="text-block">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="bread-titlev2">
                            <h1 class="wow fadeInUp text-light" data-wow-delay=".2s">Who We Are</h1>
                            <p class="mt20 wow fadeInUp text-light" data-wow-delay=".4s">T&A IT Solutions was founded to help
                                organizations navigate digital complexity with clarity and confidence. Our team brings
                                together strategists, engineers, and designers who share a passion for building robust
                                technology solutions that solve real business challenges.</p>
                            <a href="{{ route('contact') }}" class="btn-main bg-btn2 lnk mt20 wow zoomInDown"
                                data-wow-delay=".6s">Get Quote <i class="fas fa-chevron-right fa-icon"></i><span
                                    class="circle"></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Breadcrumb Area-->
    <!--Start About-->
    <section class="about-agencys pad-tb block-1">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 v-center">
                    <div class="image-block upset bg-shape wow fadeIn">
                        <img src="{{ asset('newTemp/images/about/cheerful-businessman.jpg') }}"
                            alt="about us T&A IT SOLUTIONS" class="img-fluid" />
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="common-heading text-l">
                        <span>Chairman's message</span>
                        <h2 class="mb0">Who We Are</h2>
                        <p class="pt20"><i class="fas fa-quote-left"></i> T&A IT Solutions was founded to help organizations manage digital challenges with clarity and confidence. Our team brings together
                         strategists, engineers, and designers who are passionate about creating robust software solutions that address real business needs.
                         <br>
                        We are driven by purpose, innovation, and a 
                        strong commitment to deliver reliable software
                        solutions that support real business needs worldwide. <i class="fas fa-quote-right"></i> </p>
                        <a href="#" class="btn-main bg-btn3 lnk mt30">Meet Our Team <i
                                class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End About-->

    <!--Start Mission Vision-->
    <section class="missionvision dark-bg4 pad-tb bg-gradient3">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12">
                    <h2>We are driven by purpose, innovation and commitment to deliver meaningful technology solutions for businesses worldwide.</h2>
                </div>
            </div>
            <div class="row mt30">
                <div class="col-lg-6 col-sm-12 mt30">
                    <div class="s-block2">
                        <div class="card-icon"><img src="{{ asset('newTemp/images/icons/vision.png') }}" alt="icon"
                                class="w80 mb20"></div>
                        <h3>Our Vision</h3>
                        <p class="mt15">To become a trusted global partner by delivering reliable and scalable software solutions that help businesses grow, adapt, and succeed in a changing digital environment</p>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12 mt30">
                    <div class="s-block2">
                        <div class="card-icon"><img src="{{ asset('newTemp/images/icons/mountain.png') }}" alt="icon"
                                class="w80 mb20"></div>
                        <h3>Our Mission</h3>
                        <p class="mt15">To turn business ideas into reliable software products using modern technology, while ensuring quality, clear communication, and long-term client success.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Mission Vision-->

    <!--Start About Features-->
    <section class="about-agencys pad-tb block-1">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="common-heading">
                        <span>Our Principles</span>
                        <h2>Our Principles</h2>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center niwaxgap40">
                <div class="col-lg-5 v-center order1">
                    <div class="image-block">
                        <img src="{{ asset('newTemp/images/about/leadership.jpg') }}" alt="about us T&A IT SOLUTIONS"
                            class="img-fluid" />
                    </div>
                </div>

                <div class="col-lg-5 v-center order2">
                    <div class="common-heading text-l">
                        <ul>
                            <li><strong>Client-focused delivery</strong></li>
                            <li><strong>Quality-driven development</strong></li>
                            <li><strong>Clear and transparent communication</strong></li>
                            <li><strong>Scalable and practical solutions</strong></li>
                            <li><strong>Continuous improvement</strong></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center niwaxgap40 mt60">
                <div class="col-lg-5 v-center order2">
                    <div class="common-heading text-l">
                        <span>Strength</span>
                        <h2 class="mb20">Team Collaboration</h2>
                        <p>Our strength is strong teamwork and shared responsibility. Developers, designers, and planners work closely together to build reliable software, solve problems efficiently, and deliver solutions that meet real business goals.</p>
                    </div>
                </div>

                <div class="col-lg-5 v-center order1">
                    <div class="image-block">
                        <img src="{{ asset('newTemp/images/about/collaboration.jpg') }}" alt="about us T&A IT SOLUTIONS"
                            class="img-fluid" />
                    </div>
                </div>
            </div>

            <div class="row justify-content-center niwaxgap40 mt60">

                <div class="col-lg-5 v-center order1">
                    <div class="image-block">
                        <img src="{{ asset('newTemp/images/about/transparency.jpg') }}" alt="about us T&A IT SOLUTIONS"
                            class="img-fluid" />
                    </div>
                </div>

                <div class="col-lg-5 v-center order2">
                    <div class="common-heading text-l">
                        <span>Quality</span>
                        <h2 class="mb20">Transparency & Integrity</h2>
                        <p> We believe trust is built through honesty and clear communication. We provide regular updates, follow ethical practices, and ensure reliability at every stage of software delivery.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!--End About Features-->
    <!--Start why-choose-->
    <section class="why-choose pad-tb">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="common-heading">
                        <span>We Are Awesome</span>
                        <h2 class="mb30">Why Choose T&A IT SOLUTIONS</h2>
                    </div>
                </div>
            </div>
            <div class="row upset">
                <div class="col-lg-3 col-sm-6 mt30">
                    <div class="s-block up-hor">
                        <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/research.svg') }}" alt="service"
                                class="img-fluid" /></div>
                        <h4>Reasearch and Analysis</h4>
                        <p> We begin every project with detailed research and analysis to understand business goals, user requirements, and technical needs, ensuring the right development approach from the start.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mt30">
                    <div class="s-block up-hor">
                        <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/chat.svg') }}" alt="service"
                                class="img-fluid" /></div>
                        <h4>Negotiation and power</h4>
                        <p> We offer flexible engagement models and cost-effective solutions, giving clients clear control over scope, transparent pricing, and informed decisions throughout the development process.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mt30">
                    <div class="s-block up-hor">
                        <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/monitor.svg') }}"
                                alt="service" class="img-fluid" /></div>
                        <h4>Creative and innovative solutions</h4>
                        <p>Our team applies creative thinking and modern technologies to build practical and scalable software solutions that meet current needs and support future business growth.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mt30">
                    <div class="s-block up-hor">
                        <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/trasparency.svg') }}"
                                alt="service" class="img-fluid" /></div>
                        <h4>Trasparency and ease of work</h4>
                        <p>We follow clear communication, proper documentation, and simple processes to ensure smooth collaboration, efficient development, and full visibility throughout the project.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End why-choose-->
    <!--Start timeline-->
    <section class="niwaxcompanytimeline pad-tb">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="common-heading">
                        <span>The Time Machine</span>
                        <h2>A Timeline of Our Journey</h2>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="timeline">
                        <div class="timeline-row niwaxcnnt1">
                            <div class="timeline-time">
                                Establishment<small>2005</small>
                            </div>
                            <div class="timeline-content">
                                <h4>The Company Born</h4>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s, when an unknown
                                    printer took a galley of type and scrambled it to make a type specimen book. </p>
                            </div>
                        </div>
                        <div class="timeline-row niwaxcnnt2">
                            <div class="timeline-time">
                                New Office<small>2006</small>
                            </div>
                            <div class="timeline-content">
                                <h4>New Workspace</h4>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s, when an unknown
                                    printer took a galley of type and scrambled it to make a type specimen book. </p>
                            </div>
                        </div>
                        <div class="timeline-row niwaxcnnt1">
                            <div class="timeline-time">
                                New Horizons<small>2008</small>
                            </div>
                            <div class="timeline-content">
                                <h4>New Horizons</h4>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s, when an unknown
                                    printer took a galley of type and scrambled it to make a type specimen book. </p>
                            </div>
                        </div>
                        <div class="timeline-row niwaxcnnt2">
                            <div class="timeline-time">
                                Growing Teams<small>2010</small>
                            </div>
                            <div class="timeline-content">
                                <h4>We are 2500 and growing</h4>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s, when an unknown
                                    printer took a galley of type and scrambled it to make a type specimen book. </p>
                            </div>
                        </div>
                        <div class="timeline-row niwaxcnnt1">
                            <div class="timeline-time">
                                Happy Clients<small>2011</small>
                            </div>
                            <div class="timeline-content">
                                <h4>5K Happy Clients</h4>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s, when an unknown
                                    printer took a galley of type and scrambled it to make a type specimen book. </p>
                                <div class="thumbs">
                                    <img class="img-fluid rounded"
                                        src="{{ asset('newTemp/images/user-thumb/girl.jpg') }}" alt="T&A IT SOLUTIONS">
                                    <img class="img-fluid rounded"
                                        src="{{ asset('newTemp/images/user-thumb/girl2.jpg') }}" alt="T&A IT SOLUTIONS">
                                </div>
                            </div>
                        </div>
                        <div class="timeline-row niwaxcnnt2">
                            <div class="timeline-time">
                                Awards<small> 2014</small>
                            </div>
                            <div class="timeline-content">
                                <h4>Academy Sward for Best Company</h4>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s.</p>
                                <div class="thumbs">
                                    <img class="img-fluid rounded" src="{{ asset('newTemp/images/icons/badge.svg') }}"
                                        alt="T&A IT SOLUTIONS">
                                    <img class="img-fluid rounded" src="{{ asset('newTemp/images/icons/badge.svg') }}"
                                        alt="T&A IT SOLUTIONS">
                                </div>
                            </div>
                        </div>
                        <div class="timeline-row niwaxcnnt1">
                            <div class="timeline-time">
                                New Milestone<small>2020</small>
                            </div>
                            <div class="timeline-content">
                                <h4>A New Milestone Achieved</h4>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s.</p>
                            </div>
                        </div>
                        <div class="timeline-row niwaxcnnt1">
                            <div class="timeline-time">
                                Happy Clients<small>2021</small>
                            </div>
                            <div class="timeline-content">
                                <h4>5K Happy Clients</h4>
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum
                                    has been the industry's standard dummy text ever since the 1500s, when an unknown
                                    printer took a galley of type and scrambled it to make a type specimen book. </p>
                                <div class="thumbs">
                                    <img class="img-fluid rounded"
                                        src="{{ asset('newTemp/images/user-thumb/girl.jpg') }}" alt="T&A IT SOLUTIONS">
                                    <img class="img-fluid rounded"
                                        src="{{ asset('newTemp/images/user-thumb/girl2.jpg') }}" alt="T&A IT SOLUTIONS">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End timeline-->

    <!--Start Location-->
    <section class="our-office pad-tb">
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
                            <img src="{{ asset('newTemp/images/location/india-img.png') }}" alt="location"
                                class="img-fluid" />
                        </div>
                        <div class="info-text-div">
                            <h4>India</h4>
                            <h6 class="mt10">Registered Office</h6>
                            <p>232, 21st East Street, Kamaraj Nagar, Jaipur, Rajasthan 303030</p>
                            <ul class="-address-list mt10">
                                <li><a href="mailto:info@businessname.com"><i class="fas fa-envelope"></i>
                                        info@businessname.com</a></li>
                                <li><a href="tel:+10000000000"><i class="fas fa-phone-alt"></i> +1 0000 000 000</a> </li>
                            </ul>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-4 col-sm-6 shape-loc wow fadeIn" data-wow-delay=".4s">
                    <div class="office-card hoshd">
                        <div class="landscp">
                            <img src="{{ asset('newTemp/images/location/italy.png') }}" alt="location"
                                class="img-fluid" />
                        </div>
                        <div class="info-text-div">
                            <h4>Italy</h4>
                            <h6 class="mt10">Registered Office</h6>
                            <p>9988 Piazzetta Scalette Rubiani 99, Rome, 84090</p>
                            <ul class="-address-list mt10">
                                <li><a href="mailto:info@businessname.com"><i class="fas fa-envelope"></i>
                                        info@businessname.com</a></li>
                                <li><a href="tel:+10000000000"><i class="fas fa-phone-alt"></i> +1 0000 000 000</a> </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 shape-loc wow fadeIn" data-wow-delay=".6s">
                    <div class="office-card hoshd">
                        <div class="landscp">
                            <img src="{{ asset('newTemp/images/location/paris.png') }}" alt="location"
                                class="img-fluid" />
                        </div>
                        <div class="info-text-div">
                            <h4>Paris</h4>
                            <h6 class="mt10">Registered Office</h6>
                            <p>603 FA Forest Avenue, New York, USA 10021</p>
                            <ul class="-address-list mt10">
                                <li><a href="mailto:info@businessname.com"><i class="fas fa-envelope"></i>
                                        info@businessname.com</a></li>
                                <li><a href="tel:+10000000000"><i class="fas fa-phone-alt"></i> +1 0000 000 000</a> </li>
                            </ul>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
    <!--End Location-->

@endsection
