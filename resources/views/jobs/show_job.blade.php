@extends('newTemp.layout.main')

@section('title', $job->title)

@section('content')

<section class="breadcrumb-area text-center position-relative">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

    <div class="container py-5 position-relative">
        <h1 class="fw-bold text-white">All Job Openings</h1>
        <p class="text-white">
            Explore exciting career opportunities with us
        </p>
    </div>
</section>

<div class="container my-5">

    {{-- Bordered Box for Title, Experience, Location --}}
    <div class="border p-4 rounded mb-4 shadow-sm">
    <h2 class="fw-bold">{{ $job->title }}</h2>

    <div class="d-flex flex-column flex-md-row gap-5 mt-3">
        <div class="d-flex align-items-start gap-3">
            <i class="fa fa-briefcase mt-1" aria-hidden="true" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Experience</strong>
                <p class="mt-2">{{ $job->experience ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="d-flex align-items-start gap-3">
            <i class="fa fa-map-marker mt-1" aria-hidden="true" style="font-size: 1.5rem;"></i>
            <div>
                <strong>Location</strong>
                <p class="mt-2">{{ $job->location ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
    {{-- Description --}}
        @if($job->description)
        <div class="mb-3 fs-6 lh-lg">
            <h5 class="fw-bold">Description:</h5>
            {!! $job->description !!}
        </div>
        @endif
    {{-- Technologies --}}
    @if($job->technologies)
    <div class="mb-3 fs-6 lh-lg ">
        <h5 class="fw-bold">Technologies:</h5>
        {!! $job->technologies !!}
    </div>
    @endif

    {{-- Role --}}
    @if($job->about_role)
    <div class="mb-3 fs-6 lh-lg ">
        <h5 class="fw-bold">Role:</h5>
        {!! $job->about_role !!}
    </div>
    @endif

    {{-- Responsibilities --}}
    @if($job->responsibilities)
    <div class="mb-3 fs-6 lh-lg" >
        <h5 class="fw-bold">Responsibilities:</h5>
        {!! $job->responsibilities !!}
    </div>
    @endif

    {{-- Requirements --}}
    @if($job->requirements)
    <div class="mb-3 fs-6 lh-lg">
        <h5 class="fw-bold">Requirements:</h5>
        {!! $job->requirements !!}
    </div>
    @endif

    {{-- Back Button --}}
    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">
        Jobs
    </a>
</div>
@endsection