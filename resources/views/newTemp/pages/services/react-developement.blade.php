@extends('newTemp.layout.main')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fullstack Developement</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('newTemp/css/style.css') }}" rel="stylesheet">
    
<section class="react-dev-hero">
    <div class="react-dev-container">
        <div class="react-dev-row">

            <!-- LEFT CONTENT -->
            <div class="react-dev-left">
                <h1 class="react-dev-title">
                    Full Stack Developers For Hire
                </h1>

                <p class="react-dev-description">
                    Hire our dedicated team of full-stack developers who possess expertise spanning modern front-end and back-end technologies.
                </p>

                <ul class="react-dev-list">
                    <li>Cloud & AI powered full-stack development</li>
                    <li>Scalable & future-ready architecture</li>
                    <li>Secure and high-performance applications</li>
                    <li>Agile development & faster delivery</li>
                    <li>Seamless system integrations</li>
                </ul>
            </div>

            <!-- RIGHT FORM -->
            <div class="react-dev-right">
                <div class="react-dev-form-card">
                    <h3 class="react-dev-form-title">
                        START 2 WEEK RISK FREE TRIAL
                    </h3>

                    <form method="POST" action="#">
                        <input type="text" name="full_name" placeholder="Full Name" required>
                        <input type="email" name="business_email" placeholder="Business Email" required>
                        <input type="text" name="business_name" placeholder="Business Name">
                        <input type="tel" name="business_phone" placeholder="Business Phone">

                        <textarea name="requirements" rows="4"
                            placeholder="Tell us a bit about your requirements"></textarea>

                        <button type="submit" class="react-dev-submit-btn">
                            SUBMIT
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Trusted By Section -->
<section class="fs-trusted-strip py-5 bg-white">
    <div class="container-fluid px-5">
        <div class="d-flex flex-column flex-lg-row align-items-center justify-content-center gap-4">

            <!-- LEFT: TITLE -->
            <div class="col-lg-4 col-md-12 mb-3 mb-lg-0 fs-trusted-left">
                <h4 class="fs-trusted-title">
                    <span>TRUSTED BY</span><br>
                    <span>
                        LEADING <em>COMPANIES</em>
                    </span>
                </h4>
            </div>

            <!-- RIGHT: LOGOS -->
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-4">
                <div class="fs-trusted-logos">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/Clarion%20Tech%20(December2017)/Images/europeanwaxcenter.jpg" alt="Nucor">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/Nucor-3.png" alt="SSENSE">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/SSENS-3.png" alt="Questel">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/questel-3.png" alt="OmegaLTC">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/omega%20(1).png" alt="European Wax Center">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/clariontech-2025/white%20png%20logos/2019-UH-Logo.png" alt="United Helpers">
                </div>
            </div>

        </div>
    </div>
</section>

<section class="react-dev-card-section py-0.5">
    <div class="react-dev-container">
        <div class="react-dev-container-anchortag mb-5">
            <a href="#top" class="react-dev-back-to-top">Home</a>/
            <a href="#top" class="react-dev-back-to-top">Technology</a>/
            <a href="#top" class="react-dev-back-to-top">Full Stack Development</a>
        </div>
        <div class="react-dev-card-heading">
            <h2>Our Full-Stack Developer's Expertise</h2>
            <p>Our full stack developers have technical knowledge and capabilities for all aspects involved in building websites and applications.
             They have mastered object-oriented design and development, and patterns.</p>
        </div>
        <div class="react-dev-card-grid">

            <!-- Card 1 -->
            <div class="react-dev-card">
                <div class="react-dev-card-icon">
                    <i class="fa fa-code"></i>
                </div>
                <h4 class="react-dev-card-title">Full Stack App Development</h4>
                <p class="react-dev-card-text">
                    Scalable full-stack applications using modern React architecture.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="react-dev-card">
                <div class="react-dev-card-icon">
                    <i class="fa fa-cloud"></i>
                </div>
                <h4 class="react-dev-card-title">Cloud Based Apps</h4>
                <p class="react-dev-card-text">
                    Cloud-native React apps with performance and security.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="react-dev-card">
                <div class="react-dev-card-icon">
                    <i class="fa fa-paint-brush"></i>
                </div>
                <h4 class="react-dev-card-title">UI / UX Development</h4>
                <p class="react-dev-card-text">
                    Clean and conversion-focused UI/UX using React.
                </p>
            </div>
            <!-- Card 4 -->
             <div class="react-dev-card">
                <div class="react-dev-card-icon">
                    <i class="fa fa-paint-brush"></i>
                </div>
                <h4 class="react-dev-card-title">UI / UX Development</h4>
                <p class="react-dev-card-text">
                    Clean and conversion-focused UI/UX using React.
                </p>
            </div>
            <!-- Card 5 -->
             <div class="react-dev-card">
                <div class="react-dev-card-icon">
                    <i class="fa fa-paint-brush"></i>
                </div>
                <h4 class="react-dev-card-title">UI / UX Development</h4>
                <p class="react-dev-card-text">
                    Clean and conversion-focused UI/UX using React.
                </p>
            </div>
            <!-- Card 6 -->
                <div class="react-dev-card">
                    <div class="react-dev-card-icon">
                        <i class="fa fa-paint-brush"></i>
                    </div>
                    <h4 class="react-dev-card-title">UI / UX Development</h4>
                    <p class="react-dev-card-text">
                        Clean and conversion-focused UI/UX using React.
                    </p>
                </div>
            <!-- Card 7 -->
                <div class="react-dev-card">
                    <div class="react-dev-card-icon">
                        <i class="fa fa-paint-brush"></i>
                    </div>
                    <h4 class="react-dev-card-title">UI / UX Development</h4>
                    <p class="react-dev-card-text">
                        Clean and conversion-focused UI/UX using React.
                    </p>
                </div>
            <!-- Card 8 -->
                <div class="react-dev-card">
                    <div class="react-dev-card-icon">
                        <i class="fa fa-paint-brush"></i>
                    </div>
                    <h4 class="react-dev-card-title">UI / UX Development</h4>
                    <p class="react-dev-card-text">
                        Clean and conversion-focused UI/UX using React.
                    </p>
                </div>
            <!-- Card 9 -->
                <div class="react-dev-card">
                    <div class="react-dev-card-icon">
                        <i class="fa fa-paint-brush"></i>
                    </div>
                    <h4 class="react-dev-card-title">UI / UX Development</h4>
                    <p class="react-dev-card-text">
                        Clean and conversion-focused UI/UX using React.
                    </p>
                </div>
                <section class="react-dev-steps-section">
    
</section>
 </div>
 <!-- Full Stack Process Section -->
<div class="fsx-process-wrapper container">
     <h2 class="fw-semibold fsx-process-heading">
        Hire a Full Stack Developers in 4 Easy Steps
    </h2>
    <!-- Steps Grid -->
    <div class="fsx-process-grid">
        <!-- Step 1 -->
        <div class="fsx-process-card">
            <div class="fsx-process-icon">
                <i class="fa fa-file-text"></i>
                <span class="fsx-step-tag">STEP 01</span>
            </div>
            <h4 class="fsx-process-title">Fill the Form</h4>
            <p class="fsx-process-desc">
                Tell us in brief about your ideas and needs. Don't worry — it's secure and confidential.
            </p>
        </div>
        <!-- Step 2 -->
        <div class="fsx-process-card">
            <div class="fsx-process-icon">
                <i class="fa fa-comments"></i>
                <span class="fsx-step-tag">STEP 02</span>
            </div>
            <h4 class="fsx-process-title">Discuss Requirements</h4>
            <p class="fsx-process-desc">
                We understand your project goals and explain our engagement model clearly.
            </p>
        </div>
        <!-- Step 3 -->
        <div class="fsx-process-card">
            <div class="fsx-process-icon">
                <i class="fa fa-file-contract"></i>
                <span class="fsx-step-tag">STEP 03</span>
            </div>
            <h4 class="fsx-process-title">Accept Our Offer</h4>
            <p class="fsx-process-desc">
                Review developer profiles, finalize scope, and sign with transparent deliverables.
            </p>
        </div>
        <!-- Step 4 -->
        <div class="fsx-process-card">
            <div class="fsx-process-icon">
                <i class="fa fa-handshake"></i>
                <span class="fsx-step-tag">STEP 04</span>
            </div>
            <h4 class="fsx-process-title">Onboard Your Team</h4>
            <p class="fsx-process-desc">
                Get your full-stack developer onboarded and start building immediately.
            </p>
        </div>
    </div>
    <!-- CTA Button -->
    <div class="fsx-process-cta">
        <a href="#" class="fsx-primary-btn mb-4">START NOW!</a>
    </div>
</div>
</div>
</section>
<div class="fs-container container fs-testimonial-section">
    <!-- Heading -->
    <div class="fs-testimonial-header text-left mb-4">
        <h2>Testimonials</h2>
        <div class="fs-testimonial-row">
        <p class="fs-testimonial-subtitle">Hear first-hand accounts of the impact from our clients.</p>
        <!-- Left and Right Arrow -->
          <div class="fs-testimonial-arrows d-flex gap-2">
            <button class="fs-testimonial-arrow fs-arrow-prev">←</button>
            <button class="fs-testimonial-arrow fs-arrow-right">→</button>
        </div>
        </div>
    </div>

    <!-- Slider Wrapper -->
    <div class="fs-testimonial-slider-wrapper position-relative">
        
        <!-- Slider (2 cards visible) -->
        <div class="fs-testimonial-slider d-flex gap-4 ">
            <!-- Testimonial Card 1 -->
            <div class="fs-testimonial-card">
                <div class="fs-testimonial-top d-flex align-items-center mb-2">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/Rob-Ormond.png" alt="Rob Ormond" class="fs-avatar me-2">
                    <div>
                        <h6>Rob Ormond</h6>
                        <small>CTO, SimPro</small>
                    </div>
                </div>
                <div class="fs-testimonial-content">
                    <p>“Clarion’s team of highly skilled developers and their cost-effective, structured, and agile approach have greatly enhanced our software solutions. We truly value them as a long-term technology partner."</p>
                    <p><strong>Technology:</strong> PHP, Flutter</p>
                    <p><strong>Service:</strong> Mobile App Development</p>
                </div>
            </div>

            <!-- Testimonial Card 2 -->
            <div class="fs-testimonial-card">
                <div class="fs-testimonial-top d-flex align-items-center mb-2">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/Dan-Liliedahl.png" alt="Dan Liliedahl" class="fs-avatar me-2">
                    <div>
                        <h6>Dan Liliedahl</h6>
                        <small>CTO, Bluebid</small>
                    </div>
                </div>
                <div class="fs-testimonial-content">
                    <p>“I am very pleased with the team’s effort, conscientiousness, and positive attitude. They take pride in their work, willingly accept responsibility, and tackle tasks without hesitation."</p>
                    <p><strong>Technology:</strong> React Native, NodeJS</p>
                    <p><strong>Service:</strong> Mobile App Development</p>
                </div>
            </div>

            <!-- Testimonial Card 3 -->
            <div class="fs-testimonial-card">
                <div class="fs-testimonial-top d-flex align-items-center mb-2">
                    <img src="https://www.clariontech.com/hs-fs/hubfs/Brian-McAuley.png" alt="Brian McAuley" class="fs-avatar me-2">
                    <div>
                        <h6>Brian McAuley</h6>
                        <small>CTO & Co-Founder, Pricesmith</small>
                    </div>
                </div>
                <div class="fs-testimonial-content">
                    <p>“We value our partnership with Clarion for their reliability, trustworthiness, and strong technical expertise. Their dedicated team takes a proactive approach to problem-solving."</p>
                    <p><strong>Technology:</strong> .NET, ReactJS</p>
                    <p><strong>Service:</strong> App Development</p>
                </div>
            </div>
        </div>

    </div>

    <!-- More Testimonials Button -->
    <div class="fs-more-testimonials text-end mt-3">
        <a href="https://www.clariontech.com/customer-success-stories">More Testimonials</a>
    </div>
</div>
    <!-- accordian section  -->
<div class="fs-team-section container">
    <div class="fs-team-heading text-center" data-aos="fade-up" data-aos-offset="50">
        <h2 >
            <span>Hire Full Stack Development Team to Innovate with Agility</span>
        </h2>
        <p>
            Our full stack developers are skilled in web frameworks, Relational/NoSQL databases, hybrid 
            <a href="https://www.clariontech.com/mobile-app-development" target="_blank">mobile app development</a>, 
            as well as various languages, frameworks, and OS platforms for MVP stage or 
            <a href="https://www.clariontech.com/hire-developers/hire-api-developers" target="_blank">API application development</a>.
        </p>
    </div>

    {{-- Icon & Content Wrapper --}}
    <div class="fs-team-wrapper">

        {{-- First Column Accordion --}}
        <div class="fs-team-accordion fs-team-accordion-left">

            {{-- Item 1 --}}
            <div class="fs-team-item fs-team-item1 active">
                <div class="fs-team-icon">
                    <img src="https://www.clariontech.com/hubfs/team%20(2).png" alt="team (2)" loading="lazy">
                </div>
                <h3>A Player Advantage</h3>
                <div class="fs-team-content" >
                    <p>
                        Our pre-vetted software mavens are not just developers. They are passionately committed to think beyond and create powerful solutions that exceed business goals in challenging real-world scenarios. We hire top talent via renowned top grading method so that you get the best team.
                    </p>
                </div>
            </div>

            {{-- Item 2 --}}
            <div class="fs-team-item fs-team-item2">
                <div class="fs-team-icon">
                    <img src="https://www.clariontech.com/hubfs/coding%20(3).png" alt="coding" loading="lazy">
                </div>
                <h3>Budget Friendly</h3>
                <div class="fs-team-content">
                    <p>
                        We are backed by top-tier full stack developers specializing in modern technologies like PHP, Python, .NET, Laravel, and AI. Collaborate with industry-specific full stack experts to create technology breakthroughs that dominate the competitive business landscape and drive business revenue.
                    </p>
                </div>
            </div>

        </div>

        {{-- Second Column Accordion --}}
        <div class="fs-team-accordion fs-team-accordion-right">

            {{-- Item 3 --}}
            <div class="fs-team-item fs-team-item3">
                <div class="fs-team-icon">
                    <img src="https://www.clariontech.com/hubfs/higher.png" alt="higher" loading="lazy">
                </div>
                <h3>Implement Recent Advancement</h3>
                <div class="fs-team-content">
                    <p>
                        Leverage our cost-effective and flexible 
                        <a href="https://www.clariontech.com/hire-vemployees-virtual-employees" target="_blank">vEmployee delivery model</a> 
                        to build an extended full stack development team of your choice. Hire the best remote PHP, Python, and .NET full stack programmers to reduce overhead costs and make the best use of available resources within budget.
                    </p>
                </div>
            </div>

            {{-- Item 4 --}}
            <div class="fs-team-item fs-team-item4">
                <div class="fs-team-icon">
                    <img src="https://www.clariontech.com/hubfs/training.png" alt="training" loading="lazy">
                </div>
                <h3>Faster Time to Market</h3>
                <div class="fs-team-content">
                    <p>
                        Our certified full stack developers build scalable software products and applications on top of an AI-driven model. They follow agile development methodologies and implement value-driven best practices to accelerate time-to-market, fast-track time-to-value, and ensure business success.
                    </p>
                </div>
            </div>

        </div>
</div>
</div>
<div class="tech-tabs-table-wrapper">

  <!-- ================= Technology Stack ================= -->
  <div class="tabs-acc-wrapper">

    <div class="tt-acc-title">
      <h2>Technology Stack</h2>
    </div>

    <nav class="tabs">
      <ul>
        <li><a href="#tab1" class="active">Front-end & Back-end</a></li>
        <li><a href="#tab2">Mobile</a></li>
        <li><a href="#tab3">Database</a></li>
        <li><a href="#tab4">Servers</a></li>
        <li><a href="#tab5">Tools & Utilities</a></li>
      </ul>
    </nav>

    <section id="tab1" class="item active">
      <div class="item-content">
        <span>Angular</span>
        <span>React</span>
        <span>HTML</span>
        <span>CSS</span>
        <span>Laravel</span>
        <span>Javascript</span>
        <span>Java</span>
        <span>NodeJS</span>
        <span>Vue.JS</span>
      </div>
    </section>

    <section id="tab2" class="item">
      <div class="item-content">
        <span>Android</span>
        <span>iOS</span>
        <span>Flutter</span>
        <span>React Native</span>
        <span>Ionic</span>
      </div>
    </section>

    <section id="tab3" class="item">
      <div class="item-content">
        <span>MS SQL</span>
        <span>PostgreSQL</span>
      </div>
    </section>

    <section id="tab4" class="item">
      <div class="item-content">
        <span>AWS</span>
        <span>Azure</span>
        <span>Heroku</span>
        <span>Firebase</span>
        <span>AWS Lambda</span>
      </div>
    </section>

    <section id="tab5" class="item">
      <div class="item-content">
        <span>NPM</span>
        <span>Mocha</span>
        <span>JSON</span>
        <span>REST</span>
      </div>
    </section>

  </div>

  <!-- ================= Comparative Analysis ================= -->
  <div class="tabs-acc-wrapper">

    <div class="tt-acc-title">
      <h2>Comparative Analysis</h2>
    </div>

    <div class="tablee-wrapper">
      <table class="comp-table">
        <thead>
          <tr>
            <th>Parameter</th>
            <th>Clarion</th>
            <th>In-house</th>
            <th>Freelancers</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>TIME TO GET RIGHT DEVELOPERS</td>
            <td>1 Day - 2 Weeks</td>
            <td>4 - 12 Weeks</td>
            <td>1 - 12 Weeks</td>
          </tr>
          <tr>
            <td>TIME TO START A PROJECT</td>
            <td>1 Day - 2 Weeks</td>
            <td>2 - 10 Weeks</td>
            <td>1 - 12 Weeks</td>
          </tr>
          <tr>
            <td>RECURRING COST OF TRAINING & BENEFITS</td>
            <td>0</td>
            <td>$10,000 - $30,000</td>
            <td>0</td>
          </tr>
          <tr>
            <td>TIME TO SCALE SIZE OF TEAM</td>
            <td>1 Day - 2 Weeks</td>
            <td>4 - 16 Weeks</td>
            <td>1 - 12 Weeks</td>
          </tr>
          <tr>
            <td>PRICING (WEEKLY AVERAGE)</td>
            <td>1.5X</td>
            <td>4X</td>
            <td>1X</td>
          </tr>
          <tr>
            <td>PROJECT FAILURE RISK</td>
            <td>Extremely low (98% success)</td>
            <td>Low</td>
            <td>Very High</td>
          </tr>
          <tr>
            <td>DEVELOPERS BACKED BY DELIVERY TEAM</td>
            <td>Yes</td>
            <td>Some</td>
            <td>No</td>
          </tr>
        </tbody>
      </table>
    </div>

  </div>
<div class="fs-job-cta-wrapper text-center mt-5 mb-5">
  <a href="#form-section" class="fs-job-cta-btn btn ">
    Talk to Our Experts
  </a>
</div>
</div>
<section class="fs-hire-benefits-section">
  <div class="container">

    <!-- Heading -->
    <div class="fs-hire-heading text-center">
      <h2>
        <span class="text-black">Why</span>
        Hire a Professional Full Stack Developer
        <span class="text-black">from Clarion Tech</span>
      </h2>
      <p class="fs-hire-subtext">
        Clarion's Java developers possess a fervent passion for coding, coupled with industry-relevant talent.
      </p>
    </div>

    <!-- Benefits Grid -->
    <div class="fs-hire-benefits-grid">

      <!-- Item 1 -->
      <div class="fs-hire-benefit-card">
        <img src="https://www.clariontech.com/hs-fs/hubfs/completed-task.png" alt="Projects Delivered">
        <p>Delivered 1500+ Successful Full Stack Software Development Projects Worldwide.</p>
      </div>

      <!-- Item 2 -->
      <div class="fs-hire-benefit-card">
        <img src="https://www.clariontech.com/hs-fs/hubfs/review.png" alt="Client Ratings">
        <p>90% Positive Client Ratings (4/5 or Higher).</p>
      </div>

      <!-- Item 3 -->
      <div class="fs-hire-benefit-card">
        <img src="https://www.clariontech.com/hs-fs/hubfs/experience.png" alt="Experience">
        <p>Full Stack Developers With More Than 5+ Years Experience.</p>
      </div>

      <!-- Item 4 -->
      <div class="fs-hire-benefit-card">
        <img src="https://www.clariontech.com/hs-fs/hubfs/support%20(1)-1.png" alt="Support">
        <p>Additional Support: Project Manager, Quality Auditor, Service Delivery Manager.</p>
      </div>

      <!-- Item 5 -->
      <div class="fs-hire-benefit-card">
        <img src="https://www.clariontech.com/hs-fs/hubfs/hour-glass.png" alt="Learning Time">
        <p>Full Stack Developers Allocated 20 Hours per Quarter for Self-learning.</p>
      </div>

      <!-- Item 6 -->
      <div class="fs-hire-benefit-card">
        <img src="https://www.clariontech.com/hs-fs/hubfs/future.png" alt="Future Ready">
        <p>We Inspire and Train our Full Stack Developers to Learn New Technologies Every Day.</p>
      </div>

    </div>

  </div>
  <!-- Overlay -->
  <div class="fs-hire-overlay"></div>
</section>
{{-- Why Choose Clarion Section --}}
<section class="fs-choose-clarion-section py-5">
    <div class="container">

        {{-- Section Header --}}
        <div class="fs-choose-clarion-header text-center mb-5">
            <h2 class="fw-bold">
                Why Choose Clarion Over Freelancers
            </h2>
            <p class="text-muted mt-3 mx-auto" style="max-width: 850px;">
                Clarion has been helping global businesses across various industries
                exceed their business goals and deliver measurable outcomes.
                We are a trusted offshore technology outsourcing company backed by
                top 1% full stack engineers.
            </p>
        </div>

        {{-- Cards Row --}}
        <div class="row g-4">

            {{-- Card 1 --}}
            <div class="col-lg-3 col-md-6">
                <div class="fs-clarion-card h-100">
                    <h4>Top 1% Full Stack Developers</h4>
                    <p>
                        Freelancers may lack the needed skills and competencies.
                        Clarion helps you hire PHP, .NET, and Python full stack
                        engineers who build KPI-driven solutions.
                    </p>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="col-lg-3 col-md-6">
                <div class="fs-clarion-card h-100">
                    <h4>On-Demand Scalability & Flexibility</h4>
                    <p>
                        Avoid delays and quality issues. Our full stack teams scale
                        seamlessly with faster ramp-up and smooth transitions.
                    </p>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="col-lg-3 col-md-6">
                <div class="fs-clarion-card h-100">
                    <h4>Robust Data & PoC Security</h4>
                    <p>
                        NDA-backed governance ensures data confidentiality,
                        secure code, and enterprise-grade PoC protection.
                    </p>
                </div>
            </div>

            {{-- Card 4 --}}
            <div class="col-lg-3 col-md-6">
                <div class="fs-clarion-card h-100">
                    <h4>Error-Free Communication</h4>
                    <p>
                        Dedicated project managers eliminate communication gaps
                        and keep you updated with clear progress reporting.
                    </p>
                </div>
            </div>

        </div>
        <div class="fs-job-cta-wrapper text-center mt-5 mb-5">
  <a href="#form-section" class="fs-job-cta-btn btn">
    Talk to Our Experts
  </a>
    </div>
    </div>
</section>
<section class="fs-industries-section">
  <div class="container fs-industries-container">

    <!-- Section Header -->
    <div class="fs-industries-content text-center">
      <h2 class="fs-industries-title">
        Industries We Serve with Our Technology Solutions
      </h2>

      <p class="fs-industries-desc py-3">
        Over 1500 clients across 30+ industries, including healthcare, finance,
        and real estate, have leveraged our technology expertise to maximize
        business performance by 40% and reduce operational costs by 30%.
      </p>
    </div>

    <!-- Industries Grid -->
    <div class="fs-industries-grid">

      <!-- First Row: 3 images -->
      <div class="fs-industries-row">
        <div class="fs-industries-card">
          <img src="https://www.clariontech.com/hs-fs/hubfs/Insurance.jpg?width=800&height=470" alt="Finance & Insurance">
          <div class="fs-industries-overlay"><span>Finance & Insurance</span></div>
        </div>
        <div class="fs-industries-card">
          <img src="https://www.clariontech.com/hs-fs/hubfs/Healthcare1-2.jpg?width=800&height=470" alt="Healthcare">
          <div class="fs-industries-overlay"><span>Healthcare</span></div>
        </div>
        <div class="fs-industries-card">
          <img src="https://www.clariontech.com/hs-fs/hubfs/Manufacturing.jpg?width=800&height=470" alt="Manufacturing">
          <div class="fs-industries-overlay"><span>Manufacturing</span></div>
        </div>
        <div class="fs-industries-card">
          <img src="https://www.clariontech.com/hs-fs/hubfs/E-Commerce.jpg?width=500&length=500&name=E-Commerce.jpg" alt="Manufacturing">
          <div class="fs-industries-overlay"><span>Retail</span></div>
        </div>
      </div>

      <!-- Second Row: 2 images, centered -->
      <div class="fs-industries-row fs-industries-row-center">
        <div class="fs-industries-card">
          <img src="https://www.clariontech.com/hs-fs/hubfs/E-Commerce.jpg?width=800&height=470" alt="Retail">
          <div class="fs-industries-overlay"><span>Retail</span></div>
        </div>
        <div class="fs-industries-card">
          <img src="https://www.clariontech.com/hs-fs/hubfs/Real-Estate%201.jpg?width=800&height=470" alt="Real Estate">
          <div class="fs-industries-overlay"><span>Real Estate</span></div>
        </div>
        <div class="fs-industries-card">
          <img src="https://www.clariontech.com/hs-fs/hubfs/logistics-transports-collage-design.jpg?width=500&length=500&name=logistics-transports-collage-design.jpg" alt="Manufacturing">
          <div class="fs-industries-overlay"><span>Logistic & Supply Change</span></div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Created by Our Seasoned Full Stack Developers -->
 <div class="fs-success-section">

    <!-- Heading -->
    <div class="fs-success-heading">
        <h1>
            <span class="fs-highlight">Success Stories</span>
            Created by Our Seasoned Full Stack Developers
        </h1>
        <p>
            Helping you achieve success is in our DNA.
            Our <span class="fs-vemployees">vEmployees</span> act as an extension
            of your team, working consistently toward maximizing your business growth.
        </p>
    </div>

    <!-- Slider -->
    <div class="fs-slider-container">
        <div class="fs-slider-wrapper" id="fsSliderWrapper">

            <!-- Slide 1 -->
            <div class="fs-slide">
                <div class="fs-slide-image">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600" alt="">
                </div>
                <div class="fs-slide-content">
                    <h2>Mobile Cloud System using React Native & Dotnet</h2>
                    <p>
                        A software company struggled with an unstable system built by freelancers.
                        Our team migrated it to a scalable offshore solution.
                    </p>
                    <a href="#" class="fs-read-more">Read more</a>
                    <div class="fs-meta">
                        <p><strong>Industry:</strong> IT Services</p>
                        <p><strong>Location:</strong> Dublin, Ireland</p>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="fs-slide">
                <div class="fs-slide-image">
                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=600" alt="">
                </div>
                <div class="fs-slide-content">
                    <h2>E-Commerce Platform Transformation</h2>
                    <p>
                        A retail brand modernized its legacy platform,
                        improving performance by 300% and conversions significantly.
                    </p>
                    <a href="#" class="fs-read-more">Read more</a>
                    <div class="fs-meta">
                        <p><strong>Industry:</strong> E-Commerce</p>
                        <p><strong>Location:</strong> London, UK</p>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="fs-slide">
                <div class="fs-slide-image">
                    <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=600" alt="">
                </div>
                <div class="fs-slide-content">
                    <h2>Healthcare Management System</h2>
                    <p>
                        A HIPAA-compliant patient management platform
                        that reduced administrative overhead by 50%.
                    </p>
                    <a href="#" class="fs-read-more">Read more</a>
                    <div class="fs-meta">
                        <p><strong>Industry:</strong> Healthcare</p>
                        <p><strong>Location:</strong> New York, USA</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Dots -->
        <div class="fs-dots" id="fsDots"></div>
    </div>

    <!-- CTA -->
    <div class="fs-cta-button">
        <button>Get Started</button>
    </div>

</div>
<!-- FAQ Section start -->
 <!-- FAQ SECTION -->
     <div class="faq-to-lst-bcg"
      <section class="clx-faq-section">
          <div class="clx-faq-container">
         
         <div class="clx-faq-left">
             <h2>Frequently Asked Questions:</h2>
             <p class="clx-faq-subtext">Do you have more questions?</p>
            <button class="clx-faq-btn">LET'S ANSWER</button>
        </div>

        <div class="clx-faq-right">

            <!-- FAQ ITEM -->
            <div class="clx-faq-item">
                <div class="clx-faq-question" onclick="toggleFAQ(this)">
                    <h3>What does a full stack developer do?</h3>
                    <div class="clx-faq-arrow">&gt;</div>
                </div>
                <div class="clx-faq-answer">
                    <div class="clx-faq-answer-content">
                        A full stack developer works on both front-end and back-end portions of an application.
                    </div>
                </div>
            </div>

            <div class="clx-faq-item">
                <div class="clx-faq-question" onclick="toggleFAQ(this)">
                    <h3>Why hire dedicated full stack developers from Clarion?</h3>
                    <div class="clx-faq-arrow">&gt;</div>
                </div>
                <div class="clx-faq-answer">
                    <div class="clx-faq-answer-content">
                        Our dedicated developers bring extensive experience and flexible engagement models.
                    </div>
                </div>
            </div>

            <div class="clx-faq-item">
                <div class="clx-faq-question" onclick="toggleFAQ(this)">
                    <h3>What skills are needed to hire full stack developers?</h3>
                    <div class="clx-faq-arrow">&gt;</div>
                </div>
                <div class="clx-faq-answer">
                    <div class="clx-faq-answer-content">
                        Frontend, backend, databases, APIs, version control, and deployment skills.
                    </div>
                </div>
            </div>
            
            <div class="clx-faq-item">
                <div class="clx-faq-question" onclick="toggleFAQ(this)">
                    <h3>Can I hire developers of my choice?</h3>
                    <div class="clx-faq-arrow">&gt;</div>
                </div>
                <div class="clx-faq-answer">
                    <div class="clx-faq-answer-content">
                        Yes, you can interview and select developers that match your requirements.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- BLOGS SECTION -->
<section class="clx-blogs-section clx-container">
    <div class="clx-blogs-header">
        <h2>Trending <span class="clx-highlight">Blogs</span></h2>
    </div>

    <div class="clx-blogs-grid">
        <div class="clx-blog-card">
            <div class="clx-blog-image">
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&h=250&fit=crop">
            </div>
            <div class="clx-blog-content">
                <h3>Dedicated Full-Stack Developers vs Freelance</h3>
                <div class="clx-blog-arrow">→</div>
            </div>
        </div>

        <div class="clx-blog-card">
            <div class="clx-blog-image">
                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=400&h=250&fit=crop">
            </div>
            <div class="clx-blog-content">
                <h3>How Full-Stack Developers Help Startups</h3>
                <div class="clx-blog-arrow">→</div>
            </div>
        </div>

        <div class="clx-blog-card">
            <div class="clx-blog-image">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=400&h=250&fit=crop">
            </div>
            <div class="clx-blog-content">
                <h3>Top Full Stack Development Companies</h3>
                <div class="clx-blog-arrow">→</div>
            </div>
        </div>
    </div>

    <div class="clx-read-more">
        <button>READ MORE BLOGS</button>
    </div>
</section>

<!-- CONTACT SECTION -->
<div class="fs-contact-wrapper">

    <!-- Header -->
    <div class="fs-contact-header">
        <h2>
            Get Started with
            <span>2 Week Risk-Free Trial</span>
        </h2>
        <p>
            Clarion's offshore development team will contact you within 48 hours.
        </p>
    </div>

    <!-- Form -->
    <form id="fsContactForm">
        
        <!-- Row 1 -->
        <div class="row">
            <div class="col-md-6 fs-contact-field">
                <input
                    type="text"
                    class="fs-contact-control"
                    placeholder="Full Name"
                    required
                >
            </div>

            <div class="col-md-6 fs-contact-field">
                <input
                    type="email"
                    class="fs-contact-control"
                    placeholder="Email Address*"
                    required
                >
            </div>
        </div>

        <!-- Row 2 -->
        <div class="row">
            <div class="col-md-6 fs-contact-field">
                <input
                type="text"
                    class="fs-contact-control"
                    placeholder="Company Name"
                    >
                </div>

            <div class="col-md-6 fs-contact-field">
                <input
                    type="tel"
                    class="fs-contact-control"
                    placeholder="Phone Number"
                >
            </div>
        </div>

        <!-- Message -->
        <div class="fs-contact-field">
            <textarea
                class="fs-contact-control fs-contact-textarea"
                placeholder="Tell us a bit about your requirements.."
            ></textarea>
        </div>

        <!-- Recaptcha -->
        <div class="fs-contact-recaptcha">
            <div class="fs-contact-recaptcha-box">
                <input type="checkbox" id="fsRecaptcha" required>
                <label for="fsRecaptcha">I'm not a robot</label>
            </div>
        </div>
        
        <!-- Submit -->
        <button type="submit" class="fs-contact-submit">
            Get Started
        </button>

    </form>

</div>
</div>






<!-- js for effect  -->
<script src="{{ asset('js/jobs-styling.js') }}"></script>
</body>
</html>