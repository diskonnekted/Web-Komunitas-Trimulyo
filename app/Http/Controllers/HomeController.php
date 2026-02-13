<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Activity;
use App\Models\News;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCommunities = Community::take(3)->get();
        $latestActivities = Activity::latest()->take(3)->get();
        $latestNews = News::latest()->take(3)->get();
        
        return view('home', compact('featuredCommunities', 'latestActivities', 'latestNews'));
    }
}
