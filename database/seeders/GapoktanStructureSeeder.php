<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GapoktanStructureSeeder extends Seeder
{
    public function run()
    {
        $communityId = 1; // Gapoktan

        $positions = [
            'Ketua' => 'Budi Santoso',
            'Wakil Ketua' => 'Slamet Riyadi',
            'Sekretaris' => 'Siti Aminah',
            'Bendahara' => 'Dewi Sartika',
            'Seksi Tanaman Pangan' => 'Joko Widodo',
            'Seksi Peternakan' => 'Agus Salim',
            'Seksi Perikanan' => 'Bambang Pamungkas',
            'Seksi P3A' => 'Supriyadi',
            'Kelompok Wanita Tani dan Tanaman Pekarangan' => 'Rina Wati',
            'Penyuluh Swadaya' => 'Hartono',
            'Humas' => 'Eko Prasetyo',
        ];

        foreach ($positions as $position => $name) {
            // Check if position already exists for this community
            $exists = User::where('community_id', $communityId)
                          ->where('position', $position)
                          ->exists();

            if (!$exists) {
                User::create([
                    'name' => $name,
                    'email' => Str::slug($position) . '@gapoktan.com',
                    'password' => Hash::make('password'),
                    'role' => 'community_admin',
                    'community_id' => $communityId,
                    'position' => $position,
                ]);
            }
        }
        
        $this->command->info('Struktur pengurus Gapoktan berhasil dibuat.');
    }
}
