<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Community;
use App\Models\Activity;
use App\Models\News;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed App Settings first
        $this->call(AppSettingsSeeder::class);
        $this->call(GallerySeeder::class);
        $this->call(CommunityMembersSeeder::class);
        $this->call(CreateEdgeGuardActivitySeeder::class);
        $this->call(CreateGardaDigitalActivitySeeder::class);
        $this->call(DigitalPranataMangsaActivitySeeder::class);
        $this->call(TrimulyoAgritechActivitySeeder::class);
        $this->call(EdgeGuardLandslideCourseSeeder::class);
        $this->call(SmartWaterCourseSeeder::class);

        $communities = [
            [
                'name' => 'Gapoktan Trimulyo',
                'category' => 'PERTANIAN',
                'description' => 'Gabungan Kelompok Tani untuk petani padi, sayur, atau tanaman hias. Membantu dalam penyediaan bibit, pupuk, dan pemasaran hasil panen.',
                'contact' => 'Budi Santoso - 0812-3456-7890',
                'image' => 'https://images.unsplash.com/photo-1500964757637-c85e8a162699?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Hidroponik Perkotaan',
                'category' => 'PERTANIAN',
                'description' => 'Komunitas menanam sayur di lahan sempit/pekarangan rumah menggunakan sistem hidroponik. Edukasi teknik bercocok tanam modern.',
                'contact' => 'Ahmad Tani - 0813-4567-8901',
                'image' => 'https://images.unsplash.com/photo-1550989460-0adf9ea622e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Bank Sampah Trimulyo',
                'category' => 'LINGKUNGAN',
                'description' => 'Kelompok pengelola sampah rumah tangga dengan kegiatan daur ulang, kompos, dan edukasi lingkungan untuk warga.',
                'contact' => 'Siti Green - 0814-5678-9012',
                'image' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Penanaman Pohon & Pelestarian Sungai',
                'category' => 'LINGKUNGAN',
                'description' => 'Komunitas peduli lingkungan yang fokus pada menjaga ekosistem lokal melalui penanaman pohon dan pelestarian sungai.',
                'contact' => 'Eko Hijau - 0815-6789-0123',
                'image' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'UMKM Trimulyo',
                'category' => 'EKONOMI',
                'description' => 'Kelompok UMKM Trimulyo yang beranggotakan pelaku usaha makanan, kerajinan, batik, souvenir, jasa jahit, dll.',
                'contact' => 'Rina Ekonomi - 0816-7890-1234',
                'image' => 'https://images.unsplash.com/photo-1556740758-90de374c12ad?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Ibu-ibu Pengrajin',
                'category' => 'EKONOMI',
                'description' => 'Komunitas ibu-ibu pembuat produk lokal seperti anyaman, batik tulis, atau kue tradisional untuk melestarikan kerajinan.',
                'contact' => 'Dewi Craft - 0817-8901-2345',
                'image' => 'https://images.unsplash.com/photo-1606293926075-69a00dbfde81?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Warung Digital Warga',
                'category' => 'EKONOMI',
                'description' => 'Pelatihan jualan online untuk warga di platform Shopee, Tokopedia, dan Instagram untuk meningkatkan penjualan UMKM.',
                'contact' => 'Rizki Digital - 0818-9012-3456',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Koperasi Simpan Pinjam Warga',
                'category' => 'EKONOMI',
                'description' => 'Koperasi simpan pinjam untuk membantu modal usaha mikro warga dengan bunga ringan dan proses mudah.',
                'contact' => 'Hendra Koperasi - 0819-0123-4567',
                'image' => 'https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Internet Marketing Desa',
                'category' => 'DIGITAL',
                'description' => 'Komunitas pelatihan konten, SEO, dan media sosial untuk UMKM. Membantu warga memasarkan produk secara digital.',
                'contact' => 'Fajar Online - 0821-2345-6789',
                'image' => 'https://images.unsplash.com/photo-1432888498266-38ffec3eaf0a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Rumah Belajar Digital',
                'category' => 'DIGITAL',
                'description' => 'Untuk anak-anak & remaja: pelatihan coding dasar, desain grafis, dan editing video untuk meningkatkan literasi digital.',
                'contact' => 'Maya Tech - 0822-3456-7890',
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Literasi Baca-Tulis',
                'category' => 'PENDIDIKAN',
                'description' => 'Komunitas membaca buku, menulis cerita lokal, dan penerbitan majalah warga untuk meningkatkan minat baca.',
                'contact' => 'Rina Literasi - 0823-4567-8901',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Fotografi & Dokumentasi Desa',
                'category' => 'DIGITAL',
                'description' => 'Komunitas fotografi untuk mendokumentasikan kegiatan, budaya, dan sejarah lokal Kalurahan Trimulyo.',
                'contact' => 'Budi Foto - 0824-5678-9012',
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Karang Taruna Trimulyo',
                'category' => 'KEPEMUDAAN',
                'description' => 'Organisasi pemuda desa yang aktif dalam kegiatan sosial, olahraga, dan pengembangan potensi pemuda.',
                'contact' => 'Ketua Karang Taruna - 0825-6789-0123',
                'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Sepak Bola Desa',
                'category' => 'OLAHRAGA',
                'description' => 'Klub sepak bola desa yang rutin mengadakan latihan dan pertandingan persahabatan antar desa.',
                'contact' => 'Pelatih Bola - 0826-7890-1234',
                'image' => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Bulu Tangkis Ceria',
                'category' => 'OLAHRAGA',
                'description' => 'Komunitas pecinta bulu tangkis yang bermain rutin setiap minggu di GOR desa.',
                'contact' => 'Koordinator - 0827-8901-2345',
                'image' => 'https://images.unsplash.com/photo-1626224583764-8478ab2e13f9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Senam Sehat Ibu-ibu',
                'category' => 'OLAHRAGA',
                'description' => 'Kegiatan senam rutin setiap Minggu pagi untuk menjaga kesehatan dan kebugaran warga.',
                'contact' => 'Instruktur Senam - 0828-9012-3456',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Pencak Silat Tradisional',
                'category' => 'BUDAYA',
                'description' => 'Melestarikan seni bela diri tradisional pencak silat sebagai warisan budaya leluhur.',
                'contact' => 'Guru Silat - 0829-0123-4567',
                'image' => 'https://images.unsplash.com/photo-1555597673-b21d5c935865?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Gamelan & Karawitan',
                'category' => 'SENI',
                'description' => 'Latihan rutin gamelan dan karawitan untuk melestarikan musik tradisional Jawa.',
                'contact' => 'Ketua Sanggar - 0830-1234-5678',
                'image' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Tari Tradisional Anak',
                'category' => 'SENI',
                'description' => 'Sanggar tari untuk anak-anak belajar tarian daerah sejak dini.',
                'contact' => 'Pelatih Tari - 0831-2345-6789',
                'image' => 'https://images.unsplash.com/photo-1535525266644-dc2878946543?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Wayang Kulit Lestari',
                'category' => 'BUDAYA',
                'description' => 'Komunitas pecinta wayang kulit yang mengadakan pertunjukan dan diskusi budaya.',
                'contact' => 'Dalang Muda - 0832-3456-7890',
                'image' => 'https://images.unsplash.com/photo-1583089892943-e02e5b017b6a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Batik Tulis Warisan',
                'category' => 'SENI',
                'description' => 'Pusat pelatihan dan produksi batik tulis khas Trimulyo.',
                'contact' => 'Bu Batik - 0833-4567-8901',
                'image' => 'https://images.unsplash.com/photo-1598555232779-7f7c7c34b172?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Peternak Kambing',
                'category' => 'PETERNAKAN',
                'description' => 'Sharing ilmu tentang beternak kambing, kesehatan hewan, dan pengolahan pakan.',
                'contact' => 'Pak Ternak - 0834-5678-9012',
                'image' => 'https://images.unsplash.com/photo-1516467508483-a7212febe31a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Budidaya Ikan Lele',
                'category' => 'PERIKANAN',
                'description' => 'Kelompok pembudidaya ikan lele kolam terpal dengan sistem bioflok.',
                'contact' => 'Juragan Lele - 0835-6789-0123',
                'image' => 'https://images.unsplash.com/photo-1524704654690-b56c05c78a00?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Pengolahan Pangan Lokal',
                'category' => 'KULINER',
                'description' => 'Mengolah hasil bumi menjadi makanan kemasan siap jual (keripik, dodol, dll).',
                'contact' => 'Bu Pangan - 0836-7890-1234',
                'image' => 'https://images.unsplash.com/photo-1606787366850-de6330128bfc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Posyandu Lansia',
                'category' => 'KESEHATAN',
                'description' => 'Layanan kesehatan rutin dan aktivitas fisik ringan untuk warga lanjut usia.',
                'contact' => 'Bidan Desa - 0837-8901-2345',
                'image' => 'https://images.unsplash.com/photo-1581579438747-1dc8d17bbce4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Posyandu Balita',
                'category' => 'KESEHATAN',
                'description' => 'Pemantauan tumbuh kembang anak balita dan pemberian gizi tambahan.',
                'contact' => 'Kader Posyandu - 0838-9012-3456',
                'image' => 'https://images.unsplash.com/photo-1519834785169-98be25ec3f84?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Relawan Bencana Desa',
                'category' => 'SOSIAL',
                'description' => 'Tim tanggap darurat bencana yang siap siaga membantu warga saat terjadi musibah.',
                'contact' => 'Komandan SAR - 0839-0123-4567',
                'image' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Jumat Berkah',
                'category' => 'SOSIAL',
                'description' => 'Kegiatan berbagi makanan gratis setiap hari Jumat untuk warga yang membutuhkan.',
                'contact' => 'Koordinator Amal - 0840-1234-5678',
                'image' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Majelis Taklim Ibu-ibu',
                'category' => 'KEAGAMAAN',
                'description' => 'Pengajian rutin mingguan untuk mempererat silaturahmi dan belajar agama.',
                'contact' => 'Ustadzah - 0841-2345-6789',
                'image' => 'https://images.unsplash.com/photo-1609599006353-e629aaabfeae?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Remaja Masjid',
                'category' => 'KEAGAMAAN',
                'description' => 'Wadah kreativitas remaja muslim yang berpusat di masjid desa.',
                'contact' => 'Ketua Remas - 0842-3456-7890',
                'image' => 'https://images.unsplash.com/photo-1564121211835-e88c852648ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Sepeda Santai',
                'category' => 'OLAHRAGA',
                'description' => 'Gowes bareng keliling desa setiap Minggu pagi.',
                'contact' => 'Ketua Gowes - 0843-4567-8901',
                'image' => 'https://images.unsplash.com/photo-1541625602330-2277a4c46182?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Mancing Mania',
                'category' => 'HOBI',
                'description' => 'Perkumpulan hobi memancing di sungai dan kolam pemancingan desa.',
                'contact' => 'Pak Mancing - 0844-5678-9012',
                'image' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Pecinta Burung Kicau',
                'category' => 'HOBI',
                'description' => 'Ajang kumpul dan latihan bersama penggemar burung kicau.',
                'contact' => 'Ketua Kicau - 0845-6789-0123',
                'image' => 'https://images.unsplash.com/photo-1552728089-57bdde30ebd1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Bonsai Desa',
                'category' => 'HOBI',
                'description' => 'Seni merawat tanaman bonsai dan pameran lokal.',
                'contact' => 'Pak Bonsai - 0846-7890-1234',
                'image' => 'https://images.unsplash.com/photo-1599598425947-640105b45283?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Sanggar Lukis Anak',
                'category' => 'SENI',
                'description' => 'Kelas melukis gratis untuk anak-anak berbakat di desa.',
                'contact' => 'Kak Pelukis - 0847-8901-2345',
                'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Film Pendek',
                'category' => 'KREATIF',
                'description' => 'Pembuatan film pendek mengangkat cerita lokal oleh pemuda desa.',
                'contact' => 'Sutradara Muda - 0848-9012-3456',
                'image' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Grup Rebana Modern',
                'category' => 'SENI',
                'description' => 'Grup musik rebana dengan aransemen modern untuk mengisi acara pernikahan dll.',
                'contact' => 'Ketua Grup - 0849-0123-4567',
                'image' => 'https://images.unsplash.com/photo-1516280440614-6697288d5d38?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Komunitas Drone Desa',
                'category' => 'TEKNOLOGI',
                'description' => 'Pecinta fotografi udara dan pemetaan desa menggunakan drone.',
                'contact' => 'Pilot Drone - 0850-1234-5678',
                'image' => 'https://images.unsplash.com/photo-1473968512647-3e447244af8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
        ];

        foreach ($communities as $community) {
            Community::updateOrCreate(
                ['name' => $community['name']],
                $community
            );
        }

        $batikCommunity = Community::where('name', 'like', '%Batik%')->first();
        Activity::updateOrCreate(
            ['title' => 'Pelatihan Batik Tulis Dasar', 'community_id' => $batikCommunity?->id],
            [
                'description' => 'Belajar membatik dari nol bersama instruktur berpengalaman.',
                'date' => now()->addDays(7),
                'location' => 'Balai Desa Trimulyo',
                'category' => 'SENI',
                'organizer' => $batikCommunity?->name ?? 'Pengrajin Batik',
                'image' => 'https://images.unsplash.com/photo-1523380744952-b7e00e6e2ffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ]
        );

        $taniCommunity = Community::where('name', 'like', '%Tani%')->first();
        Activity::updateOrCreate(
            ['title' => 'Panen Raya Padi Organik', 'community_id' => $taniCommunity?->id],
            [
                'description' => 'Syukuran dan panen bersama hasil pertanian organik warga.',
                'date' => now()->subDays(2),
                'location' => 'Sawah Blok A',
                'category' => 'PERTANIAN',
                'organizer' => $taniCommunity?->name ?? 'Gapoktan',
                'image' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ]
        );

        $sampahCommunity = Community::where('name', 'like', '%Sampah%')->first();
        Activity::updateOrCreate(
            ['title' => 'Workshop Daur Ulang Plastik', 'community_id' => $sampahCommunity?->id],
            [
                'description' => 'Mengubah sampah plastik menjadi kerajinan tangan bernilai ekonomi.',
                'date' => now()->addDays(14),
                'location' => 'Bank Sampah Pusat',
                'category' => 'LINGKUNGAN',
                'organizer' => $sampahCommunity?->name ?? 'Bank Sampah',
                'image' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ]
        );

        $senamCommunity = Community::where('name', 'like', '%Senam%')->first();
        Activity::updateOrCreate(
            ['title' => 'Senam Massal Minggu Pagi', 'community_id' => $senamCommunity?->id],
            [
                'description' => 'Olahraga bersama untuk kesehatan warga, gratis dan terbuka untuk umum.',
                'date' => now()->addDays(3),
                'location' => 'Lapangan Desa',
                'category' => 'OLAHRAGA',
                'organizer' => $senamCommunity?->name ?? 'Klub Senam',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ]
        );

        $pemudaCommunity = Community::where('name', 'like', '%Karang Taruna%')->first();
        Activity::create([
            'title' => 'Turnamen Voli Antar RT',
            'description' => 'Ajang kompetisi olahraga antar warga untuk mempererat persaudaraan.',
            'date' => now()->addDays(10),
            'location' => 'Lapangan Voli RW 02',
            'category' => 'OLAHRAGA',
            'community_id' => $pemudaCommunity?->id,
            'organizer' => $pemudaCommunity?->name ?? 'Karang Taruna',
            'image' => 'https://images.unsplash.com/photo-1612872087720-48ca556fa550?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        ]);

        $umkmCommunity = Community::where('name', 'like', '%UMKM%')->first();
        Activity::create([
            'title' => 'Bazar UMKM Desa',
            'description' => 'Pameran produk unggulan desa mulai dari kuliner hingga kerajinan.',
            'date' => now()->addDays(5),
            'location' => 'Alun-alun Desa',
            'category' => 'EKONOMI',
            'community_id' => $umkmCommunity?->id,
            'organizer' => $umkmCommunity?->name ?? 'Paguyuban UMKM',
            'image' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        ]);

        $digitalCommunity = Community::where('name', 'like', '%Internet%')->first();
        Activity::create([
            'title' => 'Pelatihan Digital Marketing',
            'description' => 'Cara jitu memasarkan produk desa ke pasar global lewat internet.',
            'date' => now()->addDays(20),
            'location' => 'Aula Balai Desa',
            'category' => 'TEKNOLOGI',
            'community_id' => $digitalCommunity?->id,
            'organizer' => $digitalCommunity?->name ?? 'Komunitas Digital',
            'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        ]);

        $gamelanCommunity = Community::where('name', 'like', '%Gamelan%')->first();
        Activity::create([
            'title' => 'Pentas Seni Gamelan',
            'description' => 'Pertunjukan musik tradisional oleh anak-anak muda desa.',
            'date' => now()->addDays(15),
            'location' => 'Pendopo Budaya',
            'category' => 'SENI',
            'community_id' => $gamelanCommunity?->id,
            'organizer' => $gamelanCommunity?->name ?? 'Sanggar Seni',
            'image' => 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
        ]);

        News::create([
            'title' => 'Trimulyo Raih Juara Desa Wisata',
            'excerpt' => 'Kalurahan Trimulyo berhasil meraih penghargaan sebagai Desa Wisata Berkembang terbaik tahun ini.',
            'content' => 'Kalurahan Trimulyo berhasil meraih penghargaan sebagai Desa Wisata Berkembang terbaik tahun ini. Penghargaan ini diberikan oleh Kementerian Pariwisata dan Ekonomi Kreatif sebagai bentuk apresiasi atas pengelolaan potensi wisata yang berkelanjutan dan berbasis masyarakat.',
            'category' => 'PRESTASI',
            'author' => 'Humas Kalurahan',
            'views' => 1250,
            'image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'published_at' => now()->subDays(2),
            'community_id' => $gamelanCommunity?->id,
        ]);

        News::create([
            'title' => 'Penyaluran BLT Dana Desa Bulan Ini',
            'excerpt' => 'Pemerintah Kalurahan Trimulyo kembali menyalurkan Bantuan Langsung Tunai (BLT) Dana Desa kepada 100 KPM.',
            'content' => 'Pemerintah Kalurahan Trimulyo kembali menyalurkan Bantuan Langsung Tunai (BLT) Dana Desa kepada 100 Keluarga Penerima Manfaat (KPM). Penyaluran ini dilaksanakan di Balai Desa dengan tetap mematuhi protokol kesehatan.',
            'category' => 'PENGUMUMAN',
            'author' => 'Sekretariat Desa',
            'views' => 850,
            'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'published_at' => now()->subDays(1),
            'community_id' => $umkmCommunity?->id,
        ]);

        News::create([
            'title' => 'Kerja Bakti Massal Bersihkan Sungai',
            'excerpt' => 'Ratusan warga turun ke sungai untuk membersihkan sampah dan menjaga kebersihan lingkungan.',
            'content' => 'Ratusan warga dari berbagai padukuhan turun ke sungai untuk membersihkan sampah dan menjaga kebersihan lingkungan. Kegiatan ini diinisiasi oleh Komunitas Peduli Sungai dan didukung penuh oleh Pemerintah Kalurahan.',
            'category' => 'KEGIATAN',
            'author' => 'Tim Media Desa',
            'views' => 600,
            'image' => 'https://images.unsplash.com/photo-1585314062340-f1a5a7c9328d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'published_at' => now()->subDays(5),
            'community_id' => $sampahCommunity?->id,
        ]);

        News::create([
            'title' => 'Pelatihan Digital Marketing untuk UMKM',
            'excerpt' => 'Puluhan pelaku UMKM mengikuti pelatihan pemasaran digital untuk meningkatkan penjualan produk lokal.',
            'content' => 'Puluhan pelaku UMKM mengikuti pelatihan pemasaran digital yang diselenggarakan di Aula Balai Desa. Pelatihan ini bertujuan untuk meningkatkan kapasitas pelaku usaha dalam memasarkan produk lokal ke pasar yang lebih luas melalui internet.',
            'category' => 'KEGIATAN',
            'author' => 'Tim Ekonomi Kreatif',
            'views' => 450,
            'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'published_at' => now()->subDays(3),
            'community_id' => $digitalCommunity?->id,
        ]);

        News::create([
            'title' => 'Jadwal Imunisasi Balita Posyandu',
            'excerpt' => 'Berikut adalah jadwal lengkap layanan Posyandu Balita di setiap padukuhan untuk bulan ini.',
            'content' => 'Pemerintah Kalurahan menginformasikan jadwal lengkap layanan Posyandu Balita di setiap padukuhan untuk bulan ini. Para orang tua dihimbau untuk membawa balitanya guna mendapatkan imunisasi dan pemantauan tumbuh kembang.',
            'category' => 'PENGUMUMAN',
            'author' => 'Kader Kesehatan',
            'views' => 300,
            'image' => 'https://images.unsplash.com/photo-1576091160550-217358c7db81?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'published_at' => now(),
            'community_id' => $senamCommunity?->id,
        ]);

        News::create([
            'title' => 'Festival Budaya Desa Siap Digelar',
            'excerpt' => 'Saksikan berbagai pertunjukan seni tradisional dalam Festival Budaya Desa akhir pekan ini.',
            'content' => 'Saksikan berbagai pertunjukan seni tradisional dalam Festival Budaya Desa yang akan digelar akhir pekan ini. Acara ini akan menampilkan gamelan, tari tradisional, wayang kulit, dan berbagai kesenian lokal lainnya.',
            'category' => 'AGENDA',
            'author' => 'Panitia Festival',
            'views' => 900,
            'image' => 'https://images.unsplash.com/photo-1514525253440-b393452e8d26?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'published_at' => now()->subHours(5),
            'community_id' => $gamelanCommunity?->id,
        ]);

        News::create([
            'title' => 'Program Beasiswa Anak Berprestasi',
            'excerpt' => 'Pendaftaran beasiswa untuk anak berprestasi dari keluarga kurang mampu telah dibuka.',
            'content' => 'Pendaftaran beasiswa untuk anak berprestasi dari keluarga kurang mampu telah dibuka. Program ini merupakan kerjasama antara Pemerintah Kalurahan dengan CSR perusahaan lokal untuk mendukung pendidikan anak-anak desa.',
            'category' => 'PENGUMUMAN',
            'author' => 'Bagian Kesra',
            'views' => 750,
            'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'published_at' => now()->subDays(4),
            'community_id' => $umkmCommunity?->id,
        ]);

        // SEED ADMIN USERS
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@trimulyo.id',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // Community Admin - Batik
        $batikComm = Community::where('name', 'like', '%Batik%')->first();
        if ($batikComm) {
            User::create([
                'name' => 'Admin Batik',
                'email' => 'batik@trimulyo.id',
                'password' => Hash::make('password'),
                'role' => 'community_admin',
                'community_id' => $batikComm->id,
            ]);
        }

        // Community Admin - Tani
        $taniComm = Community::where('name', 'like', '%Gapoktan%')->first();
        if ($taniComm) {
            User::create([
                'name' => 'Admin Tani',
                'email' => 'tani@trimulyo.id',
                'password' => Hash::make('password'),
                'role' => 'community_admin',
                'community_id' => $taniComm->id,
            ]);
        }
    }
}
