<?php

namespace App\Http\Controllers;

use App\Models\Team;

class TeamController extends Controller
{
    public function index()
    {
        // Fetch all teams with their members
        $teams = Team::with('members')->get();

        // Send data to frontend view
        return view('newTemp.pages.team', compact('teams'));
    }
}
