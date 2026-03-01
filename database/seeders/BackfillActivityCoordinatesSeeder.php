<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Activity;

class BackfillActivityCoordinatesSeeder extends Seeder
{
    public function run(): void
    {
        // Pemetaan judul -> koordinat (perkiraan area Trimulyo)
        $coords = [
            'Pelatihan Batik Tulis Dasar' => ['lat' => -7.6905, 'lng' => 110.3430],
            'Panen Raya Padi Organik' => ['lat' => -7.6880, 'lng' => 110.3450],
            'Workshop Daur Ulang Plastik' => ['lat' => -7.6922, 'lng' => 110.3415],
            'Senam Massal Minggu Pagi' => ['lat' => -7.6870, 'lng' => 110.3462],
            'Turnamen Voli Antar RT' => ['lat' => -7.6895, 'lng' => 110.3420],
            'Sosialisasi Kawasan Tanpa Asap Rokok' => ['lat' => -7.6892, 'lng' => 110.3441],
            'Kelas Parenting bagi Warga Trimulyo' => ['lat' => -7.6909, 'lng' => 110.3455],
            'Pemeriksaan Kesehatan Pamong Kalurahan' => ['lat' => -7.6917, 'lng' => 110.3439],
            'Musyawarah Kalurahan Penetapan BLT Dana Desa 2026' => ['lat' => -7.6888, 'lng' => 110.3426],
            'Kementan RI Tinjau Vaksinasi PMK di Trimulyo' => ['lat' => -7.6929, 'lng' => 110.3467],
            'Bimtek Kader Posyandu' => ['lat' => -7.6901, 'lng' => 110.3473],
            'Peresmian POSBANKUM se-DIY' => ['lat' => -7.6879, 'lng' => 110.3433],
            'Sapa Desa Hari Desa Nasional bersama Kapolresta' => ['lat' => -7.6890, 'lng' => 110.3459],
            'Jalan Sehat Hari Desa Nasional' => ['lat' => -7.6914, 'lng' => 110.3422],
            'Patroli Malam Tahun Baru' => ['lat' => -7.6883, 'lng' => 110.3418],
        ];

        foreach ($coords as $title => $pos) {
            Activity::where('title', $title)
                ->update([
                    'latitude' => $pos['lat'],
                    'longitude' => $pos['lng'],
                ]);
        }
    }
}
