<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>React Developement</title>
    <link href="{{ asset('newTemp/css/style.css') }}" rel="stylesheet">
</head>
<body>
    <section class="hero-section py-5" style="background-color: #1a2332; color: #ffffff;">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content -->
            <div class="col-lg-7 col-md-6 mb-4 mb-md-0">
                <h1 class="display-4 fw-bold mb-4" style="color: #ff6633;">
                    Full Stack Developers For Hire
                </h1>
                
                <p class="lead mb-5">
                    Hire Our dedicated team of full-stack developers who possesses expertise spanning the entire spectrum of cutting-edge front-end and back-end technologies.
                </p>
                
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex align-items-start">
                        <span class="me-2" style="color: #ff6633;">•</span>
                        <span>Leverage Full Stack Developers with Cloud & AI to Future-Proof Your Business</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <span class="me-2" style="color: #ff6633;">•</span>
                        <span>Build Scalable Solutions That Grow with Your Needs</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <span class="me-2" style="color: #ff6633;">•</span>
                        <span>Ensure Secure, High-Performance Applications</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <span class="me-2" style="color: #ff6633;">•</span>
                        <span>Accelerate Delivery with Agile Development</span>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <span class="me-2" style="color: #ff6633;">•</span>
                        <span>Integrate Seamlessly with Your Existing Systems</span>
                    </li>
                </ul>
            </div>
            
            <!-- Right Form -->
            <div class="col-lg-5 col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">
                        <h3 class="text-center mb-4 fw-bold" style="color: #1a2332;">
                            START 2 WEEK RISK FREE TRIAL
                        </h3>
                            <div class="mb-3">
                                <input type="text" 
                                       class="form-control @error('full_name') is-invalid @enderror" 
                                       name="full_name" 
                                       placeholder="Full Name"
                                       value="{{ old('full_name') }}"
                                       required>
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <input type="email" 
                                       class="form-control @error('business_email') is-invalid @enderror" 
                                       name="business_email" 
                                       placeholder="Business Email*"
                                       value="{{ old('business_email') }}"
                                       required>
                                <small class="text-danger">Please complete this required field.</small>
                                @error('business_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <input type="text" 
                                       class="form-control @error('business_name') is-invalid @enderror" 
                                       name="business_name" 
                                       placeholder="Business Name"
                                       value="{{ old('business_name') }}">
                                @error('business_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <input type="tel" 
                                       class="form-control @error('business_phone') is-invalid @enderror" 
                                       name="business_phone" 
                                       placeholder="Business Phone"
                                       value="{{ old('business_phone') }}">
                                @error('business_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <textarea class="form-control @error('requirements') is-invalid @enderror" 
                                          name="requirements" 
                                          rows="4" 
                                          placeholder="Tell us a bit about your requirements..">{{ old('requirements') }}</textarea>
                                @error('requirements')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <button type="submit" 
                                    class="btn btn-lg w-100 text-white fw-bold" 
                                    style="background-color: #ff6633; border: none;">
                                SUBMIT
                            </button>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trusted By Section -->
<section class="trusted-section py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h4 class="mb-4">
                    <span class="text-dark">TRUSTED BY</span>
                    <span class="text-dark">LEADING <span style="color: #ff6633;">COMPANIES</span></span>
                </h4>
                <div class="d-flex flex-wrap align-items-center justify-content-start gap-4">
                    <img src="{{ asset('images/logos/nucor.png') }}" alt="Nucor" class="img-fluid" style="height: 40px;">
                    <img src="{{ asset('images/logos/ssense.png') }}" alt="SSENSE" class="img-fluid" style="height: 40px;">
                    <img src="{{ asset('images/logos/questel.png') }}" alt="Questel" class="img-fluid" style="height: 40px;">
                    <img src="{{ asset('images/logos/omegaltc.png') }}" alt="OmegaLTC" class="img-fluid" style="height: 40px;">
                    <img src="{{ asset('images/logos/european-wax-center.png') }}" alt="European Wax Center" class="img-fluid" style="height: 40px;">
                    <img src="{{ asset('images/logos/united-helpers.png') }}" alt="United Helpers" class="img-fluid" style="height: 40px;">
                </div>
            </div>
        </div>
    </div>
</section>
<section class="breadcrumb-section py-3" style="background-color: #f8f9fa;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="#" class="text-decoration-none">Technologies</a></li>
                <li class="breadcrumb-item active" aria-current="page">Full Stack Developers</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Expertise Section -->
<section class="expertise-section py-5" style="background: linear-gradient(to bottom, #f0f4ff 0%, #ffffff 100%);">
    <div class="container">
        <!-- Section Header -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-3" style="color: #1a2332; font-size: 2.5rem;">
                    Our Full-Stack Developer's Expertise
                </h2>
                <p class="text-muted mx-auto" style="max-width: 900px; font-size: 1.1rem;">
                    Our full stack developers have technical knowledge and capabilities for all aspects involved in building websites and applications. They have mastered object-oriented design and development, and patterns.
                </p>
            </div>
        </div>

        <!-- Expertise Cards Row 1 -->
        <div class="row g-4 mb-4">
            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-code-slash" viewBox="0 0 16 16">
                                    <path d="M10.478 1.647a.5.5 0 1 0-.956-.294l-4 13a.5.5 0 0 0 .956.294l4-13zM4.854 4.146a.5.5 0 0 1 0 .708L1.707 8l3.147 3.146a.5.5 0 0 1-.708.708l-3.5-3.5a.5.5 0 0 1 0-.708l3.5-3.5a.5.5 0 0 1 .708 0zm6.292 0a.5.5 0 0 0 0 .708L14.293 8l-3.147 3.146a.5.5 0 0 0 .708.708l3.5-3.5a.5.5 0 0 0 0-.708l-3.5-3.5a.5.5 0 0 0-.708 0z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            Full Stack App Development
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Our full stack developers have expertise in handling server side with microservices, authenticating servers, and CDN issues. They also have experience in modern programming, continuous integration and continuous deployment, for making platforms iOS and android friendly.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-cloud-arrow-up" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l2-2z"/>
                                    <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383zm.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            Full Stack Cloud Based Apps
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Our full stack experts help in developing web and SaaS applications to build, deploy, test, run, and manage cloud native applications.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-palette" viewBox="0 0 16 16">
                                    <path d="M8 5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm4 3a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM5.5 7a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm.5 6a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/>
                                    <path d="M16 8c0 3.15-1.866 2.585-3.567 2.07C11.42 9.763 10.465 9.473 10 10c-.603.683-.475 1.819-.351 2.92C9.826 14.495 9.996 16 8 16a8 8 0 1 1 8-8zm-8 7c.611 0 .654-.171.655-.176.078-.146.124-.464.07-1.119-.014-.168-.037-.37-.061-.591-.052-.464-.112-1.005-.118-1.462-.01-.707.083-1.61.704-2.314.369-.417.845-.578 1.272-.618.404-.038.812.026 1.16.104.343.077.702.186 1.025.284l.028.008c.346.105.658.199.953.266.653.148.904.083.991.024C14.717 9.38 15 9.161 15 8a7 7 0 1 0-7 7z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            UX/UI Development
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Our Full stack developer help our clients to develop and complete the designs into working front-end code. Our developers focus on the design and user experience with strong cross-disciplinary skills.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expertise Cards Row 2 -->
        <div class="row g-4 mb-4">
            <!-- Card 4 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-layers" viewBox="0 0 16 16">
                                    <path d="M8.235 1.559a.5.5 0 0 0-.47 0l-7.5 4a.5.5 0 0 0 0 .882L3.188 8 .264 9.559a.5.5 0 0 0 0 .882l7.5 4a.5.5 0 0 0 .47 0l7.5-4a.5.5 0 0 0 0-.882L12.813 8l2.922-1.559a.5.5 0 0 0 0-.882l-7.5-4zm3.515 7.008L14.438 10 8 13.433 1.562 10 4.25 8.567l3.515 1.874a.5.5 0 0 0 .47 0l3.515-1.874zM8 9.433 1.562 6 8 2.567 14.438 6 8 9.433z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            Complete Web Stack Development
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Our full-stack developers help design and develop multipage web projects. They also help to improve the performance and stability of servers by using innovative and powerful tools to build faster and efficient applications.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-brush" viewBox="0 0 16 16">
                                    <path d="M15.825.12a.5.5 0 0 1 .132.584c-1.53 3.43-4.743 8.17-7.095 10.64a6.067 6.067 0 0 1-2.373 1.534c-.018.227-.06.538-.16.868-.201.659-.667 1.479-1.708 1.74a8.118 8.118 0 0 1-3.078.132 3.659 3.659 0 0 1-.562-.135 1.382 1.382 0 0 1-.466-.247.714.714 0 0 1-.204-.288.622.622 0 0 1 .004-.443c.095-.245.316-.38.461-.452.394-.197.625-.453.867-.826.095-.144.184-.297.287-.472l.117-.198c.151-.255.326-.54.546-.848.528-.739 1.201-.925 1.746-.896.126.007.243.025.348.048.062-.172.142-.38.238-.608.261-.619.658-1.419 1.187-2.069 2.176-2.67 6.18-6.206 9.117-8.104a.5.5 0 0 1 .596.04zM4.705 11.912a1.23 1.23 0 0 0-.419-.1c-.246-.013-.573.05-.879.479-.197.275-.355.532-.5.777l-.105.177c-.106.181-.213.362-.32.528a3.39 3.39 0 0 1-.76.861c.69.112 1.736.111 2.657-.12.559-.139.843-.569.993-1.06a3.122 3.122 0 0 0 .126-.75l-.793-.792zm1.44.026c.12-.04.277-.1.458-.183a5.068 5.068 0 0 0 1.535-1.1c1.9-1.996 4.412-5.57 6.052-8.631-2.59 1.927-5.566 4.66-7.302 6.792-.442.543-.795 1.243-1.042 1.826-.121.288-.214.54-.275.72v.001l.575.575zm-4.973 3.04.007-.005a.031.031 0 0 1-.007.004zm3.582-3.043.002.001h-.002z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            Front-end Development
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Hire proficient full-stack developers in the US experienced in the leading front-end frameworks such as Bootstrap, Foundation, and Angular.JS to build responsive and dynamic user interfaces.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-server" viewBox="0 0 16 16">
                                    <path d="M1.333 2.667C1.333 1.194 4.318 0 8 0s6.667 1.194 6.667 2.667V4c0 1.473-2.985 2.667-6.667 2.667S1.333 5.473 1.333 4V2.667z"/>
                                    <path d="M1.333 6.334v3C1.333 10.805 4.318 12 8 12s6.667-1.194 6.667-2.667V6.334a6.51 6.51 0 0 1-1.458.79C11.81 7.684 9.967 8 8 8c-1.966 0-3.809-.317-5.208-.876a6.508 6.508 0 0 1-1.458-.79z"/>
                                    <path d="M14.667 11.668a6.51 6.51 0 0 1-1.458.789c-1.4.56-3.242.876-5.21.876-1.966 0-3.809-.316-5.208-.876a6.51 6.51 0 0 1-1.458-.79v1.666C1.333 14.806 4.318 16 8 16s6.667-1.194 6.667-2.667v-1.665z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            Back-end Development
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Our full-stack developers have more than 5+ years of development experience with popular back-end frameworks Ruby on Rails, CakePHP, Express.js, and Node.js to create effective and scalable server-side solutions.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expertise Cards Row 3 -->
        <div class="row g-4">
            <!-- Card 7 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-stack" viewBox="0 0 16 16">
                                    <path d="m14.12 10.163 1.715.858c.22.11.22.424 0 .534L8.267 15.34a.598.598 0 0 1-.534 0L.165 11.555a.299.299 0 0 1 0-.534l1.716-.858 5.317 2.659c.505.252 1.1.252 1.604 0l5.317-2.66zM7.733.063a.598.598 0 0 1 .534 0l7.568 3.784a.3.3 0 0 1 0 .535L8.267 8.165a.598.598 0 0 1-.534 0L.165 4.382a.299.299 0 0 1 0-.535L7.733.063z"/>
                                    <path d="m14.12 6.576 1.715.858c.22.11.22.424 0 .534l-7.568 3.784a.598.598 0 0 1-.534 0L.165 8.968a.299.299 0 0 1 0-.534l1.716-.858 5.317 2.659c.505.252 1.1.252 1.604 0l5.317-2.659z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            MEAN & MERN Stack Development
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Clarion's experienced full-stack developers from India and USA who have specialized in building powerful web applications with MEAN and MERN stack technologies.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 8 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-shield-check" viewBox="0 0 16 16">
                                    <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.725 10.725 0 0 0 2.287 2.233c.346.244.652.42.893.533.12.057.218.095.293.118a.55.55 0 0 0 .101.025.615.615 0 0 0 .1-.025c.076-.023.174-.061.294-.118.24-.113.547-.29.893-.533a10.726 10.726 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.651-.213-1.75-.56-2.837-.855C9.552 1.29 8.531 1.067 8 1.067c-.53 0-1.552.223-2.662.524zM5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56z"/>
                                    <path d="M10.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            Quality Assurance
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Our QA engineers monitor the <a href="#" class="text-decoration-none" style="color: #ff6633;">software development</a> process to ensure quality and that the final product meets the company's requirements.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 9 -->
            <div class="col-lg-4 col-md-6">
                <div class="expertise-card card h-100 border-0">
                    <div class="card-body p-4 text-center">
                        <div class="icon-wrapper mb-4">
                            <div class="icon-box mx-auto d-inline-flex align-items-center justify-content-center rounded-3" 
                                 style="width: 70px; height: 70px; background-color: #fff3e0; border: 2px solid #ffe0b2;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#ff6633" class="bi bi-tools" viewBox="0 0 16 16">
                                    <path d="M1 0 0 1l2.2 3.081a1 1 0 0 0 .815.419h.07a1 1 0 0 1 .708.293l2.675 2.675-2.617 2.654A3.003 3.003 0 0 0 0 13a3 3 0 1 0 5.878-.851l2.654-2.617.968.968-.305.914a1 1 0 0 0 .242 1.023l3.27 3.27a.997.997 0 0 0 1.414 0l1.586-1.586a.997.997 0 0 0 0-1.414l-3.27-3.27a1 1 0 0 0-1.023-.242L10.5 9.5l-.96-.96 2.68-2.643A3.005 3.005 0 0 0 16 3c0-.269-.035-.53-.102-.777l-2.14 2.141L12 4l-.364-1.757L13.777.102a3 3 0 0 0-3.675 3.68L7.462 6.46 4.793 3.793a1 1 0 0 1-.293-.707v-.071a1 1 0 0 0-.419-.814L1 0Zm9.646 10.646a.5.5 0 0 1 .708 0l2.914 2.915a.5.5 0 0 1-.707.707l-2.915-2.914a.5.5 0 0 1 0-.708ZM3 11l.471.242.529.026.287.445.445.287.026.529L5 13l-.242.471-.026.529-.445.287-.287.445-.529.026L3 15l-.471-.242L2 14.732l-.287-.445L1.268 14l-.026-.529L1 13l.242-.471.026-.529.445-.287.287-.445.529-.026L3 11Z"/>
                                </svg>
                            </div>
                        </div>
                        <h5 class="card-title fw-bold mb-3" style="color: #1a2332; font-size: 1.1rem;">
                            Support and Maintenance
                        </h5>
                        <p class="card-text text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                            Our full stack developers who not only possess exceptional skills but also excel in providing routine upgrades and patches to consistently enhance the performance of your applications.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


</body>
</html>