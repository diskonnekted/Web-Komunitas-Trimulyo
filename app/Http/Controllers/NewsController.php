<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category', 'ALL');

        $query = News::query()->where('is_published', true)->with('community');

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhereHas('community', function($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($category && $category !== 'ALL') {
            $query->where('category', $category);
        }

        $news = $query->orderBy('published_at', 'desc')->paginate(9)->withQueryString();

        $categories = [
            ['value' => 'ALL', 'label' => 'Semua Berita'],
            ['value' => 'PENGUMUMAN', 'label' => 'Pengumuman'],
            ['value' => 'KEGIATAN', 'label' => 'Laporan Kegiatan'],
            ['value' => 'PRESTASI', 'label' => 'Prestasi'],
            ['value' => 'PEMBANGUNAN', 'label' => 'Pembangunan'],
            ['value' => 'PERTANIAN', 'label' => 'Pertanian'],
            ['value' => 'LINGKUNGAN', 'label' => 'Lingkungan'],
            ['value' => 'PROGRAM', 'label' => 'Program Desa']
        ];

        // Recent news for sidebar (if needed) or highlight
        $recentNews = News::where('is_published', true)
                          ->orderBy('published_at', 'desc')
                          ->take(5)
                          ->get();

        return view('news.index', compact('news', 'categories', 'search', 'category', 'recentNews'));
    }

    public function show(News $news)
    {
        if (!$news->is_published) {
            abort(404);
        }
        
        $news->load('community');

        // Increment views
        $news->increment('views');

        // Related news
        $relatedNews = News::where('is_published', true)
                           ->with('community')
                           ->where('category', $news->category)
                           ->where('id', '!=', $news->id)
                           ->take(3)
                           ->get();

        return view('news.show', compact('news', 'relatedNews'));
    }
}
