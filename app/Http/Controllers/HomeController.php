<?php

namespace App\Http\Controllers;

use App\Models\CareerJob;
use Illuminate\Http\Request;
use App\Models\Team;

class HomeController extends Controller
{
    public function index()
    {
        return view('newTemp.pages.index');
    }

    public function about()
    {
        return view('newTemp.pages.about');
    }

    public function services()
    {
        return view('newTemp.pages.services');
    }

    public function team()
    {
        $teams = Team::with('members')->get();

        return view('newTemp.pages.team', compact('teams'));
    }

    public function contact()
    {
        return view('newTemp.pages.get-quote');
    }

    public function getJobs()
    {
        $jobsQuery = CareerJob::where('is_active', true);
        $totalJobs = $jobsQuery->count();
        $jobs = $jobsQuery->latest()->take(9)->get();

        return view('newTemp.pages.career', compact('jobs', 'totalJobs'));
    }

    public function getAllJobs()
    {
        $jobs = CareerJob::where('is_active', true)->latest()->paginate(10);

        return view('jobs.all_job', compact('jobs'));
    }

    public function showJobDetails($slug)
    {
        $job = CareerJob::where('slug', $slug)->firstOrFail();
        return view('jobs.show_job', compact('job'));
    }

    public function getServicePageByName($getServicePageByName)
    {
        $view = "newTemp.pages.services.services";
        return view($view, [
            'pageTitle' => ucwords(str_replace('-', ' ', $getServicePageByName)),
            'pageDescription' => 'Detailed information about our ' . str_replace('-', ' ', $getServicePageByName) . ' services.'
        ]);
    }

}