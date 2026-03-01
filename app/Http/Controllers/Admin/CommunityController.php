<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\Gallery;
use App\Models\Award;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CommunityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Community::query();

        $categories = [
            'PERTANIAN','PETERNAKAN','PERIKANAN','LINGKUNGAN','EKONOMI','DIGITAL','KEPEMUDAAN',
            'OLAHRAGA','BUDAYA','SENI','KULINER','KESEHATAN','SOSIAL','KEAGAMAAN','HOBI','TEKNOLOGI','LAINNYA'
        ];

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($user->isSuperAdmin()) {
            $communities = $query->latest()->paginate(10)->withQueryString();
        } else {
            // Community Admin only sees their own community
            $communities = $query->where('id', $user->community_id)->paginate(10)->withQueryString();
        }

        return view('admin.communities.index', compact('communities','categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = [
            'PERTANIAN','PETERNAKAN','PERIKANAN','LINGKUNGAN','EKONOMI','DIGITAL','KEPEMUDAAN',
            'OLAHRAGA','BUDAYA','SENI','KULINER','KESEHATAN','SOSIAL','KEAGAMAAN','HOBI','TEKNOLOGI','LAINNYA'
        ];

        return view('admin.communities.create', compact('categories'));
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

        $categories = [
            'PERTANIAN','PETERNAKAN','PERIKANAN','LINGKUNGAN','EKONOMI','DIGITAL','KEPEMUDAAN',
            'OLAHRAGA','BUDAYA','SENI','KULINER','KESEHATAN','SOSIAL','KEAGAMAAN','HOBI','TEKNOLOGI','LAINNYA'
        ];

        $members = $community->users()->orderBy('name')->get();

        return view('admin.communities.edit', compact('community','categories','members'));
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
            'contact_user_id' => 'nullable|exists:users,id',
            'contact_phone' => 'nullable|string|max:30',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'award_name' => 'nullable|string|max:255',
            'award_year' => 'nullable|string|max:10',
            'award_description' => 'nullable|string',
            'award_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except(['gallery_images', 'award_name', 'award_year', 'award_description', 'award_image']);

        // Sinkronkan field 'contact' dengan nama user yang dipilih agar tetap kompatibel
        if ($request->filled('contact_user_id')) {
            $selected = $community->users()->find($request->contact_user_id);
            if ($selected) {
                $data['contact'] = $selected->name;
            }
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($community->image) {
                Storage::disk('public')->delete($community->image);
            }
            $imagePath = $request->file('image')->store('communities', 'public');
            $data['image'] = $imagePath;
        }

        $community->update($data);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $file) {
                $path = $file->store('community_galleries', 'public');
                $community->galleries()->create(['image' => $path]);
            }
        }

        if (
            $request->filled('award_name') ||
            $request->filled('award_year') ||
            $request->filled('award_description') ||
            $request->hasFile('award_image')
        ) {
            $awardData = [
                'name' => $request->input('award_name') ?: 'Penghargaan Komunitas',
                'year' => $request->input('award_year') ?: now()->year,
                'description' => $request->input('award_description'),
            ];

            if ($request->hasFile('award_image')) {
                $path = $request->file('award_image')->store('awards', 'public');
                $awardData['image'] = $path;
            }

            $community->awards()->create($awardData);
        }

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

    public function bulkDestroy(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $ids = $request->input('ids', []);

        if (!is_array($ids) || count($ids) === 0) {
            return redirect()->route('admin.communities.index')->with('success', 'Tidak ada komunitas yang dipilih.');
        }

        $communities = Community::whereIn('id', $ids)->get();

        foreach ($communities as $community) {
            if ($community->image) {
                Storage::disk('public')->delete($community->image);
            }
            $community->delete();
        }

        return redirect()->route('admin.communities.index')->with('success', 'Komunitas terpilih berhasil dihapus.');
    }

    public function destroyImage(Request $request, Community $community)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->community_id !== $community->id) {
            abort(403, 'Unauthorized action.');
        }
        if ($community->image) {
            if (!str_starts_with($community->image, 'http')) {
                Storage::disk('public')->delete($community->image);
            }
            $community->image = null;
            $community->save();
        }
        return back()->with('success', 'Gambar komunitas berhasil dihapus.');
    }
    public function destroyGallery(Request $request, Community $community, Gallery $gallery)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->community_id !== $community->id) {
            abort(403, 'Unauthorized action.');
        }
        if ($gallery->community_id !== $community->id) {
            abort(403, 'Unauthorized action.');
        }
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }
        $gallery->delete();
        return back()->with('success', 'Foto galeri dihapus.');
    }

    public function destroyAward(Request $request, Community $community, Award $award)
    {
        $user = auth()->user();
        if (!$user->isSuperAdmin() && $user->community_id !== $community->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($award->community_id !== $community->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($award->image && !str_starts_with($award->image, 'http')) {
            Storage::disk('public')->delete($award->image);
        }

        $award->delete();

        return back()->with('success', 'Penghargaan berhasil dihapus.');
    }
}
