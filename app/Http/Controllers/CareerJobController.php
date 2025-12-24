<?php

namespace App\Http\Controllers;
use App\Models\CareerJob;

use Illuminate\Http\Request;

class CareerJobController extends Controller
{
     public function index()
    {
        $jobs = CareerJob::where('is_active', true)
        ->take(10)
        ->latest()
        ->get();

        $totalJobs = CareerJob::where('is_active', true)->count();

        return view('newTemp.pages.career', compact('jobs','totalJobs'));
    }

    public function all()
    {
        // Fetch all active jobs
        $jobs = CareerJob::where('is_active', true)
            ->latest()
            ->get();

        return view('jobs.all', compact('jobs'));
    }

    public function show(CareerJob $job)
    {
        if (!$job->is_active) {
        abort(404);
    }
        return view('jobs.show', compact('job'));
    }
}
