<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Activity;
use Illuminate\Support\Str;

class CreateEdgeGuardActivitySeeder extends Seeder
{
    public function run(): void
    {
        $community = Community::firstOrCreate(
            ['name' => 'Komunitas EdgeGuard Desa'],
            [
                'description' => 'Komunitas EdgeGuard Desa',
                'category' => 'DIGITAL',
                'contact' => '-',
            ]
        );

        $title = 'Pelatihan Pembuatan EWS Bencana Banjir';

        Activity::updateOrCreate(
            [
                'title' => $title,
                'community_id' => $community->id,
            ],
            [
                'description' => "Pelatihan pembuatan sistem peringatan dini (Early Warning System) bencana banjir berbasis sensor dan notifikasi.\nMateri: sensor ketinggian air, mikrokontroler, SMS/WA gateway, dan dashboard sederhana.",
                'date' => now()->addDays(7)->setTime(9, 0),
                'location' => 'Balai Kalurahan Trimulyo',
                'organizer' => $community->name,
                'category' => 'TTG',
                'image' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981d?auto=format&fit=crop&w=800&q=80',
            ]
        );
    }
}

