<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;

class PublicController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        $skills = Skill::latest()->get();
        $experiences = Experience::latest()->get();
        $projects = Project::latest()->get();
        return view('public.home', compact('profile', 'skills', 'experiences', 'projects'));
    }

    public function resume()
    {
        $profile = Profile::first();
        $skills = Skill::latest()->get();
        $experiences = Experience::latest()->get();
        return view('public.resume', compact('profile', 'skills', 'experiences'));
    }

    public function jobs()
    {
        $profile = Profile::first();
        $projects = Project::latest()->get();
        return view('public.jobs', compact('profile', 'projects'));
    }

    public function blog()
    {
        $profile = Profile::first();
        return view('public.blog', compact('profile'));
    }

    public function contact()
    {
        $profile = Profile::first();
        return view('public.contact', compact('profile'));
    }
}
