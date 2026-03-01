<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class LocationController extends Controller
{
    public function index()
    {
        $activities = Activity::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();
            
        return view('location.index', compact('activities'));
    }
}
