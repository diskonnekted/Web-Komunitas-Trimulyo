<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Community;
use Illuminate\Http\Request;

class CommunityContentController extends Controller
{
    /**
     * Get list of all communities with summary.
     */
    public function index()
    {
        $communities = Community::select('id', 'name', 'description', 'image')
            ->withCount(['news', 'galleries', 'activities'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $communities,
        ]);
    }

    /**
     * Get specific community with its content (news and photos).
     */
    public function show($id)
    {
        $community = Community::with([
            'news' => function ($query) {
                $query->where('is_published', true)
                      ->latest('published_at')
                      ->limit(10); // Limit to latest 10 news
            },
            'galleries' => function ($query) {
                $query->latest()
                      ->limit(20); // Limit to latest 20 photos
            },
            'activities' => function ($query) {
                $query->latest('date')
                      ->limit(5); // Limit to latest 5 activities
            }
        ])->find($id);

        if (!$community) {
            return response()->json([
                'success' => false,
                'message' => 'Community not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $community,
        ]);
    }
}
