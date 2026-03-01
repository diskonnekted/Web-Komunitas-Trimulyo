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
        // Popular communities (mock logic: latest for now, ideally by member count)
        $popularCommunities = Community::withCount('users')->latest()->take(8)->get();
        
        // Upcoming activities
        $upcomingActivities = Activity::with('community')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->take(3)
            ->get();
            
        // Keep latest news for compatibility if needed, or remove if not in Next.js design
        // Next.js design doesn't show news on landing page, so we can omit or keep as extra
        
        return view('home', compact('popularCommunities', 'upcomingActivities'));
    }
}
