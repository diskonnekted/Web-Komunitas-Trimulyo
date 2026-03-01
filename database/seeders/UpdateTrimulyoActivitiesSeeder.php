<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Community;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class UpdateTrimulyoActivitiesSeeder extends Seeder
{
    public function run(): void
    {
        // Data from Trimulyo Website
        $activities = [
            [
                'title' => 'Sosialisasi Kawasan Tanpa Asap Rokok',
                'description' => 'Kalurahan Trimulyo terus menunjukkan komitmennya dalam mewujudkan lingkungan yang sehat dan nyaman bagi masyarakat melalui kegiatan Sosialisasi Kawasan Tanpa Asap Rokok.',
                'date' => '2026-02-12 09:00:00',
                'image_keyword' => 'no-smoking,healthy',
            ],
            [
                'title' => 'Kelas Parenting bagi Warga Trimulyo',
                'description' => 'Pemerintah Kalurahan Trimulyo menggelar kelas parenting bagi warga sebagai upaya meningkatkan kualitas pengasuhan anak di lingkungan keluarga.',
                'date' => '2026-02-09 09:00:00',
                'image_keyword' => 'parenting,family,children',
            ],
            [
                'title' => 'Pemeriksaan Kesehatan Pamong Kalurahan',
                'description' => 'Dalam upaya menjaga kebugaran dan memastikan kondisi kesehatan aparatur tetap prima, Pamong Kalurahan Trimulyo mengikuti kegiatan pemeriksaan kesehatan.',
                'date' => '2026-02-06 08:00:00',
                'image_keyword' => 'medical-checkup,doctor,health',
            ],
            [
                'title' => 'Musyawarah Kalurahan Penetapan BLT Dana Desa 2026',
                'description' => 'Kalurahan Trimulyo melaksanakan Musyawarah Kalurahan (Muskal) dalam rangka penetapan penerima Bantuan Langsung Tunai Dana Desa (BLT-DD) Tahun 2026.',
                'date' => '2026-01-30 13:00:00',
                'image_keyword' => 'meeting,discussion,village-hall',
            ],
            [
                'title' => 'Kementan RI Tinjau Vaksinasi PMK di Trimulyo',
                'description' => 'Direktur Jenderal Peternakan dan Kesehatan Hewan (PKH) Kementerian Pertanian Republik Indonesia meninjau langsung pelaksanaan vaksinasi Penyakit Mulut dan Kuku (PMK) di kandang Kelompok Lestari Mulyo.',
                'date' => '2026-01-26 10:00:00',
                'image_keyword' => 'cow,cattle,farm,veterinarian',
            ],
            [
                'title' => 'Bimtek Kader Posyandu',
                'description' => 'Kalurahan Trimulyo menggelar kegiatan Bimbingan Teknis (Bimtek) Kader Posyandu sebagai upaya meningkatkan kualitas pelayanan kesehatan masyarakat, khususnya di tingkat kalurahan.',
                'date' => '2026-01-26 09:00:00',
                'image_keyword' => 'healthcare,workshop,women',
            ],
            [
                'title' => 'Peresmian POSBANKUM se-DIY',
                'description' => 'Lurah Trimulyo mengikuti kegiatan Peresmian Pos Bantuan Hukum (POSBANKUM) Kalurahan/Kelurahan se-Daerah Istimewa Yogyakarta (DIY) di Hotel Royal Ambarukmo.',
                'date' => '2026-01-20 10:00:00',
                'image_keyword' => 'legal,signing,ceremony,hotel',
            ],
            [
                'title' => 'Sapa Desa Hari Desa Nasional bersama Kapolresta',
                'description' => 'Dalam rangka memperingati Hari Desa Nasional Tahun 2026, Kapolresta Sleman menggelar kegiatan Sapa Desa yang dilaksanakan di Kalurahan Trimulyo.',
                'date' => '2026-01-15 09:00:00',
                'image_keyword' => 'police,community,speech',
            ],
            [
                'title' => 'Jalan Sehat Hari Desa Nasional',
                'description' => 'Kalurahan Trimulyo menggelar kegiatan Jalan Sehat dengan tema “Bangun Desa, Bangun Indonesia. Desa Terdepan Untuk Indonesia” untuk memperingati Hari Desa Nasional.',
                'date' => '2026-01-15 07:00:00',
                'image_keyword' => 'walking,marathon,crowd,morning',
            ],
            [
                'title' => 'Patroli Malam Tahun Baru',
                'description' => 'Kalurahan Trimulyo meningkatkan kewaspadaan keamanan dan ketertiban masyarakat dengan menggelar patroli malam Tahun Baru.',
                'date' => '2025-12-31 22:00:00',
                'image_keyword' => 'night,security,patrol,police',
            ],
        ];

        // Get Gapoktan Community (ID 1)
        $community = Community::find(1);
        
        if (!$community) {
            $this->command->error('Community ID 1 not found.');
            return;
        }

        // Get existing activities for this community or all activities to update
        // We will update the first 10 activities of Community 1 if they exist, or create them.
        $existingActivities = Activity::where('community_id', 1)->orderBy('id')->limit(count($activities))->get();

        foreach ($activities as $index => $data) {
            $imageUrl = "https://source.unsplash.com/800x600/?" . $data['image_keyword'];
            
            if (isset($existingActivities[$index])) {
                // Update existing
                $existingActivities[$index]->update([
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'date' => $data['date'],
                    'image' => $imageUrl,
                ]);
                $this->command->info("Updated activity: {$data['title']}");
            } else {
                // Create new
                Activity::create([
                    'community_id' => 1,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'date' => $data['date'],
                    'image' => $imageUrl,
                    'location' => 'Kalurahan Trimulyo',
                ]);
                $this->command->info("Created activity: {$data['title']}");
            }
        }
        
        // Also update any remaining activities with null images in the whole table
        $emptyImageActivities = Activity::whereNull('image')->orWhere('image', '')->get();
        foreach ($emptyImageActivities as $activity) {
            $keyword = 'community,village';
            if (str_contains(strtolower($activity->title), 'rapat')) $keyword = 'meeting';
            if (str_contains(strtolower($activity->title), 'tani')) $keyword = 'farming';
            if (str_contains(strtolower($activity->title), 'ternak')) $keyword = 'cattle';
            if (str_contains(strtolower($activity->title), 'senam')) $keyword = 'exercise';
            
            $activity->update([
                'image' => "https://source.unsplash.com/800x600/?{$keyword}"
            ]);
            $this->command->info("Fixed empty image for: {$activity->title}");
        }
    }
}
