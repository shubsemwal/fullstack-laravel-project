<header class="header-pr nav-bg-b main-header navfix fixed-top menu-dark dark-color-nav sticky">
    <div class="container-fluid m-pad">
        <div class="menu-header">
            <div class="dsk-logo d-flex align-items-center w-100 justify-content-between">
                <div>
                    <a class="nav-brand" href="{{ route('home') }}">
                        <img src="{{ asset('images/t_and_a_dark.png') }}" alt="Logo" class="mega-white-logo" />
                        <img src="{{ asset('images/t_and_a.png') }}" alt="Logo" class="mega-darks-logo" />
                    </a>

                </div>
                <div>
                    <a class="toggle d-md-none me-2 d-flex align-items-center justify-content-center" href="#" id="menuToggle">
                 <i class="fa fa-bars fs-4 text-white nav-toggle"></i>
                    </a>
                </div>

                <!-- <div class="mobile-menu2"> -->
                    <!-- <ul class="mob-nav2"> -->
                        <!-- <li class="navm-"> -->
                           
                        <!-- </li> -->
                    <!-- </ul> -->
                <!-- </div> -->
            </div>
                <div class="custom-nav" role="navigation">
                    <ul class="nav-list onepge">
                        <li><a href="{{ route('home') }}" class="menu-links">Home</a></li>
                        <li class="position-relative"><a href="{{ route('about') }}" class="menu-links">About</a></li>
                        <li class="dropdown position-relative"><a href="{{ route('services') }}" class="menu-links">Services</a>
                            <div class="dropdown-menu mega-menu shadow ">
                                <div class="row">
                                    <!-- Heading 1 -->
                                    <div class="col-md-3">
                                        <h6 class="mega-title mb-1">Web Development</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'custom-software-development'])}}">Custom Software Developement</a></li>
                                            <li><a class="dropdown-item" href="{{ route('getServicePageByName', ['serviceName' => 'web-app-development-services']) }}">Web App Development Services</a></li>
                                            <li><a class="dropdown-item" href="{{ route('getServicePageByName', ['serviceName' => 'mobile-app-services']) }}">Mobile App Services</a></li>
                                            <li><a class="dropdown-item" href="{{ route('getServicePageByName', ['serviceName' => 'php-development-services']) }}">PHP Development Services</a></li>
                                            <li><a class="dropdown-item" href="{{ route('getServicePageByName', ['serviceName' => 'python-development-services']) }}">Python Development Services</a></li>
                                            <li><a class="dropdown-item" href="{{ route('getServicePageByName', ['serviceName' => 'react-native-development']) }}">React Native Development</a></li>
                                            <li><a class="dropdown-item" href="{{ route('getServicePageByName', ['serviceName' => 'digital-transformation']) }}">Digital Transformation</a></li>
                                            <li><a class="dropdown-item" href="{{ route('getServicePageByName', ['serviceName' => 'javascript-development-outsourcing']) }}">JavaScript Development Outsourcing</a></li>
                                            <li><a class="dropdown-item" href="{{ route('getServicePageByName', ['serviceName' => 'microservices']) }}">Microservices</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 2 -->
                                    <div class="col-md-3">
                                        <h6 class="mega-title mb-1">Full Stack & Backend</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'full-stack-developer'])}}">Hire Full Stack Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'backend-developer'])}}">Hire Backend Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'dotnet-developer'])}}">Hire .NET Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'php-developer'])}}">Hire PHP Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'python-developer'])}}">Hire Python Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'java-developer'])}}">Hire Java Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'nodejs-developer'])}}">Hire NodeJS Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'laravel-developer'])}}">Hire Laravel Developer</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 3 -->
                                    <div class="col-md-3">
                                        <h6 class="mega-title mb-1">Data & Analytics</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'testing-qa'])}}">Testing & QA</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'power-bi'])}}">Power BI </a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'iot'])}}">IoT</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'it-infrastructure'])}}">IT Infrastructure</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'software-support-maintenance'])}}">Software Support & Maintenance</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'legacy-app-modernization'])}}">Legacy App Modernization</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'it-outsourcing'])}}">IT Outsourcing</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'golang-development-services'])}}">Golang Development Services</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 4 -->
                                    <div class="col-md-3">
                                        <h6 class="mega-title mb-1">Industries</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'finance-insurance'])}}">Finance & Insurance</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'healthcare'])}}">Healthcare</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'manufacturing'])}}">Manufacturing</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'retail'])}}">Retail</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'real-estate'])}}">Real Estate</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'logistics-supply-chain'])}}">Logistics & Supply Chain</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'elearning'])}}">eLearning</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'banking'])}}">Banking</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'telemedicine'])}}">Telemedicine</a></li>
                                        </ul>
                                    </div>
                                    
                                </div>
                            </div>
                        </li>
                         <li class="dropdown position-relative"><a href="{{ route('services') }}" class="menu-links">Hire Dedicated Services</a>
                            <div class="dropdown-menu mega-menu shadow ">
                                <div class="row">
                                    <!-- Heading 1 -->
                                    <div class="col-md-3">
                                             <h6 class="mega-title mb-3">AI & Data Developers</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'ai-developer'])}}">Hire AI Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'power-bi-developer'])}}">Hire Power BI Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'tableau-developer'])}}">Hire Tableau Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'azure-developer'])}}">Hire Azure Developer</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 2 -->
                                    <div class="col-md-3">
                                         <h6 class="mega-title mb-3">Cloud</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'cloud-solutions'])}}">Cloud Solutions</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'devops'])}}">DevOps</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'cloud-ai-services'])}}">Cloud & AI Services</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'site-reliability-engineering'])}}">Site Reliability Engineering</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 3 -->
                                    <div class="col-md-3">
                                       <h6 class="mega-title mb-3">Frontend Developer</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'frontend-developer'])}}">Hire Frontend Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'angular-developer'])}}">Hire Angular Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'reactjs-developer'])}}">Hire ReactJS Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'vuejs-developer'])}}">Hire VueJS Developer</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 4 -->
                                    <div class="col-md-3">
                                      <h6 class="mega-title mb-3">Mobile App Developers</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'mobile-app-developer'])}}">Hire Mobile App Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'ios-developer'])}}">Hire iOS Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'android-developer'])}}">Hire Android Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'react-native-developer'])}}">Hire React Native Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'flutter-developer'])}}">Hire Flutter Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'xamarin-developer'])}}">Hire Xamarin Developer</a></li>
                                        </ul>
                                    </div>
                                    <div class="row">
                                    <!-- CMS Developers -->
                                    <div class="col-md-3 col-sm-6 mb-4">
                                        <h6 class="mega-title mb-3">CMS Developers</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'cms-developer'])}}">Hire CMS Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'wordpress-developer'])}}">Hire WordPress Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'joomla-developer'])}}">Hire Joomla Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'drupal-developer'])}}">Hire Drupal Developer</a></li>
                                        </ul>
                                    </div>

                                    <!-- E-Commerce Developer -->
                                    <div class="col-md-3 col-sm-6 mb-4">
                                        <h6 class="mega-title mb-3">E-Commerce Developer</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'ecommerce-developer'])}}">Hire eCommerce Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'nopcommerce-developer'])}}">Hire nopCommerce Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'shopify-developer'])}}">Hire Shopify Developer</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li><a href="{{ route('getJobs') }}" class="menu-links">Career</a></li>
                        <li><a href="{{ route('team') }}" class="menu-links">Team</a></li>
                        <li><a href="{{ route('contact') }}" class="menu-links">Contact</a></li>
                    </ul>
                </div>
           
        </div>
        <!--Mobile Menu-->
        <!-- Navigation Overlay -->
        <!-- <div class="nav-overlay" id="navOverlay"></div> -->
        <!-- Main Navigation -->
        <nav id="main-nav">
			<ul class="first-nav">
				<li><a href="{{ route('home') }}" class="menu-links">Home</a></li>
            <li class="position-relative"><a href="{{ route('about') }}" class="menu-links ">About</a></li>
            <li class="dropdown position-relative"><a href="{{ route('services') }}" class="menu-links">Services</a>
            <div class="dropdown-menu mega-menu shadow ">
                <div class="row">
                    <!-- Heading 1 -->
                    <div class="col-md-3">
                        <h6 class="mega-title mb-1">Web Development</h6>
                        <ul class="mega-list list-unstyled">
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'custom-software-development'])}}">Custom Software Developement</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'react-development'])}}">Web App Development Services</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'mobile-app-services'])}}">Mobile App Services</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'php-development-services'])}}">PHP Development Services</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'python-development-services'])}}">Python Development Services</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'react-native-development'])}}">React Native Development</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'digital-transformation'])}}">Digital Transformation</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'javascript-development-outsourcing'])}}">JavaScript Development Outsourcing</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'microservices'])}}">Microservices</a></li>
                                    </ul>   
                    </div>
                    <!-- Heading 2 -->
                    <div class="col-md-3">
                                        <h6 class="mega-title mb-1">Full Stack & Backend</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'full-stack-developer'])}}">Hire Full Stack Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'backend-developer'])}}">Hire Backend Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'dotnet-developer'])}}">Hire .NET Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'php-developer'])}}">Hire PHP Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'python-developer'])}}">Hire Python Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'java-developer'])}}">Hire Java Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'nodejs-developer'])}}">Hire NodeJS Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'laravel-developer'])}}">Hire Laravel Developer</a></li>
                                        </ul>
                                    </div>
                    <!-- Heading 3 -->
                    <div class="col-md-3">
                                    <h6 class="mega-title mb-1">Data & Analytics</h6>
                                    <ul class="mega-list list-unstyled">
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'testing-qa'])}}">Testing & QA</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'power-bi'])}}">Power BI </a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'iot'])}}">IoT</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'it-infrastructure'])}}">IT Infrastructure</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'software-support-maintenance'])}}">Software Support & Maintenance</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'legacy-app-modernization'])}}">Legacy App Modernization</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'it-outsourcing'])}}">IT Outsourcing</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'golang-development-services'])}}">Golang Development Services</a></li>
                                    </ul>
                                </div>
                    <!-- Heading 4 -->
                                <div class="col-md-3">
                                    <h6 class="mega-title mb-1">Industries</h6>
                                    <ul class="mega-list list-unstyled">
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'finance-insurance'])}}">Finance & Insurance</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'healthcare'])}}">Healthcare</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'manufacturing'])}}">Manufacturing</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'retail'])}}">Retail</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'real-estate'])}}">Real Estate</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'logistics-supply-chain'])}}">Logistics & Supply Chain</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'elearning'])}}">eLearning</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'banking'])}}">Banking</a></li>
                                        <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'telemedicine'])}}">Telemedicine</a></li>
                                    </ul>
                               <li class="dropdown position-relative"><a href="{{ route('services') }}" class="menu-links">Hire Dedicated Services</a>
                            <div class="dropdown-menu mega-menu shadow ">
                                <div class="row">
                                    <!-- Heading 1 -->
                                    <div class="col-md-3">
                                             <h6 class="mega-title mb-3">AI & Data Developers</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'ai-developer'])}}">Hire AI Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'power-bi-developer'])}}">Hire Power BI Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'tableau-developer'])}}">Hire Tableau Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'azure-developer'])}}">Hire Azure Developer</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 2 -->
                                    <div class="col-md-3">
                                         <h6 class="mega-title mb-3">Cloud</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'cloud-solutions'])}}">Cloud Solutions</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'devops'])}}">DevOps</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'cloud-ai-services'])}}">Cloud & AI Services</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'site-reliability-engineering'])}}">Site Reliability Engineering</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 3 -->
                                    <div class="col-md-3">
                                       <h6 class="mega-title mb-3">Frontend Developer</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'frontend-developer'])}}">Hire Frontend Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'angular-developer'])}}">Hire Angular Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'reactjs-developer'])}}">Hire ReactJS Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'vuejs-developer'])}}">Hire VueJS Developer</a></li>
                                        </ul>
                                    </div>
                                    <!-- Heading 4 -->
                                    <div class="col-md-3">
                                      <h6 class="mega-title mb-3">Mobile App Developers</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'mobile-app-developer'])}}">Hire Mobile App Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'ios-developer'])}}">Hire iOS Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'android-developer'])}}">Hire Android Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'react-native-developer'])}}">Hire React Native Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'flutter-developer'])}}">Hire Flutter Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'xamarin-developer'])}}">Hire Xamarin Developer</a></li>
                                        </ul>
                                    </div>
                                    <div class="row">
                                    <!-- CMS Developers -->
                                    <div class="col-md-3 col-sm-6 mb-4">
                                        <h6 class="mega-title mb-3">CMS Developers</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'cms-developer'])}}">Hire CMS Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'wordpress-developer'])}}">Hire WordPress Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'joomla-developer'])}}">Hire Joomla Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'drupal-developer'])}}">Hire Drupal Developer</a></li>
                                        </ul>
                                    </div>

                                    <!-- E-Commerce Developer -->
                                    <div class="col-md-3 col-sm-6 mb-4">
                                        <h6 class="mega-title mb-3">E-Commerce Developer</h6>
                                        <ul class="mega-list list-unstyled">
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'ecommerce-developer'])}}">Hire eCommerce Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'nopcommerce-developer'])}}">Hire nopCommerce Developer</a></li>
                                            <li><a class="dropdown-item" href="{{route('getServicePageByName', ['serviceName' => 'shopify-developer'])}}">Hire Shopify Developer</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
        <li><a href="{{ route('getJobs') }}" class="menu-links">Career</a></li>
        <li><a href="{{ route('team') }}" class="menu-links">Team</a></li>
        <li><a href="{{ route('contact') }}" class="menu-links">Contact</a></li>
        </ul>
        <ul class="bottom-nav">
            <li class="prb">
                <a href="tel:+11111111111">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 384">
                        <path d="M353.188,252.052c-23.51,0-46.594-3.677-68.469-10.906c-10.719-3.656-23.896-0.302-30.438,6.417l-43.177,32.594
							c-50.073-26.729-80.917-57.563-107.281-107.26l31.635-42.052c8.219-8.208,11.167-20.198,7.635-31.448
							c-7.26-21.99-10.948-45.063-10.948-68.583C132.146,13.823,118.323,0,101.333,0H30.813C13.823,0,0,13.823,0,30.813
							C0,225.563,158.438,384,353.188,384c16.99,0,30.813-13.823,30.813-30.813v-70.323C384,265.875,370.177,252.052,353.188,252.052z" />
                    </svg>
                </a>
            </li>
            <li class="prb">
                <a href="mailto:somewebmedia@gmail.com">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                        <path d="M0 0h24v24H0z" fill="none" />
                    </svg>
                </a>
            </li>
            <li class="prb">
                <a href="skype:niwax.company?call">
                    <svg enable-background="new 0 0 24 24" height="18" viewBox="0 0 24 24" width="18" xmlns="http://www.w3.org/2000/svg">
                        <path d="m23.309 14.547c1.738-7.81-5.104-14.905-13.139-13.543-4.362-2.707-10.17.352-10.17 5.542 0 1.207.333 2.337.912 3.311-1.615 7.828 5.283 14.821 13.311 13.366 5.675 3.001 11.946-2.984 9.086-8.676zm-7.638 4.71c-2.108.867-5.577.872-7.676-.227-2.993-1.596-3.525-5.189-.943-5.189 1.946 0 1.33 2.269 3.295 3.194.902.417 2.841.46 3.968-.3 1.113-.745 1.011-1.917.406-2.477-1.603-1.48-6.19-.892-8.287-3.483-.911-1.124-1.083-3.107.037-4.545 1.952-2.512 7.68-2.665 10.143-.768 2.274 1.76 1.66 4.096-.175 4.096-2.207 0-1.047-2.888-4.61-2.888-2.583 0-3.599 1.837-1.78 2.731 2.466 1.225 8.75.816 8.75 5.603-.005 1.992-1.226 3.477-3.128 4.253z" />
                    </svg>
                </a>
            </li>
        </ul>
        </nav>

        <!-- <nav id="main-nav">
			<ul class="first-nav">
				<li><a href="#home" class="menu-links">Home</a></li>
				<li class="position-relative"><a href="{{ route('about') }}" class="menu-links dropdown-toggle ">About</a></li>
				<li class="dropdown position-relative"><a href="#services" class="menu-links">Services</a>
                                    <div class="dropdown-menu mega-menu shadow ">
                            <div class="row">
                                <div class="col-md-3">
                                    <h6 class="mega-title mb-1">Web Development</h6>
                                    <ul class="mega-list list-unstyled">
                                        <li><a class="dropdown-item" href="#">Custom Software Developement</a></li>
                                        <li><a class="dropdown-item" href="#">React Development</a></li>
                                        <li><a class="dropdown-item" href="#">Mobile App Services</a></li>
                                        <li><a class="dropdown-item" href="#">.Net Development Services</a></li>
                                        <li><a class="dropdown-item" href="#">PHP Development Services</a></li>
                                        <li><a class="dropdown-item" href="#">Python Development Services</a></li>
                                        <li><a class="dropdown-item" href="#">Digital Transformation</a></li>
                                        <li><a class="dropdown-item" href="#">Java Development Services</a></li>
                                        <li><a class="dropdown-item" href="#">Power Apps Development</a></li>
                                        <li><a class="dropdown-item" href="#">JavaScript Development Outsourcing</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="mega-title mb-1">Cloud</h6>
                                    <ul class="mega-list list-unstyled">
                                        <li><a class="dropdown-item" href="#">Cloud Solutions</a></li>
                                        <li><a class="dropdown-item" href="#">Azure</a></li>
                                        <li><a class="dropdown-item" href="#">Devops</a></li>
                                        <li><a class="dropdown-item" href="#">Cloud & AI Services</a></li>
                                        <li><a class="dropdown-item" href="#">DevSecOps</a></li>
                                        <li><a class="dropdown-item" href="#">Site Reliability Engineering</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="mega-title mb-1">Data & Analytics</h6>
                                    <ul class="mega-list list-unstyled">
                                        <li><a class="dropdown-item" href="#">Data Analytics</a></li>
                                        <li><a class="dropdown-item" href="#">Power BI Services</a></li>
                                        <li><a class="dropdown-item" href="#">Agentic AI</a></li>
                                        <li><a class="dropdown-item" href="#">Generative AI Development</a></li>
                                        <li><a class="dropdown-item" href="#">Microsoft Fabric</a></li>
                                        <li><a class="dropdown-item" href="#">Testing & QA</a></li>
                                        <li><a class="dropdown-item" href="#">IoT</a></li>
                                        <li><a class="dropdown-item" href="#">IT Infrastructure</a></li>
                                        <li><a class="dropdown-item" href="#">Software Support & Maintenance</a></li>
                                        <li><a class="dropdown-item" href="#">Legacy App Modernization</a></li>
                                        <li><a class="dropdown-item" href="#">IT Outsourcing</a></li>
                                        <li><a class="dropdown-item" href="#">SharePoint Development</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="mega-title mb-1">Industries</h6>
                                    <ul class="mega-list list-unstyled">
                                        <li><a class="dropdown-item" href="#">Finance & Insurance</a></li>
                                        <li><a class="dropdown-item" href="#">Healthcare</a></li>
                                        <li><a class="dropdown-item" href="#">Manufacturing</a></li>
                                        <li><a class="dropdown-item" href="#">Retail</a></li>
                                        <li><a class="dropdown-item" href="#">Real Estate</a></li>
                                        <li><a class="dropdown-item" href="#">Logistics & Supply Chain</a></li>
                                        <li><a class="dropdown-item" href="#">eLearning</a></li>
                                        <li><a class="dropdown-item" href="#">Banking</a></li>
                                        <li><a class="dropdown-item" href="#">Telemedicine</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div></li>
				<li><a href="#work" class="menu-links">Work</a></li>
				<li><a href="#clients" class="menu-links">Clients</a></li>
				<li><a href="#review" class="menu-links">Review</a></li>
			</ul>
			<ul class="bottom-nav">
				<li class="prb">
					<a href="tel:+11111111111">
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 384">
							<path
								d="M353.188,252.052c-23.51,0-46.594-3.677-68.469-10.906c-10.719-3.656-23.896-0.302-30.438,6.417l-43.177,32.594
							c-50.073-26.729-80.917-57.563-107.281-107.26l31.635-42.052c8.219-8.208,11.167-20.198,7.635-31.448
							c-7.26-21.99-10.948-45.063-10.948-68.583C132.146,13.823,118.323,0,101.333,0H30.813C13.823,0,0,13.823,0,30.813
							C0,225.563,158.438,384,353.188,384c16.99,0,30.813-13.823,30.813-30.813v-70.323C384,265.875,370.177,252.052,353.188,252.052z" />
						</svg>
					</a>
				</li>
				<li class="prb">
					<a href="mailto:somewebmedia@gmail.com">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
							<path
								d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
							<path d="M0 0h24v24H0z" fill="none" />
						</svg>
					</a>
				</li>
				<li class="prb">
					<a href="skype:niwax.company?call">
						<svg enable-background="new 0 0 24 24" height="18" viewBox="0 0 24 24" width="18"
							xmlns="http://www.w3.org/2000/svg">
							<path
								d="m23.309 14.547c1.738-7.81-5.104-14.905-13.139-13.543-4.362-2.707-10.17.352-10.17 5.542 0 1.207.333 2.337.912 3.311-1.615 7.828 5.283 14.821 13.311 13.366 5.675 3.001 11.946-2.984 9.086-8.676zm-7.638 4.71c-2.108.867-5.577.872-7.676-.227-2.993-1.596-3.525-5.189-.943-5.189 1.946 0 1.33 2.269 3.295 3.194.902.417 2.841.46 3.968-.3 1.113-.745 1.011-1.917.406-2.477-1.603-1.48-6.19-.892-8.287-3.483-.911-1.124-1.083-3.107.037-4.545 1.952-2.512 7.68-2.665 10.143-.768 2.274 1.76 1.66 4.096-.175 4.096-2.207 0-1.047-2.888-4.61-2.888-2.583 0-3.599 1.837-1.78 2.731 2.466 1.225 8.75.816 8.75 5.603-.005 1.992-1.226 3.477-3.128 4.253z" />
						</svg>
					</a>
				</li>
			</ul>
		</nav> -->
    </div>
</header>

<!--Mobile contact-->
<div class="popup-modal1">
    <div class="modal" id="menu-popup">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="common-heading">
                        <h4 class="mt0 mb0">Write a Message</h4>
                    </div>
                    <button type="button" class="closes" data-bs-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <div class="modal-body">
                    <div class="form-block fdgn2 mt10 mb10">
                        <form action="#" method="post" name="feedback-form">
                            <div class="fieldsets row">
                                <div class="col-md-12"><input type="text" placeholder="Full Name" name="name">
                                </div>
                                <div class="col-md-12"><input type="email" placeholder="Email Address" name="email">
                                </div>
                                <div class="col-md-12"><input type="number" placeholder="Contact Number"
                                        name="phone">
                                </div>
                                <div class="col-md-12"><input type="text" placeholder="Subject" name="subject"></div>
                                <div class="col-md-12">
                                    <textarea placeholder="Message" name="message"></textarea>
                                </div>
                            </div>
                            <div class="fieldsets mt20 pb20">
                                <button type="submit" name="submit" class="lnk btn-main bg-btn"
                                    data-bs-dismiss="modal">Submit <i class="fas fa-chevron-right fa-icon"></i><span
                                        class="circle"></span></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--Mobile contact-->

{{-- <script>
    // Menu Toggle Functionality
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('main-nav');
    const navOverlay = document.getElementById('navOverlay');
    const menuLinks = document.querySelectorAll('.menu-links');

    // Toggle menu on button click
    menuToggle.addEventListener('click', function(e) {
        e.preventDefault();
        toggleMenu();
    });

    // Close menu when clicking overlay
    navOverlay.addEventListener('click', function() {
        toggleMenu();
    });

    // Close menu when clicking menu links
    menuLinks.forEach(link => {
        link.addEventListener('click', function() {
            toggleMenu();
        });
    });

    // Toggle function
    function toggleMenu() {
        menuToggle.classList.toggle('active');
        mainNav.classList.toggle('active');
        navOverlay.classList.toggle('active');
        document.body.style.overflow = mainNav.classList.contains('active') ? 'hidden' : '';
    }

    // Smooth scroll for anchor links
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);

            if (targetSection) {
                targetSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Close menu on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && mainNav.classList.contains('active')) {
            toggleMenu();
        }
    });
</script> --}}