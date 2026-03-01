<?php

namespace Database\Seeders;

use App\Models\Community;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AssignEdgeGuardMembersSeeder extends Seeder
{
    public function run(): void
    {
        $limit = 12;
        $name = 'Komunitas EdgeGuard Desa';

        $community = Community::firstOrCreate(
            ['name' => $name],
            [
                'description' => 'Komunitas EdgeGuard Desa',
                'category' => 'DIGITAL',
                'contact' => '-',
            ]
        );

        $assigned = User::where('role', 'member')
            ->whereNull('community_id')
            ->inRandomOrder()
            ->limit($limit)
            ->get();

        if ($assigned->count() < $limit) {
            $more = User::where('role', 'member')
                ->where('community_id', '!=', $community->id)
                ->inRandomOrder()
                ->limit($limit - $assigned->count())
                ->get();
            $assigned = $assigned->concat($more);
        }

        if ($assigned->isEmpty()) {
            $this->command?->warn('Tidak ada user role=member yang bisa ditugaskan.');
            return;
        }

        User::whereIn('id', $assigned->pluck('id'))
            ->update(['community_id' => $community->id]);

        $this->command?->info('Assigned ' . $assigned->count() . ' members to ' . $community->name);
        foreach ($assigned as $u) {
            $this->command?->line('- ' . ($u->email ?? $u->name));
        }
    }
}

