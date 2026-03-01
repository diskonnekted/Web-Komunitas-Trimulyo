<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Activity;

class DigitalPranataMangsaActivitySeeder extends Seeder
{
    public function run(): void
    {
        $community = Community::where('name', 'Komunitas Trimulyo Agrotech')->first();
        if (!$community) {
            return;
        }

        $title = 'Pelatihan Digital Pranata Mangsa (Stasiun Cuaca Mikro)';

        Activity::updateOrCreate(
            [
                'title' => $title,
                'community_id' => $community->id,
            ],
            [
                'description' => '<h2>Pelatihan Digital Pranata Mangsa: Stasiun Cuaca Mikro untuk Sawah</h2><p>Sistem pertanian tradisional Jawa mengenal <strong>Pranata Mangsa</strong>, yaitu pembagian musim sebagai panduan tanam dan panen. Namun, perubahan iklim membuat musim sulit diprediksi: hujan datang terlambat, panas berkepanjangan, dan pola cuaca tidak lagi sama seperti dulu. Kegiatan ini mengajak petani dan pengurus Gapoktan untuk memperbarui Pranata Mangsa dengan bantuan data cuaca lokal berbasis IoT.</p><h3>Masalah yang Dihadapi Petani</h3><ul><li>Musim hujan dan kemarau tidak lagi sesuai kalender tradisional.</li><li>Gagal panen karena tanaman terkena panas ekstrem atau kekurangan air.</li><li>Keputusan tanam masih mengandalkan rasa-rasa dan kabar dari luar desa, bukan data lapangan sendiri.</li></ul><h3>Solusi: Stasiun Cuaca Mikro di Tengah Sawah</h3><p>Solusi yang ditawarkan adalah memasang <strong>stasiun cuaca mini</strong> di lahan percontohan. Perangkat ini mengukur beberapa parameter penting:</p><ul><li>Suhu udara di atas kanopi padi.</li><li>Kelembaban udara.</li><li>Kecepatan dan arah angin.</li><li>Curah hujan lokal di petak sawah.</li></ul><p>Semua data dikumpulkan secara otomatis dan dikirim ke server kecil/edge device, lalu diolah menjadi informasi praktis untuk petani.</p><h3>Cara Kerja Sistem</h3><ol><li><strong>Pengambilan Data</strong><br><span>Sensor membaca kondisi cuaca setiap beberapa menit dan menyimpan data di perangkat tepi (Raspberry Pi/ESP32).</span></li><li><strong>Analisis Sederhana</strong><br><span>Sistem menghitung pola harian: suhu maksimum, rata-rata kelembaban, dan intensitas hujan.</span></li><li><strong>Notifikasi ke Grup WhatsApp Gapoktan</strong><br><span>Jika terdeteksi kondisi ekstrem, sistem mengirim pesan otomatis ke grup WA Gapoktan.</span></li></ol><blockquote><p><em>Contoh pesan sistem:</em><br><strong>&quot;Suhu siang ini ekstrem (36°C), mohon tambah debit air agar padi tidak stres.&quot;</strong></p></blockquote><h3>Manfaat bagi Petani</h3><ul><li>Mengembalikan kemampuan membaca musim dengan data yang lebih akurat (hyper‑local weather).</li><li>Mengurangi risiko gagal panen akibat keputusan tanam dan siram yang terlambat.</li><li>Memberi bahan diskusi baru di rapat Gapoktan: bukan hanya harga gabah, tapi juga grafik cuaca desa sendiri.</li></ul><h3>Rangkaian Kegiatan Pelatihan</h3><ol><li><strong>Pengenalan Pranata Mangsa &amp; Tantangan Iklim Baru</strong><br><span>Diskusi singkat tentang bagaimana Pranata Mangsa digunakan dulu, dan mengapa sekarang perlu diperkuat dengan data sensor.</span></li><li><strong>Pengenalan Komponen Stasiun Cuaca Mikro</strong><br><span>Peserta mengenal sensor suhu, kelembaban, rain gauge, anemometer, serta cara pemasangannya di lahan.</span></li><li><strong>Praktik Pemasangan di Sawah</strong><br><span>Pemasangan tiang sensor, penarikan kabel, pengaturan arah angin, dan pengecekan pembacaan awal.</span></li><li><strong>Simulasi Notifikasi WhatsApp</strong><br><span>Peserta melihat contoh pesan otomatis dan berdiskusi: tindakan apa yang perlu dilakukan jika muncul peringatan tertentu.</span></li><li><strong>Menyusun &quot;Digital Pranata Mangsa&quot; Versi Trimulyo</strong><br><span>Peserta menyusun panduan singkat: kapan menambah debit air, kapan menunda tanam, dan kapan melakukan pemupukan berdasarkan pola data cuaca desa.</span></li></ol>',
                'date' => now()->addDays(12)->setTime(9, 0),
                'location' => 'Balai Trimulyo Agritech & Lahan Percontohan Gapoktan',
                'organizer' => 'Trimulyo Agritech',
                'category' => 'PERTANIAN',
                'image' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1200&q=80',
                'output_description' => "1. Terpasangnya satu stasiun cuaca mikro di lahan percontohan.\n2. Tersusunnya draft awal Digital Pranata Mangsa hasil kolaborasi Trimulyo Agritech dan Gapoktan Trimulyo.\n3. Terbentuknya grup WhatsApp khusus notifikasi cuaca untuk pengurus dan petani kunci.",
                'participants' => "- Pengurus Trimulyo Agritech\n- Perwakilan Gapoktan Trimulyo dan kelompok tani\n- Pemuda desa yang tertarik di bidang agritech/IoT",
                'committee' => "Penanggung jawab: Koordinator Trimulyo Agritech\nKoordinator teknis: Tim IoT Pertanian Trimulyo\nFasilitator diskusi: Penyuluh pertanian lapangan (PPL)",
                'speaker_name' => 'R. Adi Wicaksono',
                'speaker_institution' => 'Tim Agritech Trimulyo',
                'speaker_expertise' => 'Penerapan sensor cuaca dan decision support untuk jadwal tanam',
                'participant_rules' => "1. Membawa topi atau pelindung kepala saat praktik di sawah.\n2. Mengikuti instruksi tim teknis saat memasang sensor.\n3. Tidak mengubah posisi sensor tanpa koordinasi setelah pelatihan.\n4. Aktif berdiskusi untuk menyusun panduan Digital Pranata Mangsa.",
                'required_equipment' => "Topi/cap lapangan\nSepatu/sandal yang cocok untuk sawah\nBuku catatan dan pulpen\nPonsel dengan WhatsApp aktif",
            ]
        );
    }
}
