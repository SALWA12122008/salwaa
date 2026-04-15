<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Skill;
use App\Models\Experience;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $about = About::first();
        $skills = Skill::all();
        $experiences = Experience::orderBy('tanggal_mulai', 'desc')->get();
        
        return view('portfolio.index', compact('about', 'skills', 'experiences'));
    }
}