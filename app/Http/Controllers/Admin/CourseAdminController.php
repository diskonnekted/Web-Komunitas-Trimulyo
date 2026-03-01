<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CourseLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CourseAdminController extends Controller
{
    protected function authorizeAccess(Course $course)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }
        if (!in_array($user->role, ['super_admin','admin'])) {
            if ($user->community_id !== $course->community_id) {
                abort(403);
            }
        }
    }

    public function index(Course $course)
    {
        $this->authorizeAccess($course);
        $course->load(['sections.lessons' => function ($q) {
            $q->orderBy('position')->orderBy('title');
        }])->load('community');
        $levels = ['BASIC' => 'Basic', 'MEDIUM' => 'Medium', 'ADVANCED' => 'Advanced'];
        return view('admin.courses.manage', compact('course', 'levels'));
    }

    public function storeSection(Request $request, Course $course)
    {
        $this->authorizeAccess($course);
        $data = $request->validate([
            'title' => 'required|string|max:190',
            'level' => 'required|in:BASIC,MEDIUM,ADVANCED',
        ]);
        $position = (int) ($course->sections()->max('position') ?? 0) + 1;
        $base = Str::slug($data['title']);
        $slug = $base;
        $i = 2;
        while ($course->sections()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        $course->sections()->create([
            'title' => $data['title'],
            'slug' => $slug,
            'level' => $data['level'],
            'position' => $position,
            'is_published' => true,
        ]);
        return redirect()->route('admin.courses.manage', $course->slug);
    }

    public function updateSection(Request $request, Course $course, CourseSection $section)
    {
        $this->authorizeAccess($course);
        if ($section->course_id !== $course->id) {
            abort(404);
        }
        $data = $request->validate([
            'title' => 'required|string|max:190',
            'level' => 'required|in:BASIC,MEDIUM,ADVANCED',
            'position' => 'nullable|integer|min:1',
            'is_published' => 'nullable|boolean',
        ]);
        $section->update([
            'title' => $data['title'],
            'level' => $data['level'],
            'position' => $data['position'] ?? $section->position,
            'is_published' => $request->boolean('is_published', true),
        ]);
        return redirect()->route('admin.courses.manage', $course->slug);
    }

    public function destroySection(Course $course, CourseSection $section)
    {
        $this->authorizeAccess($course);
        if ($section->course_id !== $course->id) {
            abort(404);
        }
        $section->delete();
        return redirect()->route('admin.courses.manage', $course->slug);
    }

    public function storeLesson(Request $request, Course $course)
    {
        $this->authorizeAccess($course);
        $data = $request->validate([
            'section_id' => 'required|exists:course_sections,id',
            'title' => 'required|string|max:190',
            'video_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'download_url' => 'nullable|url',
            'content' => 'nullable|string',
        ]);
        $section = CourseSection::where('id', $data['section_id'])->where('course_id', $course->id)->firstOrFail();
        $position = (int) ($course->lessons()->where('section_id', $section->id)->max('position') ?? 0) + 1;
        $base = Str::slug($data['title']);
        $slug = $base;
        $i = 2;
        while ($course->lessons()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        $course->lessons()->create([
            'section_id' => $section->id,
            'title' => $data['title'],
            'slug' => $slug,
            'video_url' => $data['video_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
            'download_url' => $data['download_url'] ?? null,
            'content' => $data['content'] ?? null,
            'position' => $position,
            'is_published' => true,
        ]);
        return redirect()->route('admin.courses.manage', $course->slug);
    }

    public function updateLesson(Request $request, Course $course, CourseLesson $lesson)
    {
        $this->authorizeAccess($course);
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }
        $data = $request->validate([
            'section_id' => 'required|exists:course_sections,id',
            'title' => 'required|string|max:190',
            'video_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'download_url' => 'nullable|url',
            'content' => 'nullable|string',
            'position' => 'nullable|integer|min:1',
            'is_published' => 'nullable|boolean',
        ]);
        $section = CourseSection::where('id', $data['section_id'])->where('course_id', $course->id)->firstOrFail();
        $lesson->update([
            'section_id' => $section->id,
            'title' => $data['title'],
            'video_url' => $data['video_url'] ?? null,
            'github_url' => $data['github_url'] ?? null,
            'download_url' => $data['download_url'] ?? null,
            'content' => $data['content'] ?? null,
            'position' => $data['position'] ?? $lesson->position,
            'is_published' => $request->boolean('is_published', true),
        ]);
        return redirect()->route('admin.courses.manage', $course->slug);
    }

    public function destroyLesson(Course $course, CourseLesson $lesson)
    {
        $this->authorizeAccess($course);
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }
        $lesson->delete();
        return redirect()->route('admin.courses.manage', $course->slug);
    }

    public function reorderSections(Request $request, Course $course)
    {
        $this->authorizeAccess($course);
        $order = $request->input('order', []);
        $level = $request->input('level');
        $pos = 1;
        foreach ($order as $id) {
            $section = CourseSection::where('id', $id)->where('course_id', $course->id)->first();
            if ($section && (!$level || $section->level === $level)) {
                $section->position = $pos++;
                $section->save();
            }
        }
        return response()->json(['ok' => true]);
    }

    public function reorderLessons(Request $request, Course $course)
    {
        $this->authorizeAccess($course);
        $order = $request->input('order', []);
        $sectionId = $request->input('section_id');
        $pos = 1;
        foreach ($order as $id) {
            $lesson = CourseLesson::where('id', $id)->where('course_id', $course->id)->first();
            if ($lesson && (!$sectionId || (int)$lesson->section_id === (int)$sectionId)) {
                $lesson->position = $pos++;
                $lesson->save();
            }
        }
        return response()->json(['ok' => true]);
    }
}
