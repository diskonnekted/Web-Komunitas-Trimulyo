<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;
use App\Models\User;
use App\Models\Activity;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $now = now();
        $since30 = $now->copy()->subDays(30);

        $topActive = Community::query()
            ->withCount([
                'activities as activities_last30' => function ($q) use ($since30) {
                    $q->where('date', '>=', $since30);
                },
                'news as news_last30' => function ($q) use ($since30) {
                    $q->where('published_at', '>=', $since30);
                },
            ])
            ->orderByRaw('(coalesce(activities_last30,0) + coalesce(news_last30,0)) DESC')
            ->take(5)
            ->get();

        $topActivities = Community::withCount('activities')
            ->orderByDesc('activities_count')
            ->take(5)
            ->get();

        $topNews = Community::withCount('news')
            ->orderByDesc('news_count')
            ->take(5)
            ->get();

        // Members per month (last 12 months)
        $months = collect(range(0, 11))->map(function ($i) use ($now) {
            return $now->copy()->subMonths(11 - $i)->startOfMonth();
        });

        // Total members cumulatif hingga akhir setiap bulan
        $membersPerMonth = $months->map(function (Carbon $monthStart) {
            $monthEnd = $monthStart->copy()->endOfMonth();
            $count = User::where('created_at', '<=', $monthEnd)->count();
            return [
                'label' => $monthStart->isoFormat('MMM YYYY'),
                'count' => $count,
            ];
        });

        // Additional chart: Activities vs News per month (last 12 months)
        $activitiesPerMonth = $months->map(function (Carbon $monthStart) {
            $monthEnd = $monthStart->copy()->endOfMonth();
            return Activity::whereBetween('date', [$monthStart, $monthEnd])->count();
        });

        $newsPerMonth = $months->map(function (Carbon $monthStart) {
            $monthEnd = $monthStart->copy()->endOfMonth();
            return News::whereBetween('published_at', [$monthStart, $monthEnd])->count();
        });

        return view('admin.statistics.index', [
            'topActive' => $topActive,
            'topActivities' => $topActivities,
            'topNews' => $topNews,
            'membersLabels' => $membersPerMonth->pluck('label'),
            'membersData' => $membersPerMonth->pluck('count'),
            'monthLabels' => $months->map->isoFormat('MMM YYYY'),
            'activitiesData' => $activitiesPerMonth,
            'newsData' => $newsPerMonth,
        ]);
    }

    public function clearDemo(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        \App\Models\User::where('email', 'like', '%@demo.local')->delete();
        return redirect()->route('admin.statistics.index')->with('success', 'Data demo berhasil dibersihkan.');
    }
}
