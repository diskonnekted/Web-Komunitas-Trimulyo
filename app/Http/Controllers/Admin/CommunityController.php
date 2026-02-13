<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CommunityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isSuperAdmin()) {
            $communities = Community::latest()->paginate(10);
        } else {
            // Community Admin only sees their own community
            $communities = Community::where('id', $user->community_id)->paginate(10);
        }

        return view('admin.communities.index', compact('communities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.communities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('communities', 'public');
            $data['image'] = $imagePath;
        }

        Community::create($data);

        return redirect()->route('admin.communities.index')->with('success', 'Community created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Community $community)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->community_id !== $community->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('admin.communities.edit', compact('community'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Community $community)
    {
        $user = auth()->user();

        if (!$user->isSuperAdmin() && $user->community_id !== $community->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($community->image) {
                Storage::disk('public')->delete($community->image);
            }
            $imagePath = $request->file('image')->store('communities', 'public');
            $data['image'] = $imagePath;
        }

        $community->update($data);

        return redirect()->route('admin.communities.index')->with('success', 'Community updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Community $community)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($community->image) {
            Storage::disk('public')->delete($community->image);
        }

        $community->delete();

        return redirect()->route('admin.communities.index')->with('success', 'Community deleted successfully.');
    }
}
