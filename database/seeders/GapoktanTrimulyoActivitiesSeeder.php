<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Activity;
use App\Models\ActivityGallery;
use Illuminate\Support\Str;

class GapoktanTrimulyoActivitiesSeeder extends Seeder
{
    public function run(): void
    {
        $community = Community::where('name', 'Gapoktan Trimulyo')->first();
        if (!$community) {
            return;
        }

        $activities = [
            [
                'title' => 'Pelatihan Budidaya Padi Organik',
                'description' => 'Penyuluhan teknik budidaya padi organik, pengenalan pupuk hayati, dan praktek pembuatan kompos cepat guna meningkatkan hasil panen berkelanjutan.',
                'date' => now()->addDays(3)->setTime(9, 0),
                'location' => 'Lahan Demonstrasi Trimulyo',
                'organizer' => 'Gapoktan Trimulyo',
                'category' => 'PERTANIAN',
                'image' => 'https://images.unsplash.com/photo-1520123303138-c0d4db0d1f2b?q=80&w=1200&auto=format&fit=crop',
                'galleries' => [
                    ['image' => 'https://images.unsplash.com/photo-1469533391242-29a69aa16d88?q=80&w=1200&auto=format&fit=crop', 'caption' => 'Praktek pembuatan kompos'],
                    ['image' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?q=80&w=1200&auto=format&fit=crop', 'caption' => 'Penyuluhan lapangan'],
                ],
            ],
            [
                'title' => 'Panen Raya dan Temu Tani',
                'description' => 'Syukuran panen raya bersama anggota dan temu tani untuk berbagi pengalaman budidaya, pemasaran gabah, dan strategi pascapanen.',
                'date' => now()->subDays(5)->setTime(8, 30),
                'location' => 'Sawah Blok Karangasem',
                'organizer' => 'Gapoktan Trimulyo',
                'category' => 'PERTANIAN',
                'image' => 'https://source.unsplash.com/1200x800/?harvest,farmer,field',
                'galleries' => [
                    ['image' => 'https://images.unsplash.com/photo-1500595046743-cd271d694d30?q=80&w=1200&auto=format&fit=crop', 'caption' => 'Suasana panen raya'],
                    ['image' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?q=80&w=1200&auto=format&fit=crop', 'caption' => 'Temu tani dan diskusi'],
                ],
            ],
            [
                'title' => 'Bengkel Alat Pertanian Sederhana',
                'description' => 'Pelatihan perawatan dan perbaikan alat pertanian sederhana: hand sprayer, pompa air, dan penajaman arit/arit sabit.',
                'date' => now()->addDays(10)->setTime(13, 0),
                'location' => 'Balai Kelompok Tani',
                'organizer' => 'Gapoktan Trimulyo',
                'category' => 'TTG',
                'image' => 'https://images.unsplash.com/photo-1496171367470-9ed9a91ea931?q=80&w=1200&auto=format&fit=crop',
                'galleries' => [
                    ['image' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?q=80&w=1200&auto=format&fit=crop', 'caption' => 'Perawatan hand sprayer'],
                ],
            ],
        ];

        foreach ($activities as $data) {
            $activity = Activity::updateOrCreate(
                [
                    'title' => $data['title'],
                    'community_id' => $community->id,
                ],
                [
                    'description' => $data['description'],
                    'date' => $data['date'],
                    'location' => $data['location'],
                    'organizer' => $data['organizer'],
                    'category' => $data['category'],
                    'image' => $data['image'],
                ]
            );

            // Attach galleries (idempotent based on image url)
            foreach ($data['galleries'] as $g) {
                ActivityGallery::updateOrCreate(
                    ['activity_id' => $activity->id, 'image' => $g['image']],
                    ['caption' => $g['caption'] ?? null]
                );
            }
        }
    }
}
