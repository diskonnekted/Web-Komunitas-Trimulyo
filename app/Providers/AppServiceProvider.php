<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Activity;
use App\Models\News;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Activity::saved(function (Activity $activity) {
            try {
                if (!$activity->date) {
                    return;
                }
                if ($activity->news_id) {
                    return;
                }
                if ($activity->date->isPast()) {
                    $content = $activity->description ?? '';
                    if (!empty($activity->output_description)) {
                        $content .= "\n\n<hr/>\n<h3>Output Kegiatan</h3>\n<p>{$activity->output_description}</p>";
                    }
                    if (!empty($activity->participants)) {
                        $content .= "\n\n<h4>Partisipan</h4>\n<p>{$activity->participants}</p>";
                    }
                    if (!empty($activity->committee)) {
                        $content .= "\n\n<h4>Panitia</h4>\n<p>{$activity->committee}</p>";
                    }

                    $newsData = [
                        'title' => $activity->title,
                        'content' => $content,
                        'category' => 'KEGIATAN',
                        'author' => optional(auth()->user())->name ?? 'Admin',
                        'community_id' => $activity->community_id,
                        'image' => $activity->image, // reuse stored path if exists
                        'is_published' => true,
                        'published_at' => now(),
                    ];

                    $news = News::create($newsData);
                    $activity->news_id = $news->id;
                    $activity->saveQuietly();
                }
            } catch (\Throwable $e) {
                // Swallow to avoid breaking save flow
            }
        });
    }
}
