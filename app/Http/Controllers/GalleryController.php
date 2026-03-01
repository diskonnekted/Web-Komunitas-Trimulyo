<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Activity;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $activities = Activity::with('galleries')
            ->whereHas('galleries')
            ->orderBy('date', 'desc')
            ->get();

        return view('galleries.index', [
            'activities' => $activities,
        ]);
    }
}
