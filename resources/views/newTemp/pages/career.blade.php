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
                <p>We foster a culture of excellence, collaboration, and continuous learning. At T&A IT Solutions, you’ll work on challenging projects that push boundaries and create real impact</p>
                <a href="#jobs" class="btn-main bg-btn2 lnk mt30"> View Opening <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="image-block mb0 m-mt30">
                <img src="{{ asset('newTemp/images/about/office-4.jpg') }}" alt="about" class="img-fluid"/>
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
                <h2>Life at T&A IT Solutions</h2>
                <p class="mb30">Life at T&A IT Solutions is driven by teamwork, learning, and respect. We foster a positive environment where people grow, innovate, and feel valued every day. 
<br>
Our Managing Directors provide strong leadership and clear direction to drive innovation and growth at T&A IT Solutions. With a focus on quality, strategy, and client success, they guide teams to deliver reliable solutions and long-term business value.</p>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-4 col-sm-6 mt30  wow fadeIn" data-wow-delay=".2s">
            <div class="s-block wide-sblock">
                <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/teama.svg') }}" alt="service" class="img-fluid"></div>
                <div class="s-block-content">
                <h4>Innovation-driven work environment</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay=".5s">
            <div class="s-block wide-sblock">
                <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/link.svg') }}" alt="service" class="img-fluid"></div>
                <div class="s-block-content">
                <h4>Exposure to global projects</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay=".8s">
            <div class="s-block wide-sblock">
                <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/tech.svg') }}" alt="service" class="img-fluid"></div>
                <div class="s-block-content">
                <h4>Career growth & upskilling</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.1s">
            <div class="s-block wide-sblock">
                <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/hi.svg') }}" alt="service" class="img-fluid"></div>
                <div class="s-block-content">
                <h4>Collaborative culture</h4>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt30 wow fadeIn" data-wow-delay="1.4s">
            <div class="s-block wide-sblock">
                <div class="s-card-icon"><img src="{{ asset('newTemp/images/icons/badge.svg') }}" alt="service" class="img-fluid"></div>
                <div class="s-block-content">
                <h4>Work-life balance</h4>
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
                <p class="mb60">19 Dec 2025 Latest Jobs</p>
            </div>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="career-card-div">

         {{--------------------------------- dynamic open roles ---------------------------------------------}}

            <div class="container">
    <div class="row g-4">

        @foreach($jobs as $job)
        <div class="col-lg-4 col-md-6">
            <div class="card job-card h-100 shadow-sm">

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold">
                        {{ $job->title }}
                    </h5>

                    <p class="mb-2 text-muted">
                        <i class="fas fa-briefcase"></i>
                        {{ $job->experience }}
                    </p>

                    <p class="mb-2 text-muted">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $job->location }}
                    </p>

                    <span class="badge bg-primary mb-3 align-self-start">
                        {{ $job->job_type }}
                    </span>

                    <div class="mt-auto">
                        <a href="{{ route('jobs.show', $job->id) }}"
                           class="btn btn-outline-primary w-100">
                            View Details
                        </a>
                    </div>
                </div>

            </div>
        </div>
        @endforeach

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
                        <div class="col-md-6 form-group"><input id="form_name" type="text" name="name"  placeholder="Enter your name *" required="required"> </div>
                        <div class="col-md-6 form-group"><input id="form_email" type="email" name="email"  placeholder="Enter your email *" required="required" > </div>
                    </div>
                    <div class="fieldsets row">
                        <div class="col-md-6 form-group"><input id="form_phone" type="text" name="phone"  placeholder="Enter your Phone No *" required="required" >	</div>
                        <div class="col-md-6 form-group">
                            <select id="form_need" name="need"  required="required">
                            <option value="">Select Post</option>
                            <option value="Graphic Design">Graphic Design</option>
                            <option value="Web Design">Web Design</option>
                            <option value="App Design">App Design</option>
                            <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="fieldsets form-group"> <textarea id="form_message" name="message"  placeholder="Message *" rows="4" required="required"></textarea> </div>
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
