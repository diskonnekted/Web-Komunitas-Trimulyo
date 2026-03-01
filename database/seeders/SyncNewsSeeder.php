<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\News;
use Faker\Factory as Faker;

class SyncNewsSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $communities = Community::all();

        // 1. Sync existing news by author/content similarity to community name
        foreach ($communities as $community) {
            News::where('author', 'LIKE', "%{$community->name}%")
                ->orWhere('title', 'LIKE', "%{$community->name}%")
                ->update(['community_id' => $community->id]);
        }

        // 2. Create dummy news for some communities
        foreach ($communities as $index => $community) {
            // Only add news to some communities to keep it realistic
            if ($index % 2 == 0) { 
                News::create([
                    'title' => "Prestasi Terbaru " . $community->name . " di Tingkat Kabupaten",
                    'content' => $community->name . " berhasil meraih penghargaan bergengsi dalam ajang kompetisi tingkat kabupaten yang diselenggarakan pada bulan lalu. " . $faker->paragraph(5) . "\n\n" . $faker->paragraph(3),
                    'excerpt' => $community->name . " berhasil meraih penghargaan bergengsi dalam ajang kompetisi tingkat kabupaten.",
                    'image' => 'https://source.unsplash.com/800x600/?achievement,award',
                    'category' => 'PRESTASI',
                    'author' => 'Humas ' . $community->name,
                    'is_published' => true,
                    'published_at' => now()->subDays(rand(1, 60)),
                    'community_id' => $community->id,
                ]);

                News::create([
                    'title' => "Program Kerja " . $community->name . " Tahun 2026",
                    'content' => "Berikut adalah rincian program kerja yang akan dilaksanakan oleh " . $community->name . " sepanjang tahun 2026 untuk memajukan potensi anggota dan wilayah. " . $faker->paragraph(5),
                    'excerpt' => "Rincian program kerja " . $community->name . " sepanjang tahun 2026.",
                    'image' => 'https://source.unsplash.com/800x600/?planning,meeting',
                    'category' => 'KEGIATAN',
                    'author' => 'Sekretaris ' . $community->name,
                    'is_published' => true,
                    'published_at' => now()->subDays(rand(1, 14)),
                    'community_id' => $community->id,
                ]);
            }
        }
    }
}
