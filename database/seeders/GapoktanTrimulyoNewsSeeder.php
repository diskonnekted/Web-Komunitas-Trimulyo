<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\Community;
use Illuminate\Support\Str;

class GapoktanTrimulyoNewsSeeder extends Seeder
{
    public function run(): void
    {
        $gapoktan = Community::where('name', 'Gapoktan Trimulyo')->first();
        if (!$gapoktan) {
            $this->command?->warn('Community "Gapoktan Trimulyo" tidak ditemukan. Lewati seeding berita gapoktan.');
            return;
        }

        $items = [
            [
                'title' => 'Gapoktan Trimulyo Gelar Pelatihan Budidaya Padi Organik',
                'content' => 'Gapoktan Trimulyo mengadakan pelatihan budidaya padi organik dengan materi pembuatan kompos hayati dan pengendalian hama terpadu. Kegiatan diikuti 40 anggota kelompok tani dan menghadirkan penyuluh pertanian lapangan.',
                'image' => 'https://source.unsplash.com/1200x800/?rice,farmer,training',
                'category' => 'PERTANIAN',
                'author' => 'Gapoktan Trimulyo',
                'published_at' => now()->subDays(2)->setTime(9, 0),
            ],
            [
                'title' => 'Panen Raya Bersama, Hasil Gabah Naik 15%',
                'content' => 'Hasil panen gabah anggota Gapoktan Trimulyo meningkat 15% dibanding musim lalu. Peningkatan dipicu penerapan kompos cepat dan pola tanam terjadwal.',
                'image' => 'https://source.unsplash.com/1200x800/?harvest,farmer,field',
                'category' => 'KEGIATAN',
                'author' => 'Gapoktan Trimulyo',
                'published_at' => now()->subDays(7)->setTime(8, 30),
            ],
            [
                'title' => 'Gapoktan Trimulyo Jalin Kerja Sama Pemasaran Gabah',
                'content' => 'Untuk memperluas akses pasar, Gapoktan Trimulyo menjalin kerja sama dengan koperasi kabupaten untuk penyerapan hasil gabah dengan harga berkeadilan.',
                'image' => 'https://source.unsplash.com/1200x800/?grain,market,cooperative',
                'category' => 'PROGRAM',
                'author' => 'Gapoktan Trimulyo',
                'published_at' => now()->subDays(12)->setTime(10, 0),
            ],
        ];

        foreach ($items as $n) {
            $payload = array_merge($n, [
                'slug' => Str::slug($n['title']),
                'is_published' => true,
                'community_id' => $gapoktan->id,
                'excerpt' => Str::limit(strip_tags($n['content']), 150),
            ]);

            News::updateOrCreate(
                ['slug' => $payload['slug']],
                $payload
            );
        }
    }
}

