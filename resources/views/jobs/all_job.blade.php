@extends('newTemp.layout.main')

@section('title', 'All Jobs')

@section('content')

{{-- PAGE HEADER --}}
<section class="breadcrumb-area text-center position-relative">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

    <div class="container py-5 position-relative">
        <h1 class="fw-bold text-white">All Job Openings</h1>
        <p class="text-white">
            Explore exciting career opportunities with us
        </p>
    </div>
</section>

{{-- JOB TABLE --}}
<div class="container mt-5 mb-5">
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Job Title</th>
                    <th>Location</th>
                    <th>Experience</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $job)
                <tr>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->location }}</td>
                    <td>{{ $job->experience ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('showJobDetails', $job->slug) }}" class="btn btn-sm btn-primary">
                            View Details
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- todo: - pagination ui pending -->
    <style>
        .pagination {
            display: flex !important;
        }
    </style>
    <div class="d-flex justify-content-center mb-5">
        {{ $jobs->links('pagination::bootstrap-4') }}
    </div>
</div>
@endsection