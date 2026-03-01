<?php

namespace Database\Seeders;

use App\Models\Community;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StatisticsDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::where('email', 'like', '%@demo.local')->delete();

        $now = now();
        $months = collect(range(0, 11))->map(function ($i) use ($now) {
            return $now->copy()->subMonths(11 - $i)->startOfMonth();
        });

        $communities = Community::all();
        if ($communities->isEmpty()) {
            $communities = collect([null]);
        }

        foreach ($months as $mIndex => $monthStart) {
            $monthEnd = $monthStart->copy()->endOfMonth();
            foreach ($communities as $community) {
                $base = 3 + ($mIndex % 4);
                $newUsers = random_int(max(1, $base - 1), $base + 3);
                for ($i = 0; $i < $newUsers; $i++) {
                    $createdAt = Carbon::createFromTimestamp(random_int($monthStart->timestamp, $monthEnd->timestamp));
                    $name = 'Demo User ' . ($community?->name ?? 'Umum') . ' ' . $monthStart->format('M Y') . ' #' . ($i + 1);
                    $email = 'demo_' . ($community?->id ?? 'general') . '_' . $monthStart->format('Ym') . '_' . $i . '@demo.local';
                    User::create([
                        'name' => $name,
                        'email' => $email,
                        'password' => Hash::make('password'),
                        'role' => 'user',
                        'community_id' => $community?->id,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }
            }
        }
    }
}
