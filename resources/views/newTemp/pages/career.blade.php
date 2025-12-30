@extends('newTemp.layout.main')

@section('title', 'Services - T&A IT SOLUTIONS')

@section('content')

<!--Breadcrumb Area-->
<section class="breadcrumb-area banner-6">
    <div class="text-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="bread-titlev2">
                        <h1 class="wow fadeInUp text-light" data-wow-delay=".2s">Build Your Career with a Thriving Team</h1>
                        <p class="mt20 wow fadeInUp text-light" data-wow-delay=".4s">Learn, grow, and make an impact every day.</p>
                        <a href="{{ route('contact') }}" class="btn-main bg-btn2 lnk mt20 wow zoomInDown" data-wow-delay=".6s">Get Quote <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Breadcrumb Area-->
<!--Start About-->
<section class="about-agencys pad-tb block-1 dark-bg3">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-6">
                <div class="common-heading text-l">
                    <h2 class="mb20">Careers at T&A IT Solutions</h2>
                    <h3>Where Innovation Meets Opportunity</h3>
                    <p> We foster a culture of collaboration, growth, and continuous learning. At T&A IT Solutions, you’ll work on challenging software development projects that drive innovation and create real business impact.</p>
                    <a href="#jobs" class="btn-main bg-btn2 lnk mt30"> View Opening <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="image-block mb0 m-mt30">
                    <img src="{{ asset('newTemp/images/about/office-4.jpg') }}" alt="about" class="img-fluid" />
                </div>
            </div>
        </div>
    </div>
</section>
<!--End About-->
<!--Start Why Choose-->
<section class="service-block pad-tb bg-gradient7">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading ptag">
                    <span>Welcome to T&A IT SOLUTIONS</span>
                    <h2>Careers at T&A IT Solutions</h2>
                    <p class="mb30">Life at T&A IT Solutions is built on teamwork, learning, and respect. We create a positive environment where our team members grow, innovate, and contribute to meaningful software development projects.
                        <br>
                        Our Managing Directors provide strong leadership and clear direction, guiding teams to deliver high-quality, reliable software solutions. With a focus on strategy, client success, and technical excellence, they ensure projects drive long-term business value.
                    </p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-4 col-sm-6 mt30  wow fadeIn" data-wow-delay=".2s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/teama.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Innovation-driven work environment</h4>
                        <p>At T&A IT Solutions, we encourage creativity and innovation in software development, exploring modern technologies to deliver practical, cutting-edge solutions for real business challenges.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay=".5s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/link.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Exposure to global projects</h4>
                        <p>At T&A IT Solutions, our team works on software development projects for clients worldwide, gaining diverse experience and delivering solutions that meet international standards and business needs.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay=".8s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/tech.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Career growth & upskilling</h4>
                        <p>At T&A IT Solutions, we support continuous learning and skill development. Our team gains hands-on experience in software development, advancing their careers while staying updated with the latest technologies and industry practices.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.1s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/hi.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Collaborative culture</h4>
                        <p>At T&A IT Solutions, we promote a collaborative culture where developers, designers, and strategists work closely to ensure efficient problem-solving and high-quality software solutions.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.4s">
                <div class="s-block wide-sblock">
                    <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/badge.svg') }}" alt="service" class="img-fluid"></div>
                    <div class="s-block-content">
                        <h4>Work-life balance</h4>
                        <p>At T&A IT Solutions, we value a healthy work-life balance. Our flexible and supportive environment allows team members to excel in software development while maintaining personal well-being and productivity.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Why Choose-->
<!--Start Enquire Form-->
<section class="contact-page pad-tb" id="jobs">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading ptag">
                    <span>Jobs</span>
                    <h2>Open Roles</h2>
                    <!-- <p class="mb60">19 Dec 2025 Latest Jobs</p> -->
                </div>
            </div>
        </div>
        <div class
        
        ="row justify-content-center">
            <div class="col-lg-12">
                <div class="career-card-div">

                    <!-- {{--------------------------------- dynamic open roles ---------------------------------------------}} -->

                    <div class="container jobs-container">
                        <div class="row g-5">
                            @foreach($jobs as $job)
                            <div class="col-lg-4 col-md-6">
                                <div class="card job-card h-100 shadow-sm">
                                    <div class="card-body d-flex flex-column">

                                        <h5 class="card-title fw-bold">
                                            {{ $job->title }}
                                        </h5>

                                        <div class="job-info-item">
                                            <i class="fas fa-briefcase"></i>
                                            <span>{{ $job->experience }}</span>
                                        </div>

                                        <div class="job-info-item">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span>{{ $job->location }}</span>
                                        </div>

                                        <span class="job-type-badge">
                                            {{ ucfirst(str_replace('_', ' ', $job->type)) }}
                                        </span>

                                        <div class="mt-auto">
                                            <a href="{{ route('showJobDetails', $job->slug) }}" class="view-details-btn">
                                                View Details
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            @endforeach

                            @if($totalJobs > 9)
                            <div class="col-12 text-center mt-5">
                                <a href="{{ route('getAllJobs') }}" class="btn view-all-btn">
                                    View All Jobs
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
</section>
<!--End Enquire Form-->
<div class="popup-modals">
    <div class="modal" id="modalform">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="common-heading">
                        <h4 class="mt0 mb0">Apply Now</h4>
                    </div>
                    <button type="button" class="closes" data-bs-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body pt40 pb60">
                    <div class="form-block fdgn2">
                        <form id="contact-form" method="post" action="#">
                            <div class="fieldsets row">
                                <div class="col-md-6 form-group"><input id="form_name" type="text" name="name" placeholder="Enter your name *" required="required"> </div>
                                <div class="col-md-6 form-group"><input id="form_email" type="email" name="email" placeholder="Enter your email *" required="required"> </div>
                            </div>
                            <div class="fieldsets row">
                                <div class="col-md-6 form-group"><input id="form_phone" type="text" name="phone" placeholder="Enter your Phone No *" required="required"> </div>
                                <div class="col-md-6 form-group">
                                    <select id="form_need" name="need" required="required">
                                        <option value="">Select Post</option>
                                        <option value="Graphic Design">Graphic Design</option>
                                        <option value="Web Design">Web Design</option>
                                        <option value="App Design">App Design</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="fieldsets form-group"> <textarea id="form_message" name="message" placeholder="Message *" rows="4" required="required"></textarea> </div>
                            <div class="fieldsets- row">
                                <div class="col-md-12 form-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input mb0" id="customFile">
                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                    </div>
                                    <p><small>Please upload maximum 5 files Only pdf, docx and doc files.</small></p>
                                </div>
                            </div>
                            <div class="fieldsets mt20">
                                <button type="submit" class="lnk btn-main bg-btn">Submit Application<span class="circle"></span></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection