<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Course;

class FixGapoktanImagesSeeder extends Seeder
{
    public function run()
    {
        // 1. Fix Gallery Images
        $galleries = [
            'Kegiatan Gapoktan Trimulyo - Dokumentasi 1' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', // Wheat field / Agriculture
            'Kegiatan Gapoktan Trimulyo - Dokumentasi 5' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', // Meeting / Discussion
        ];

        foreach ($galleries as $title => $image) {
            $gallery = Gallery::where('title', $title)->first();
            if ($gallery) {
                $gallery->update(['image' => $image]);
                $this->command->info("Updated gallery: $title");
            } else {
                $this->command->warn("Gallery not found: $title");
            }
        }

        // 2. Fix News Images
        $newsItems = [
            'Prestasi Terbaru Gapoktan Trimulyo di Tingkat Kabupaten' => 'https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', // Achievement/Success (Business handshake/farm success)
            'Program Kerja Gapoktan Trimulyo Tahun 2026' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80', // Planning/Working
        ];

        foreach ($newsItems as $title => $image) {
            $news = News::where('title', $title)->first();
            if ($news) {
                $news->update(['image' => $image]);
                $this->command->info("Updated news: $title");
            } else {
                $this->command->warn("News not found: $title");
            }
        }

        // 3. Fix Course Image
        $courseTitle = 'Dasar-Dasar Kepemimpinan dan Manajemen Organisasi di Gapoktan Trimulyo';
        $courseImage = 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; // Leadership/Team

        $course = Course::where('title', $courseTitle)->first();
        if ($course) {
            $course->update(['image' => $courseImage]);
            $this->command->info("Updated course: $courseTitle");
        } else {
            // Try searching with 'like' in case of minor text differences
            $course = Course::where('title', 'like', '%Dasar-Dasar Kepemimpinan%')->first();
            if ($course) {
                $course->update(['image' => $courseImage]);
                $this->command->info("Updated course (fuzzy match): " . $course->title);
            } else {
                $this->command->warn("Course not found: $courseTitle");
            }
        }
    }
}
