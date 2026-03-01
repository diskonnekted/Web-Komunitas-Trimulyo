<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Illuminate\Support\Str;

class DigitalizeNewsSeeder extends Seeder
{
    public function run(): void
    {
        $prefixes = [
            'Transformasi Digital',
            'Inovasi IoT',
            'Edukasi Siber',
            'Literasi Digital',
            'AI & Data',
        ];

        $images = [
            'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1555949963-aa79dcee981d?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80',
        ];

        $line = "Fokus berita ini pada penguatan ekosistem digital dan pemanfaatan teknologi untuk komunitas.";

        $all = News::all();
        foreach ($all as $i => $n) {
            if (!Str::contains(Str::lower($n->title ?? ''), ['digital', 'iot', 'ai', 'siber', 'smart'])) {
                $prefix = $prefixes[$i % count($prefixes)];
                $n->title = $prefix . ': ' . ($n->title ?: 'Inisiatif Komunitas Trimulyo');
            }

            if (empty($n->content)) {
                $n->content = $line;
            } elseif (!Str::contains($n->content, $line)) {
                $n->content = $line . "\n\n" . $n->content;
            }

            if (empty($n->image) || !Str::startsWith($n->image, ['http://', 'https://'])) {
                $n->image = $images[$i % count($images)];
            }

            if (empty($n->author)) {
                $n->author = 'Tim Redaksi Digital';
            }

            $n->save();
        }
    }
}
