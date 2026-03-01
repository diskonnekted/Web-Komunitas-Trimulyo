<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class ClearStatisticsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $count = User::where('email', 'like', '%@demo.local')->count();
        User::where('email', 'like', '%@demo.local')->delete();
        $this->command?->info("Deleted {$count} demo users.");
    }
}
