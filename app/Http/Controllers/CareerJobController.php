<?php

namespace App\Http\Controllers;
use App\Models\CareerJob;

use Illuminate\Http\Request;

class CareerJobController extends Controller
{
     public function index()
    {
        $jobs = CareerJob::where('is_active', true)->latest()->get();
        return view('jobs.index', compact('jobs'));
    }
    public function show(CareerJob $job)
    {
        return view('jobs.show', compact('job'));
    }
}
