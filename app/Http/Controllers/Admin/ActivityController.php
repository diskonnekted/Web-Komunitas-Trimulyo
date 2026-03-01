<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\Models\Community;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Activity::with('community');

        if (!$user->isSuperAdmin()) {
            $query->where('community_id', $user->community_id);
        }

        // Filtering
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('community_id') && $user->isSuperAdmin()) {
            $query->where('community_id', $request->community_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $activities = $query->latest()->paginate(10)->withQueryString();
        
        // Get filter options
        $categories = Activity::distinct()->pluck('category');
        $communities = $user->isSuperAdmin() ? Community::all() : [];

        return view('admin.activities.index', compact('activities', 'categories', 'communities'));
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
            'speaker_name' => 'nullable|string|max:255',
            'speaker_institution' => 'nullable|string|max:255',
            'speaker_expertise' => 'nullable|string|max:255',
            'participant_rules' => 'nullable|string',
            'required_equipment' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'community_id' => $user->isSuperAdmin() ? 'nullable|exists:communities,id' : 'nullable',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'participants' => 'nullable|string',
            'committee' => 'nullable|string',
            'output_description' => 'nullable|string',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $allowed = [
            'title','description','date','location','category','organizer',
            'speaker_name','speaker_institution','speaker_expertise',
            'participant_rules','required_equipment','community_id',
            'latitude','longitude','participants','committee','output_description'
        ];
        $data = $request->only($allowed);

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

        $activity = Activity::create($data);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $path = $file->store('activity_galleries', 'public');
                $activity->galleries()->create(['image' => $path]);
            }
        }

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
            'speaker_name' => 'nullable|string|max:255',
            'speaker_institution' => 'nullable|string|max:255',
            'speaker_expertise' => 'nullable|string|max:255',
            'participant_rules' => 'nullable|string',
            'required_equipment' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'community_id' => $user->isSuperAdmin() ? 'nullable|exists:communities,id' : 'nullable',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'participants' => 'nullable|string',
            'committee' => 'nullable|string',
            'output_description' => 'nullable|string',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $allowed = [
            'title','description','date','location','category','organizer',
            'speaker_name','speaker_institution','speaker_expertise',
            'participant_rules','required_equipment','community_id',
            'latitude','longitude','participants','committee','output_description'
        ];
        $data = $request->only($allowed);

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

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $path = $file->store('activity_galleries', 'public');
                $activity->galleries()->create(['image' => $path]);
            }
        }

        return redirect()->route('admin.activities.index')->with('success', 'Activity updated successfully.');
    }

    /**
     * Store manual registration for an activity (admin-only).
     */
    public function storeRegistration(Request $request, Activity $activity)
    {
        $userAuth = auth()->user();

        if (!$userAuth->isSuperAdmin() && $userAuth->community_id !== $activity->community_id) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email'
        ]);

        $user = User::firstOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'password' => Hash::make(Str::random(12)),
                'role' => 'member',
                'community_id' => $activity->community_id
            ]
        );

        ActivityRegistration::firstOrCreate([
            'activity_id' => $activity->id,
            'user_id' => $user->id,
        ]);

        return back()->with('success', 'Peserta berhasil didaftarkan.');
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
