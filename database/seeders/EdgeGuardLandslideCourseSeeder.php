<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Course;
use Illuminate\Support\Str;

class EdgeGuardLandslideCourseSeeder extends Seeder
{
    public function run(): void
    {
        // Find or create EdgeGuard community
        $community = Community::where('name', 'like', '%EdgeGuard%')->first();
        if (!$community) {
            $community = Community::create([
                'name' => 'Komunitas EdgeGuard Desa',
                'category' => 'LINGKUNGAN',
                'description' => 'Komunitas yang berfokus pada mitigasi bencana dan pemantauan tanah longsor berbasis IoT dan partisipasi warga.',
                'contact' => 'Admin EdgeGuard - 0812-0000-0000',
                'image' => 'https://source.unsplash.com/800x600/?community,environment',
            ]);
        }

        $title = 'Landslide Monitoring with Community Training';
        // Tetapkan slug agar URL sesuai permintaan pengguna
        $slug = 'landslide-monitoring-with-community-training-sTynRq';

        Course::updateOrCreate(
            ['title' => $title, 'community_id' => $community->id],
            [
                'slug' => $slug,
                'description' => 'Pelatihan terpadu pemantauan potensi longsor menggunakan sensor sederhana dan pelibatan warga.',
                'content' => '
                    <h2>Pengenalan Sistem Monitoring Longsor</h2>
                    <p>Kelas ini membahas konsep dasar peringatan dini longsor dengan sensor kemiringan/kelembaban tanah, prosedur instalasi, dan pelaporan warga.</p>
                    <h3>Tujuan Pembelajaran</h3>
                    <ul>
                        <li>Memahami parameter utama potensi longsor</li>
                        <li>Merakit dan menguji sensor kemiringan/kelembaban</li>
                        <li>Mengoperasikan dashboard pemantauan sederhana</li>
                        <li>Menyusun SOP pelaporan dan evakuasi berbasis komunitas</li>
                    </ul>
                    <h3>Materi</h3>
                    <ol>
                        <li>Dasar Longsor dan Faktor Pemicu</li>
                        <li>Pengenalan Sensor dan Kalibrasi</li>
                        <li>Instalasi Lapangan &amp; Safety</li>
                        <li>Pengumpulan Data &amp; Visualisasi</li>
                        <li>Pelatihan Warga &amp; Simulasi</li>
                    </ol>
                ',
                'image' => 'https://source.unsplash.com/800x600/?landslide,monitoring',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'file_path' => null,
                'author' => 'Admin Komunitas EdgeGuard',
                'is_published' => true,
            ]
        );
    }
}
