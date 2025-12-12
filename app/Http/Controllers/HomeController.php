<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        return view('newTemp.pages.career');
    }

    public function team()
    {
        return view('newTemp.pages.team');
    }

    public function contact()
    {
        return view('newTemp.pages.get-quote');
    }


}
