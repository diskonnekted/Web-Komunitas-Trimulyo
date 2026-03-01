<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use Illuminate\Support\Str;

class DigitalizeCommunitiesSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'UMKM' => 'Komunitas UMKM Digital',
            'OLAHRAGA' => 'Komunitas e-Sport & Kebugaran Digital',
            'SENI' => 'Komunitas Kreasi Seni Digital',
            'LINGKUNGAN' => 'Komunitas EcoTech Digital',
            'INTERNET_MARKETING' => 'Komunitas Digital Marketing',
            'TTG' => 'Komunitas Tech Innovators (TTG) Digital',
            'RELIGI' => 'Komunitas Religi Digital',
            'PEMUDA' => 'Komunitas Pemuda Digital',
            'WANITA' => 'Komunitas Perempuan Digital',
            'PENDIDIKAN' => 'Komunitas EduTech',
            'KESEHATAN' => 'Komunitas HealthTech',
            'LAINNYA' => 'Komunitas Digital Trimulyo',
        ];

        Community::chunk(100, function ($communities) use ($map) {
            foreach ($communities as $c) {
                $name = $c->name;
                // Skip if already digital-themed
                if (Str::contains(Str::lower($name), ['digital', 'tech', 'edutech', 'healthtech', 'esport'])) {
                    // Ensure description mentions digital platform
                    $this->ensureDigitalDescription($c);
                    continue;
                }

                $base = $map[$c->category] ?? 'Komunitas Digital';
                $suffix = Str::contains(Str::lower($name), 'trimulyo') ? '' : ' Trimulyo';
                $c->name = trim($base . $suffix);
                $this->ensureDigitalDescription($c);
                $c->save();
            }
        });
    }

    private function ensureDigitalDescription(Community $c): void
    {
        $line = 'Berbasis platform digital untuk kolaborasi dan layanan daring komunitas.';
        if (!$c->description) {
            $c->description = $line;
            return;
        }
        if (!Str::contains($c->description, $line)) {
            $c->description = $line . "\n\n" . $c->description;
        }
    }
}
