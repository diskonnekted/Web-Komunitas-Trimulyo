<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Course;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $communities = Community::all();

        foreach ($communities as $community) {
            $title = "Dasar-Dasar Kepemimpinan dan Manajemen Organisasi di " . $community->name;
            $slug = Str::slug($title . '-' . $community->id);

            Course::create([
                'community_id' => $community->id,
                'title' => $title,
                'slug' => $slug,
                'description' => "Pelajari bagaimana mengelola organisasi dan memimpin tim dengan efektif khusus untuk anggota " . $community->name . ". Materi mencakup strategi komunikasi, manajemen konflik, dan perencanaan program.",
                'content' => '
                    <h2>Pendahuluan</h2>
                    <p>Selamat datang di kursus dasar kepemimpinan. Dalam modul ini kita akan membahas pondasi utama dalam menjadi pemimpin yang efektif di era modern.</p>
                    
                    <h3>1. Apa itu Kepemimpinan?</h3>
                    <p>Kepemimpinan bukan hanya tentang jabatan, tetapi tentang pengaruh. Bagaimana kita bisa menggerakkan orang lain menuju tujuan bersama tanpa paksaan.</p>
                    
                    <img src="https://source.unsplash.com/800x400/?leadership,meeting" alt="Leadership" class="w-full rounded-lg my-4">

                    <h3>2. Manajemen Konflik</h3>
                    <p>Konflik dalam organisasi adalah hal yang wajar. Yang membedakan organisasi sukses adalah bagaimana mereka menangani konflik tersebut.</p>
                    
                    <ul>
                        <li>Dengarkan semua pihak</li>
                        <li>Cari akar masalah</li>
                        <li>Fokus pada solusi, bukan menyalahkan</li>
                    </ul>

                    <h3>3. Perencanaan Program Kerja</h3>
                    <p>Program kerja yang baik harus SMART: Specific, Measurable, Achievable, Relevant, Time-bound.</p>
                ',
                'image' => 'https://source.unsplash.com/800x600/?course,education',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ', // Dummy video
                'file_path' => null,
                'author' => 'Admin ' . $community->name,
                'is_published' => true,
            ]);
        }
    }
}
