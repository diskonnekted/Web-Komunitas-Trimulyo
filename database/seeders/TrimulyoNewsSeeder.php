<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\Community;
use Illuminate\Support\Str;

class TrimulyoNewsSeeder extends Seeder
{
    public function run()
    {
        // 1. Get Community 1 (Gapoktan) for linking relevant news
        $gapoktan = Community::find(1);

        $newsData = [
            [
                'title' => 'Dorong Lingkungan Sehat, Kalurahan Trimulyo Sosialisasikan Kawasan Tanpa Asap Rokok',
                'slug' => Str::slug('Dorong Lingkungan Sehat, Kalurahan Trimulyo Sosialisasikan Kawasan Tanpa Asap Rokok'),
                'content' => 'Trimulyo – Kalurahan Trimulyo terus menunjukkan komitmennya dalam mewujudkan lingkungan yang sehat dan nyaman bagi masyarakat. Hal tersebut diwujudkan melalui kegiatan Sosialisasi Kawasan Tanpa Asap Rokok yang dilaksanakan pada Rabu. Kegiatan ini bertujuan untuk meningkatkan kesadaran masyarakat akan bahaya rokok dan pentingnya udara bersih.',
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category' => 'Kesehatan',
                'author' => 'Admin Trimulyo',
                'created_at' => '2026-02-11 09:00:00', // Assuming recent Wednesday
            ],
            [
                'title' => 'Tingkatkan Kualitas Pengasuhan, Trimulyo Adakan Kelas Parenting bagi Warga',
                'slug' => Str::slug('Tingkatkan Kualitas Pengasuhan, Trimulyo Adakan Kelas Parenting bagi Warga'),
                'content' => 'Trimulyo — Pemerintah Kalurahan Trimulyo menggelar kelas parenting bagi warga sebagai upaya meningkatkan kualitas pengasuhan anak di lingkungan keluarga. Kegiatan tersebut dilaksanakan pada Senin (9/2/2026) di Aula Kalurahan Trimulyo. Kelas ini menghadirkan narasumber ahli psikologi anak untuk memberikan wawasan kepada orang tua.',
                'image' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category' => 'Pendidikan',
                'author' => 'Admin Trimulyo',
                'created_at' => '2026-02-09 10:00:00',
            ],
            [
                'title' => 'Jaga Kebugaran, Pamong Kalurahan Trimulyo Ikuti Pemeriksaan Kesehatan',
                'slug' => Str::slug('Jaga Kebugaran, Pamong Kalurahan Trimulyo Ikuti Pemeriksaan Kesehatan'),
                'content' => 'Trimulyo – Dalam upaya menjaga kebugaran dan memastikan kondisi kesehatan aparatur tetap prima, Pamong Kalurahan Trimulyo mengikuti kegiatan pemeriksaan kesehatan pada Jumat, 6 Februari 2026 mulai pukul 08.00 WIB. Pemeriksaan meliputi cek tensi, gula darah, kolesterol, dan konsultasi dokter.',
                'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category' => 'Kesehatan',
                'author' => 'Admin Trimulyo',
                'created_at' => '2026-02-06 08:00:00',
            ],
            [
                'title' => 'Melalui Musyawarah Kalurahan, Trimulyo Tetapkan Penerima BLT Dana Desa Tahun 2026',
                'slug' => Str::slug('Melalui Musyawarah Kalurahan, Trimulyo Tetapkan Penerima BLT Dana Desa Tahun 2026'),
                'content' => 'Trimulyo — Kalurahan Trimulyo melaksanakan Musyawarah Kalurahan (Muskal) dalam rangka penetapan penerima Bantuan Langsung Tunai Dana Desa (BLT-DD) Tahun 2026 pada Jumat (30/1/2026). Kegiatan ini merupakan tahapan penting untuk memastikan bantuan tepat sasaran kepada warga yang membutuhkan.',
                'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category' => 'Pemerintahan',
                'author' => 'Admin Trimulyo',
                'created_at' => '2026-01-30 13:00:00',
            ],
            [
                'title' => 'Dirjen Peternakan dan Kesehatan Hewan Kementan RI Tinjau Langsung Vaksinasi PMK',
                'slug' => Str::slug('Dirjen Peternakan dan Kesehatan Hewan Kementan RI Tinjau Langsung Vaksinasi PMK'),
                'content' => 'Trimulyo – Direktur Jenderal Peternakan dan Kesehatan Hewan (PKH) Kementerian Pertanian Republik Indonesia, Agung Suganda, meninjau langsung pelaksanaan vaksinasi Penyakit Mulut dan Kuku (PMK) di kandang Kelompok Lestari Mulyo, Kalirase. Kunjungan ini untuk memastikan kesehatan hewan ternak di wilayah Trimulyo terjamin.',
                'image' => 'https://images.unsplash.com/photo-1570042225831-d98fa7577f1e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category' => 'Pertanian',
                'author' => 'Admin Trimulyo',
                'created_at' => '2026-01-26 11:00:00',
                'community_id' => $gapoktan ? $gapoktan->id : null, // Link to Gapoktan if exists
            ],
            [
                'title' => 'Kalurahan Trimulyo Gelar Jalan Sehat Peringati Hari Desa Nasional 2026',
                'slug' => Str::slug('Kalurahan Trimulyo Gelar Jalan Sehat Peringati Hari Desa Nasional 2026'),
                'content' => 'Trimulyo – Dalam rangka memperingati Hari Desa Nasional Tahun 2026 dengan tema “Bangun Desa, Bangun Indonesia. Desa Terdepan Untuk Indonesia”, Kalurahan Trimulyo menggelar kegiatan Jalan Sehat pada Kamis, 15 Januari 2026. Acara ini diikuti oleh ribuan warga dengan antusias.',
                'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'category' => 'Kegiatan',
                'author' => 'Admin Trimulyo',
                'created_at' => '2026-01-15 07:00:00',
            ],
        ];

        foreach ($newsData as $data) {
            News::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );
        }
        
        $this->command->info('Berita Kalurahan Trimulyo berhasil ditambahkan!');
    }
}
