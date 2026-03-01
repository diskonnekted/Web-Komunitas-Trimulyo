<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;
use Illuminate\Support\Str;

class DigitalizeActivitiesSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80', // electronics
            'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&q=80', // chip
            'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80', // teamwork tech
            'https://images.unsplash.com/photo-1518779578993-ec3579fee39f?auto=format&fit=crop&w=800&q=80', // drone/robot
            'https://images.unsplash.com/photo-1555949963-aa79dcee981d?auto=format&fit=crop&w=800&q=80', // dashboard
        ];

        $titleMap = [
            'UMKM' => 'Pelatihan Digital Marketing UMKM',
            'OLAHRAGA' => 'Turnamen e-Sport Komunitas',
            'SENI' => 'Workshop Kreasi Seni Digital',
            'LINGKUNGAN' => 'Monitoring Lingkungan Berbasis IoT',
            'INTERNET_MARKETING' => 'Optimasi Iklan Digital & SEO Lokal',
            'TTG' => 'Prototyping IoT & Teknologi Tepat Guna',
            'RELIGI' => 'Kajian Keagamaan Melalui Platform Digital',
            'PEMUDA' => 'Bootcamp Keterampilan Digital Pemuda',
            'WANITA' => 'Kelas Literasi Digital Perempuan',
            'PENDIDIKAN' => 'Literasi Digital & Keamanan Siber',
            'KESEHATAN' => 'Pengenalan HealthTech & Wearables',
            'LAINNYA' => 'Kelas Kolaborasi dan Inovasi Digital',
        ];

        $activities = Activity::all();
        foreach ($activities as $index => $a) {
            $title = $a->title ?? '';
            if (!Str::contains(Str::lower($title), ['digital', 'iot', 'e-sport', 'smart', 'ai'])) {
                $a->title = $titleMap[$a->category] ?? $titleMap['LAINNYA'];
            }

            $line = "Mengusung kolaborasi daring, praktik alat digital, dan demo perangkat.";
            if (empty($a->description)) {
                $a->description = $line;
            } elseif (!Str::contains($a->description, $line)) {
                $a->description = $line . "\n\n" . $a->description;
            }

            if (empty($a->image) || !Str::startsWith($a->image, ['http://', 'https://'])) {
                $a->image = $images[$index % count($images)];
            }

            if (empty($a->organizer)) {
                $a->organizer = 'Komunitas Digital Trimulyo';
            }

            $a->save();
        }
    }
}
