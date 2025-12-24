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

    public function career()
    {
        // select * from career_jobs where is_active = true;
         $jobs = CareerJob::where('is_active', true)
        ->latest()
        ->take(10)
        ->get();
         $totalJobs = CareerJob::where('is_active', true)->count();
        return view('newTemp.pages.career', compact('jobs','totalJobs'));
    }

    public function team()
    { 
         $teams = Team::with('members')->get();

        // return view('newTemp.pages.team');
         return view('newTemp.pages.team', compact('teams'));
    }

    public function contact()
    {
        return view('newTemp.pages.get-quote');
    }


}
