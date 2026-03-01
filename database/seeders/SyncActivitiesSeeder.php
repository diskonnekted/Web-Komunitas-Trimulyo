<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Activity;
use Faker\Factory as Faker;

class SyncActivitiesSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $communities = Community::all();

        // 1. Sync existing activities by organizer name
        foreach ($communities as $community) {
            Activity::where('organizer', 'LIKE', "%{$community->name}%")
                ->update(['community_id' => $community->id]);
        }

        // 2. Create dummy activities for communities that don't have any
        foreach ($communities as $community) {
            if ($community->activities()->count() == 0) {
                // Create 1 upcoming activity
                Activity::create([
                    'title' => "Pertemuan Rutin " . $community->name,
                    'description' => "Kegiatan rutin bulanan untuk membahas program kerja dan evaluasi kegiatan " . $community->name . ". Diharapkan kehadiran seluruh anggota.",
                    'date' => now()->addDays(rand(1, 30))->setTime(rand(8, 16), 0),
                    'location' => "Balai Warga Trimulyo",
                    'organizer' => $community->name,
                    'category' => $this->getCategoryForCommunity($community->name),
                    'image' => 'https://source.unsplash.com/800x600/?community,meeting',
                    'community_id' => $community->id,
                ]);

                // Create 1 past activity
                Activity::create([
                    'title' => "Evaluasi Kegiatan " . $community->name,
                    'description' => "Rapat evaluasi kegiatan bulan lalu bersama seluruh pengurus dan anggota " . $community->name . ".",
                    'date' => now()->subDays(rand(1, 30))->setTime(rand(8, 16), 0),
                    'location' => "Sekretariat " . $community->name,
                    'organizer' => $community->name,
                    'category' => $this->getCategoryForCommunity($community->name),
                    'image' => 'https://source.unsplash.com/800x600/?meeting,discussion',
                    'community_id' => $community->id,
                ]);
            }
        }
    }

    private function getCategoryForCommunity($name)
    {
        $name = strtolower($name);
        if (str_contains($name, 'tani') || str_contains($name, 'kebun') || str_contains($name, 'ikan') || str_contains($name, 'ternak')) return 'UMKM';
        if (str_contains($name, 'seni') || str_contains($name, 'budaya') || str_contains($name, 'tari') || str_contains($name, 'gamelan')) return 'SENI';
        if (str_contains($name, 'sampah') || str_contains($name, 'lingkungan') || str_contains($name, 'pohon')) return 'LINGKUNGAN';
        if (str_contains($name, 'olahraga') || str_contains($name, 'badminton') || str_contains($name, 'sepak') || str_contains($name, 'senam')) return 'OLAHRAGA';
        if (str_contains($name, 'marketing') || str_contains($name, 'digital') || str_contains($name, 'internet')) return 'INTERNET_MARKETING';
        if (str_contains($name, 'teknologi') || str_contains($name, 'ttg')) return 'TTG';
        if (str_contains($name, 'religi') || str_contains($name, 'pengajian') || str_contains($name, 'masjid')) return 'RELIGI';
        if (str_contains($name, 'pemuda') || str_contains($name, 'taruna')) return 'PEMUDA';
        if (str_contains($name, 'wanita') || str_contains($name, 'ibu')) return 'WANITA';
        if (str_contains($name, 'pendidikan') || str_contains($name, 'belajar') || str_contains($name, 'baca')) return 'PENDIDIKAN';
        if (str_contains($name, 'kesehatan') || str_contains($name, 'posyandu')) return 'KESEHATAN';
        
        return 'LAINNYA';
    }
}
