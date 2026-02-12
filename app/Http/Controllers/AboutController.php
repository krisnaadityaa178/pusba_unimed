<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $visions = AboutUs::bySection(AboutUs::SECTION_VISION)
            ->ordered()
            ->get();

        $missions = AboutUs::bySection(AboutUs::SECTION_MISSION)
            ->ordered()
            ->get();

        $history = AboutUs::bySection(AboutUs::SECTION_HISTORY)
            ->ordered()
            ->first();

        $team = AboutUs::bySection(AboutUs::SECTION_TEAM)
            ->ordered()
            ->get();

        $facilities = AboutUs::bySection(AboutUs::SECTION_FACILITY)
            ->ordered()
            ->get();

        return view('about', compact('visions', 'missions', 'history', 'team', 'facilities'));
    }
}