<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EnsureGapoktanAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'ketua@gapoktan.com'],
            [
                'name' => 'Ketua Gapoktan',
                'password' => Hash::make('password'),
                'role' => 'community_admin',
                'community_id' => 1,
                'position' => 'Ketua',
            ]
        );
    }
}
