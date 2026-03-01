<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Community;
use App\Models\Activity;
use App\Models\User;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Award;
use App\Models\Course;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('communities:dedupe', function () {
    $groups = Community::all()->groupBy(fn($c) => trim(mb_strtolower($c->name)));
    $fixed = 0;
    foreach ($groups as $name => $items) {
        if ($items->count() <= 1) continue;
        $keep = $items->sortBy('id')->first();
        $dups = $items->where('id','!=',$keep->id);

        foreach ($dups as $dup) {
            Activity::where('community_id', $dup->id)->update(['community_id' => $keep->id]);
            User::where('community_id', $dup->id)->update(['community_id' => $keep->id]);
            News::where('community_id', $dup->id)->update(['community_id' => $keep->id]);
            Gallery::where('community_id', $dup->id)->update(['community_id' => $keep->id]);
            Award::where('community_id', $dup->id)->update(['community_id' => $keep->id]);
            Course::where('community_id', $dup->id)->update(['community_id' => $keep->id]);
            $dup->delete();
            $fixed++;
        }
        $this->info("Merged duplicates for '{$keep->name}' into ID {$keep->id}");
    }
    $this->info("Done. {$fixed} duplicate records removed.");
})->purpose('Merge and remove duplicate communities by name, reassigning relations to the earliest record');

Artisan::command('activities:dedupe', function () {
    $all = Activity::with('galleries')->get();
    $groups = $all->groupBy(function ($a) {
        $key = trim(mb_strtolower($a->title)) . '|' . ($a->community_id ?? 0);
        return $key;
    });
    $removed = 0;
    foreach ($groups as $key => $items) {
        if ($items->count() <= 1) continue;
        $keep = $items->sortBy('id')->first();
        $dups = $items->where('id', '!=', $keep->id);
        foreach ($dups as $dup) {
            foreach ($dup->galleries as $g) {
                $g->activity_id = $keep->id;
                $g->save();
            }
            $dup->delete();
            $removed++;
        }
        $this->info("Merged activities '{$keep->title}' (community {$keep->community_id}) into ID {$keep->id}");
    }
    $this->info("Done. {$removed} duplicate activities removed.");
})->purpose('Merge and remove duplicate activities by title and community, reassigning galleries');
