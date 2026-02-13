<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $activities = Activity::with('community')->latest()->paginate(10);
        } else {
            $activities = Activity::where('community_id', $user->community_id)
                ->latest()
                ->paginate(10);
        }

        return view('admin.activities.index', compact('activities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $communities = [];
        if (auth()->user()->isSuperAdmin()) {
            $communities = Community::all();
        }

        return view('admin.activities.create', compact('communities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'community_id' => $user->isSuperAdmin() ? 'nullable|exists:communities,id' : 'nullable',
        ]);

        $data = $request->all();

        // Assign community_id
        if (!$user->isSuperAdmin()) {
            $data['community_id'] = $user->community_id;
            // Default organizer to community name if not provided
            if (empty($data['organizer']) && $user->community) {
                $data['organizer'] = $user->community->name;
            }
        }

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('activities', 'public');
            $data['image'] = $imagePath;
        }

        Activity::create($data);

        return redirect()->route('admin.activities.index')->with('success', 'Activity created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Activity $activity)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->community_id !== $activity->community_id) {
            abort(403, 'Unauthorized action.');
        }

        $communities = [];
        if ($user->isSuperAdmin()) {
            $communities = Community::all();
        }

        return view('admin.activities.edit', compact('activity', 'communities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activity $activity)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->community_id !== $activity->community_id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'community_id' => $user->isSuperAdmin() ? 'nullable|exists:communities,id' : 'nullable',
        ]);

        $data = $request->all();

        // Protect community_id for non-super admins
        if (!$user->isSuperAdmin()) {
            unset($data['community_id']);
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($activity->image) {
                Storage::disk('public')->delete($activity->image);
            }
            $imagePath = $request->file('image')->store('activities', 'public');
            $data['image'] = $imagePath;
        }

        $activity->update($data);

        return redirect()->route('admin.activities.index')->with('success', 'Activity updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activity $activity)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->community_id !== $activity->community_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($activity->image) {
            Storage::disk('public')->delete($activity->image);
        }

        $activity->delete();

        return redirect()->route('admin.activities.index')->with('success', 'Activity deleted successfully.');
    }
}
