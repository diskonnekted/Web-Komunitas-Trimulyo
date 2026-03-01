<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;

class IoTCommunitiesSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Komunitas IoT Smart Farming',
                'description' => "Fokus pada sensor tanah, irigasi otomatis, pemantauan cuaca, dan sistem panen cerdas.\nBerbasis platform digital kolaboratif.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1001',
                'image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas IoT Smart Home',
                'description' => "Eksplorasi otomasi rumah: kontrol lampu, keamanan, energi, dan voice assistant.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1002',
                'image' => 'https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas IoT Smart City',
                'description' => "Topik: parkir cerdas, sampah pintar, pemantauan lingkungan, dan transportasi terhubung.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1003',
                'image' => 'https://images.unsplash.com/photo-1483817101829-339b08e8d83f?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Industrial IoT (IIoT)',
                'description' => "Monitoring mesin, predictive maintenance, integrasi PLC/SCADA, dan keamanan industri.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1004',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Sensor & LoRaWAN',
                'description' => "Desain jaringan LPWAN, gateway LoRa, dan pengukuran jarak jauh hemat daya.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1005',
                'image' => 'https://images.unsplash.com/photo-1496171367470-9ed9a91ea931?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Drone & Robotics IoT',
                'description' => "Integrasi drone, robot, telemetri, serta computer vision untuk otomasi.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1006',
                'image' => 'https://images.unsplash.com/photo-1518779578993-ec3579fee39f?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Wearables & Health IoT',
                'description' => "Perangkat purwarupa wearable, pemantauan kesehatan, dan integrasi HealthTech.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1007',
                'image' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Edge Computing & AIoT',
                'description' => "AI on the edge, TinyML, optimalisasi inference pada perangkat kecil/MCU.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1008',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Keamanan IoT',
                'description' => "Keamanan perangkat, enkripsi, hardening firmware, dan best practice jaringan IoT.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1009',
                'image' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Open Hardware & Maker IoT',
                'description' => "Rancang perangkat IoT dengan Arduino, ESP32, dan platform open-source.",
                'category' => 'DIGITAL',
                'contact' => '0812-0000-1010',
                'image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80'
            ],
        ];

        foreach ($items as $data) {
            Community::firstOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
