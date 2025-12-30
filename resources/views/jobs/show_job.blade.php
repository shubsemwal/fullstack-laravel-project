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

        <p><strong>Location:</strong> {{ $job->location ?? 'N/A' }}</p>
        <p><strong>Experience:</strong> {{ $job->experience ?? 'N/A' }}</p>
    </div>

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
    <a href="{{ route('getAllJobs') }}" class="btn btn-secondary mt-3">
        Back to Jobs
    </a>
</div>
@endsection