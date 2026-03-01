<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;

class CommunityRulesSeeder extends Seeder
{
    public function run(): void
    {
        $defaultRules = [
            'Saling menghormati antar anggota.',
            'Gunakan bahasa yang sopan di grup/pertandingan.',
            'Dilarang spam dan promosi tanpa izin pengurus.',
            'Ikuti jadwal kegiatan tepat waktu.',
            'Jaga fasilitas bersama dan kebersihan lokasi kegiatan.',
        ];

        Community::chunk(100, function ($communities) use ($defaultRules) {
            foreach ($communities as $community) {
                if (empty($community->rules)) {
                    $community->rules = $defaultRules;
                    $community->save();
                }
            }
        });
    }
}
