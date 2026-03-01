<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Community;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Course::query()->with('community');

        // Filter by community if community admin
        if (auth()->user()->isCommunityAdmin()) {
            $query->where('community_id', auth()->user()->community_id);
        } elseif ($request->filled('community_id')) {
            // Filter by specific community for super admin
            $query->where('community_id', $request->community_id);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $courses = $query->latest()->paginate(10)->withQueryString();
        
        // Get communities for filter dropdown (Super Admin only)
        $communities = auth()->user()->isSuperAdmin() ? Community::all() : [];

        return view('admin.courses.index', compact('courses', 'communities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (auth()->user()->isCommunityAdmin()) {
            $communities = Community::where('id', auth()->user()->community_id)->get();
        } else {
            $communities = Community::all();
        }
        
        return view('admin.courses.create', compact('communities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'community_id' => 'required|exists:communities,id',
            'description' => 'required|string',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240', // 10MB max
            'author' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title) . '-' . Str::random(5);
        
        // Handle Image Upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('courses/images', 'public');
            $data['image'] = Storage::url($path);
        }

        // Handle File Upload
        if ($request->hasFile('file_path')) {
            $path = $request->file('file_path')->store('courses/files', 'public');
            $data['file_path'] = Storage::url($path);
        }

        // Handle YouTube URL (convert to embed if necessary)
        if (!empty($data['video_url'])) {
            $data['video_url'] = $this->convertYoutubeToEmbed($data['video_url']);
        }

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        // Check authorization
        if (auth()->user()->isCommunityAdmin() && $course->community_id !== auth()->user()->community_id) {
            abort(403);
        }

        if (auth()->user()->isCommunityAdmin()) {
            $communities = Community::where('id', auth()->user()->community_id)->get();
        } else {
            $communities = Community::all();
        }

        return view('admin.courses.edit', compact('course', 'communities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        // Check authorization
        if (auth()->user()->isCommunityAdmin() && $course->community_id !== auth()->user()->community_id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'community_id' => 'required|exists:communities,id',
            'description' => 'required|string',
            'content' => 'required|string',
            'video_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx|max:10240',
            'author' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title) . '-' . Str::random(5);

        // Handle Image Upload
        if ($request->hasFile('image')) {
            // Delete old image if it's a local file
            if ($course->image && str_contains($course->image, 'storage/')) {
                $oldPath = str_replace('/storage/', '', $course->image);
                Storage::disk('public')->delete($oldPath);
            }
            
            $path = $request->file('image')->store('courses/images', 'public');
            $data['image'] = Storage::url($path);
        }

        // Handle File Upload
        if ($request->hasFile('file_path')) {
            // Delete old file
             if ($course->file_path && str_contains($course->file_path, 'storage/')) {
                $oldPath = str_replace('/storage/', '', $course->file_path);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('file_path')->store('courses/files', 'public');
            $data['file_path'] = Storage::url($path);
        }

        // Handle YouTube URL
        if (!empty($data['video_url'])) {
            $data['video_url'] = $this->convertYoutubeToEmbed($data['video_url']);
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
         // Check authorization
        if (auth()->user()->isCommunityAdmin() && $course->community_id !== auth()->user()->community_id) {
            abort(403);
        }

        // Delete files
        if ($course->image && str_contains($course->image, 'storage/')) {
            $oldPath = str_replace('/storage/', '', $course->image);
            Storage::disk('public')->delete($oldPath);
        }
        
        if ($course->file_path && str_contains($course->file_path, 'storage/')) {
            $oldPath = str_replace('/storage/', '', $course->file_path);
            Storage::disk('public')->delete($oldPath);
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil dihapus.');
    }

    /**
     * Helper to convert YouTube URL to Embed URL
     */
    private function convertYoutubeToEmbed($url)
    {
        $shortUrlRegex = '/youtu.be\/([a-zA-Z0-9_-]+)\??/i';
        $longUrlRegex = '/youtube.com\/((?:embed)|(?:watch))((?:\?v\=)|(?:\/))([a-zA-Z0-9_-]+)/i';

        if (preg_match($longUrlRegex, $url, $matches)) {
            $youtube_id = $matches[count($matches) - 1];
        }

        if (preg_match($shortUrlRegex, $url, $matches)) {
            $youtube_id = $matches[count($matches) - 1];
        }

        if (isset($youtube_id)) {
            return 'https://www.youtube.com/embed/' . $youtube_id;
        }
        
        return $url;
    }
}
