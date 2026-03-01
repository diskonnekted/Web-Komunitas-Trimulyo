<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use App\Models\Community;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $communities = Community::orderBy('name')->get(['id']);
        $countCommunities = $communities->count();

        $images = [
            'https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=800&auto=format&fit=crop', // Community gathering
            'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=800&auto=format&fit=crop', // Group photo
            'https://images.unsplash.com/photo-1544027993-37dbfe43562a?q=80&w=800&auto=format&fit=crop', // Discussion
            'https://images.unsplash.com/photo-1528605248644-14dd04022da1?q=80&w=800&auto=format&fit=crop', // Teamwork
            'https://images.unsplash.com/photo-1531545514256-b1400bc00f31?q=80&w=800&auto=format&fit=crop', // Meeting
            'https://images.unsplash.com/photo-1573164713988-8665fc963095?q=80&w=800&auto=format&fit=crop', // Workshop
            'https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=800&auto=format&fit=crop', // Friends
            'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=800&auto=format&fit=crop', // Collaboration
        ];

        $titles = [
            'Pertemuan Rutin Warga',
            'Kerja Bakti Minggu Pagi',
            'Diskusi Program Kerja',
            'Gotong Royong Pembangunan',
            'Rapat Koordinasi',
            'Pelatihan UMKM',
            'Kegiatan Pemuda',
            'Musyawarah Desa'
        ];

        foreach ($images as $index => $image) {
            $communityId = $countCommunities > 0 ? $communities[$index % $countCommunities]->id : null;
            Gallery::create([
                'title' => $titles[$index] ?? 'Dokumentasi Kegiatan',
                'image' => $image,
                'community_id' => $communityId,
            ]);
        }
    }
}
