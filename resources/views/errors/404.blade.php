@extends('newTemp.layout.main')
@section('title', '404 Error Page')
@section('content')

<div class="page-header parallaxie">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="wow fadeInUp">Page not found</h1>
                    <nav class="wow fadeInUp" data-wow-delay="0.2s">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">404 error page</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="error-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="error-page-image wow fadeInUp">
                    <img src="{{ asset('images/404-error-img.png') }}" alt="">
                </div>
                <div class="error-page-content">
                    <div class="section-title">
                        <h2 class=" wow fadeInUp" data-wow-delay="0.2s"><span>Oops!</span> page not found</h2>
                    </div>
                    <div class="error-page-content-body">
                        <p class="wow fadeInUp" data-wow-delay="0.4s">The page you are looking for does not exist.</p>
                        <a class="btn-default wow fadeInUp" data-wow-delay="0.6s" href="{{ url('/') }}">back to home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
