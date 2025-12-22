@extends('newTemp.layout.main')

@section('title', 'Team - T&A IT SOLUTIONS')

@section('content')

    <!--Breadcrumb Area-->
    <section class="breadcrumb-area banner-4">
        <div class="text-block">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-7">
                        <div class="bread-titlev2">
                            <h1 class="wow fadeInUp text-light" data-wow-delay=".2s">The minds shaping our digital solutions
                            </h1>
                            <p class="mt20 wow fadeInUp text-light" data-wow-delay=".4s">Our team is always ready for any
                                challenge</p>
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

    <!--Start Team Leaders (Static Managing Directors)-->
    {{-- <section class="team bg-gradient99 pad-tb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="common-heading ptag">
                    <span>We Are Awesome</span>
                    <h2>Our Managing Directors</h2>
                    <p class="mb0">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <!-- Static MD Cards (No change here) -->
        </div>
    </div> --}}
    </section>
    <!--End Team Leaders-->

    <!--Start Team Members (Dynamic)-->
    <section class="team pad-tb deep-dark">
        <div class="container">
    
            <br>
            <div class="row">
                @foreach ($teams as $team)
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="common-heading ptag">
                                <span>We Are Awesome</span>
                                <h2>Our {{ $team->name }}</h2>
                                <p class="mb0">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                </p>
                            </div>
                        </div>
                    </div>
                    @foreach ($team->members as $member)
                        <div class="col-lg-3 col-sm-6">
                            <div class="full-image-card hover-scale">
                                <div class="image-div">
                                    <a href="#">
                                        @if ($member->photo)
                                            <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}"
                                                class="img-fluid" />
                                        @else
                                            <img src="{{ asset('newTemp/images/team/default.jpg') }}"
                                                alt="{{ $member->name }}" class="img-fluid" />
                                        @endif
                                    </a>
                                </div>
                                <div class="info-text-block">
                                    <h4><a href="#">{{ $member->name }}</a></h4>
                                    <p>{{ $member->position }}</p>
                                    @if ($member->linkedin_profile)
                                        <a href="{{ $member->linkedin_profile }}" target="_blank">LinkedIn</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
    </section>
    <!--End Team Members-->

@endsection
