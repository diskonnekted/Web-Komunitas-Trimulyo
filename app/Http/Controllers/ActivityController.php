<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category', 'ALL');

        $query = Activity::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('organizer', 'like', "%{$search}%")
                  ->orWhereHas('community', function($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($category && $category !== 'ALL') {
            $query->where('category', $category);
        }

        // Clone query for both lists to apply same filters
        $upcoming = (clone $query)->where('date', '>=', now())->orderBy('date', 'asc')->get();
        $completed = (clone $query)->where('date', '<', now())->orderBy('date', 'desc')->get();

        $categories = [
            ['value' => 'ALL', 'label' => 'Semua Kategori'],
            ['value' => 'UMKM', 'label' => 'UMKM'],
            ['value' => 'OLAHRAGA', 'label' => 'Olahraga'],
            ['value' => 'SENI', 'label' => 'Seni Budaya'],
            ['value' => 'LINGKUNGAN', 'label' => 'Lingkungan'],
            ['value' => 'INTERNET_MARKETING', 'label' => 'Internet Marketing'],
            ['value' => 'TTG', 'label' => 'Teknologi Tepat Guna'],
            ['value' => 'RELIGI', 'label' => 'Keagamaan'],
            ['value' => 'PEMUDA', 'label' => 'Pemuda'],
            ['value' => 'WANITA', 'label' => 'Perempuan'],
            ['value' => 'PENDIDIKAN', 'label' => 'Pendidikan'],
            ['value' => 'KESEHATAN', 'label' => 'Kesehatan'],
            ['value' => 'LAINNYA', 'label' => 'Lainnya']
        ];

        return view('activities.index', compact('upcoming', 'completed', 'categories', 'search', 'category'));
    }

    public function show(Activity $activity)
    {
        return view('activities.show', compact('activity'));
    }
}
