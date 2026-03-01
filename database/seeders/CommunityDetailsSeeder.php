<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\User;
use App\Models\Gallery;
use App\Models\Award;
use App\Models\Activity;
use Illuminate\Support\Facades\Hash;

class CommunityDetailsSeeder extends Seeder
{
    public function run()
    {
        $community = Community::find(30);
        if (!$community) {
            $this->command->info('Community 30 not found. Creating one.');
            $community = Community::create([
                'id' => 30,
                'name' => 'Komunitas Seni Trimulyo',
                'description' => 'Komunitas yang mewadahi para seniman dan pecinta seni di Kalurahan Trimulyo.',
                'category' => 'Seni & Budaya',
                'contact' => '081234567890',
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=800&q=80'
            ]);
        }

        // 1. Members & Pengurus
        // Ketua
        User::updateOrCreate(
            ['email' => 'ketua30@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'community_admin',
                'community_id' => 30,
                'position' => 'Ketua'
            ]
        );

        // Sekretaris
        User::updateOrCreate(
            ['email' => 'sekretaris30@example.com'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password'),
                'role' => 'community_admin',
                'community_id' => 30,
                'position' => 'Sekretaris'
            ]
        );

        // Bendahara
        User::updateOrCreate(
            ['email' => 'bendahara30@example.com'],
            [
                'name' => 'Rudi Hartono',
                'password' => Hash::make('password'),
                'role' => 'community_admin',
                'community_id' => 30,
                'position' => 'Bendahara'
            ]
        );

        // Regular Members (5 people)
        for ($i = 1; $i <= 5; $i++) {
            User::updateOrCreate(
                ['email' => "member30_$i@example.com"],
                [
                    'name' => "Anggota $i",
                    'password' => Hash::make('password'),
                    'role' => 'user',
                    'community_id' => 30,
                    'position' => null
                ]
            );
        }

        // 2. Galleries
        $galleryImages = [
            'https://images.unsplash.com/photo-1514525253440-b393452e3383?w=800&q=80',
            'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=800&q=80',
            'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=800&q=80',
            'https://images.unsplash.com/photo-1529070538774-1843cb3265df?w=800&q=80',
            'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=800&q=80',
        ];

        foreach ($galleryImages as $index => $img) {
            Gallery::create([
                'community_id' => 30,
                'image' => $img,
                'title' => "Kegiatan Seni " . ($index + 1)
            ]);
        }

        // 3. Awards
        Award::create([
            'community_id' => 30,
            'name' => 'Komunitas Seni Terbaik 2024',
            'year' => '2024',
            'description' => 'Penghargaan dari Dinas Kebudayaan Kabupaten atas kontribusi dalam pelestarian seni lokal.',
            'image' => 'https://images.unsplash.com/photo-1578269174936-2709b6aeb913?w=800&q=80'
        ]);

        Award::create([
            'community_id' => 30,
            'name' => 'Juara 1 Festival Budaya Desa',
            'year' => '2023',
            'description' => 'Meraih juara pertama dalam kategori pertunjukan seni tradisional.',
            'image' => 'https://images.unsplash.com/photo-1628155930542-3c7a64e2c833?w=800&q=80'
        ]);

        // 4. Upcoming Activities (Ensure some exist)
        Activity::create([
            'community_id' => 30,
            'title' => 'Latihan Rutin Mingguan',
            'description' => 'Latihan seni tari dan musik tradisional bersama anggota komunitas.',
            'date' => now()->addDays(3)->setTime(15, 0),
            'location' => 'Balai Desa Trimulyo',
            'image' => 'https://images.unsplash.com/photo-1533174072545-e8d4aa97edf9?w=800&q=80',
            'category' => 'Latihan',
            'organizer' => 'Komunitas Seni Trimulyo'
        ]);

        Activity::create([
            'community_id' => 30,
            'title' => 'Pentas Seni Akhir Tahun',
            'description' => 'Pertunjukan akbar menampilkan hasil karya seluruh anggota komunitas.',
            'date' => now()->addMonth()->setTime(19, 0),
            'location' => 'Lapangan Desa Trimulyo',
            'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&q=80',
            'category' => 'Pentas',
            'organizer' => 'Komunitas Seni Trimulyo'
        ]);

        $this->command->info('Seeding for Community 30 completed.');
    }
}
