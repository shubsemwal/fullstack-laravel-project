@extends('newTemp.layout.main')

@section('title', 'Home - T&A IT SOLUTIONS')

@section('content')

    <!--Breadcrumb Area-->
    <section class="breadcrumb-area banner-6">
        <div class="text-block">
            <div class="container">
              <div class="container">
               <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="bread-titlev2">
                    <h1 class="wow fadeInUp text-light" data-wow-delay=".2s">Connect with us for smart solutions</h1>
                    <p class="mt20 wow fadeInUp text-light" data-wow-delay=".4s">We value every message and respond quickly.</p>
                    <a href="{{ route('contact') }}" class="btn-main bg-btn2 lnk mt20 wow zoomInDown" data-wow-delay=".6s">Get Quote <i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                </div>
            </div>
        </div>   
            </div>
        </div>
    </section>
    <!--End Breadcrumb Area-->

    <!--Start Enquire Form-->
    <section class="contact-page pad-tb">
        <div class="container">
            <div class="row justify-content-center">


                <div class="col-lg-5 contact2dv">

                    <div class="info-wrapr">
                        <h3 class="mb-4">Contact us</h3>
                        <div class="dbox d-flex align-items-start">
                            <div class="icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-map-marker"></i>
                            </div>
                            <div class="text pl-4">
                                <p><span>Address 1:</span>Pune office: S/No 30/4A 1 1, Amar tech center,Pune Nagar Rd,Ramwadi, Viman Nagar, Pune, Maharashtra 411014 </br>
                                   Years of operation 3+ </br>
                                    Timings: 9 am to 6 pm </br>
                                    Team size 35+</p>
                            </div>
                        </div>
                        <div class="dbox d-flex align-items-start">
                            <div class="icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="text pl-4">
                                <p><span>Phone:</span> <a href="tel://1234567920">+91 9373066082, +91 7387966157</a></p>
                            </div>
                        </div>
                        <div class="dbox d-flex align-items-start">
                            <div class="icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="text pl-4">
                                <p><span>Email:</span> <a href="mailto:info@tandaitsolutions.com">info@tandaitsolutions.com</a></p>
                            </div>
                        </div>
                        <div class="dbox d-flex align-items-start">
                            <div class="icon d-flex align-items-center justify-content-center">
                                <i class="fa fa-globe"></i>
                            </div>
                            <div class="text pl-4">
                                <p><span>Website</span> <a href="#">www.tandaitsolutions.com</a></p>
                            </div>
                        </div>
                    </div>

                </div>


<div class="col-lg-5 contact2dv mx-3">

                    <div class="info-wrapr">
                        <h3 class="mb-4">Contact us</h3>
                        <div class="dbox d-flex align-items-start pt-5">
                            <div class="icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-map-marker"></i>
                            </div>
                            <div class="text pl-4">
                                <p><span>Address 2:</span>Jodhpur office: Plot No 270, Mahadev Nagar , Gayatri Nagar, Pal Road. Jodhpur , Rajasthan 342008
                                    </br>
                                    Years of operation 3+ </br>
                                    Timings: 9 am to 6 pm </br>
                                    Team size 35+</p>
                            </div>
                        </div>
                        <div class="dbox d-flex align-items-start">
                            <div class="icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="text pl-4">
                                <p><span>Phone:</span> <a href="tel://1234567920">+91 9373066082, +91 7387966157</a></p>
                            </div>
                        </div>
                        <div class="dbox d-flex align-items-start">
                            <div class="icon d-flex align-items-center justify-content-center">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="text pl-4">
                                <p><span>Email:</span> <a href="mailto:info@tandaitsolutions.com">info@tandaitsolutions.com</a></p>
                            </div>
                        </div>
                        <div class="dbox d-flex align-items-start">
                            <div class="icon d-flex align-items-center justify-content-center">
                                <i class="fa fa-globe"></i>
                            </div>
                            <div class="text pl-4">
                                <p><span>Website</span> <a href="#">www.tandaitsolutions.com</a></p>
                            </div>
                        </div>
                    </div>

                </div>


                <div class="col-lg-7 m-mt30 pr30 pl30">
                    <div class="common-heading text-l">
                        <h2 class="mt-5 mb0">Get in touch</h2>
                        <p class="mb60 mt10">We will catch you as early as we receive the message</p>
                    </div>
                    <div class="form-block">
                        <form id="contactForm" data-bs-toggle="validator" class="shake">
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <input type="text" id="name" placeholder="Enter name" required
                                        data-error="Please fill Out">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="form-group col-sm-6">
                                    <input type="email" id="email" placeholder="Enter email" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <input type="text" id="mobile" placeholder="Enter mobile" required
                                        data-error="Please fill Out">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <div class="form-group col-sm-6">
                                    <select name="Dtype" id="Dtype" required>
                                        <option value="">Select Requirement</option>
                                        <option value="web">web</option>
                                        <option value="graphic">graphic</option>
                                        <option value="video">video</option>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>
                            </div>
                            <div class="form-group">
                                <textarea id="message" rows="5" placeholder="Enter your message" required></textarea>
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="customCheck" name="example1"
                                    checked="checked">
                                <label class="custom-control-label" for="customCheck">I agree to the <a
                                        href="javascript:void(0)">Terms &amp; Conditions</a> of Business Name.</label>
                            </div>
                            <button type="submit" id="form-submit" class="btn lnk btn-main bg-btn">Submit <span
                                    class="circle"></span></button>
                            <div id="msgSubmit" class="h3 text-center hidden"></div>
                            <div class="clearfix"></div>
                            <p class="trm"><i class="fas fa-lock"></i>We hate spam, and we respect your privacy.</p>
                        </form>
                    </div>
                </div>



            </div>
        </div>
    </section>
    <!--End Enquire Form-->


    <!--Start Location-->
    <div class="contact-location">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="map-div">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d113874.29338087817!2d75.72051791246247!3d26.885346595411875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396c4adf4c57e281%3A0xce1c63a0cf22e09!2sJaipur%2C%20Rajasthan!5e0!3m2!1sen!2sin!4v1611838825763!5m2!1sen!2sin"
                            allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!--End Location-->
