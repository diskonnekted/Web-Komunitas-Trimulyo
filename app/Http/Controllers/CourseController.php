<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseLesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function show(Course $course)
    {
        // Arahkan semua akses ke halaman LMS baru agar pengalaman konsisten
        return redirect()->route('courses.lms', ['course' => $course->slug]);
    }

    public function learn(Course $course, CourseLesson $lesson)
    {
        // Arahkan rute lama ke rute LMS baru agar layout konsisten
        return redirect()->route('courses.lms.learn', ['course' => $course->slug, 'lesson' => $lesson->slug]);
    }
    public function lms(Course $course)
    {
        $user = Auth::user();
        $isMember = false;
        if ($user && ($user->community_id === $course->community_id || $user->role === 'super_admin')) {
            $isMember = true;
        }
        $course->load(['community', 'sections.lessons', 'lessons']);
        $currentLesson = $course->lessons()->first();
        return view('courses.lms', compact('course', 'isMember', 'currentLesson'));
    }

    public function lmsLearn(Course $course, CourseLesson $lesson)
    {
        $user = Auth::user();
        $isMember = false;
        if ($user && ($user->community_id === $course->community_id || $user->role === 'super_admin')) {
            $isMember = true;
        }
        $course->load(['community', 'sections.lessons', 'lessons']);
        $currentLesson = $lesson;
        return view('courses.lms', compact('course', 'isMember', 'currentLesson'));
    }
}
