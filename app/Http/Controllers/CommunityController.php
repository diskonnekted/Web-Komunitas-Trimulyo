<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\ActivityGallery;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $query = Community::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        if ($request->has('category') && $request->get('category') !== '') {
            $query->where('category', $request->get('category'));
        }

        $communities = $query->paginate(12)->withQueryString();
        
        return view('communities.index', compact('communities'));
    }

    public function show(Community $community)
    {
        $community->load(['awards', 'news', 'courses']);
        
        $activityGalleries = ActivityGallery::with('activity')
                                ->whereHas('activity', function ($q) use ($community) {
                                    $q->where('community_id', $community->id);
                                })
                                ->orderByDesc('id')
                                ->get()
                                ->unique(function ($g) {
                                    return ($g->activity_id ?? '0') . '|' . ($g->image ?? '');
                                })
                                ->values();
        
        $members = $community->users()->where('role', 'member')->get();
        
        // Get admins/officers
        $admins = $community->users()->where('role', 'community_admin')->get();
        
        // Try to find the leader specifically
        $leader = $community->users()->where('position', 'Ketua')->first();
        
        $upcomingActivities = $community->activities()
                                        ->where('date', '>=', now())
                                        ->orderBy('date', 'asc')
                                        ->take(5)
                                        ->get();

        $communityActivities = $community->activities()
                                         ->orderBy('date', 'desc')
                                         ->take(6)
                                         ->get();

        return view('communities.show', compact(
            'community',
            'members',
            'admins',
            'leader',
            'upcomingActivities',
            'activityGalleries',
            'communityActivities'
        ));
    }
}
