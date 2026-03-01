<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Activity;

class CreateGardaDigitalActivitySeeder extends Seeder
{
    public function run(): void
    {
        $community = Community::firstOrCreate(
            ['name' => 'Komunitas Garda Digital Desa'],
            [
                'category' => 'DIGITAL',
                'contact' => '-',
            ]
        );

        $community->update([
            'description' => '<h2>Profil</h2><p>Komunitas Garda Digital Desa adalah ruang kolaborasi pemuda-pemudi desa untuk membangun sistem keamanan berbasis Internet of Things (IoT) yang mandiri, terjangkau, dan sesuai dengan konteks pedesaan. Kami menggabungkan tradisi siskamling dengan teknologi edge computing sehingga sistem tetap berfungsi meski internet tidak stabil.</p><h3>Ruang Lingkup Kegiatan</h3><ol><li><strong>Smart Surveillance Berbasis Edge</strong><ul><li>Instalasi CCTV bertenaga surya dengan pemrosesan lokal (Raspberry Pi/ESP32).</li><li>Penyimpanan rekaman di server desa untuk investigasi lokal.</li><li>Notifikasi insiden ke HP warga melalui SMS/WA gateway.</li></ul></li><li><strong>Sistem Peringatan Terintegrasi</strong><ul><li>Sensor pintu gerbang desa untuk mendeteksi akses tidak sah.</li><li>Kamera pintar di titik rawan (warung malam, balai desa, sekolah).</li><li>Menara strobo peringatan di simpang jalan utama yang aktif saat terjadi insiden.</li></ul></li><li><strong>Pemantauan Partisipatif</strong><ul><li>Dashboard sederhana yang dapat diakses petugas ronda dan perangkat desa.</li><li>Mekanisme pelaporan cepat oleh warga melalui aplikasi/kanal desa.</li></ul></li></ol><h3>Nilai Khas</h3><ul><li><strong>Kedaulatan Data Desa</strong> &mdash; Rekaman dan data sensor disimpan di infrastruktur lokal dan hanya dibagikan atas persetujuan musyawarah desa.</li><li><strong>Kemandirian Energi</strong> &mdash; Sistem mengandalkan panel surya dan cadangan daya sehingga tetap aktif saat listrik padam.</li><li><strong>Regenerasi SDM</strong> &mdash; Pelatihan rutin untuk melahirkan teknisi keamanan digital dari kalangan pemuda desa.</li><li><strong>Sinergi dengan Siskamling</strong> &mdash; Teknologi melengkapi, bukan menggantikan, ronda malam tradisional.</li></ul><h3>Dampak Nyata</h3><ul><li>Penurunan insiden pencurian ternak di wilayah yang terpantau kamera.</li><li>Respons darurat yang lebih cepat berkat notifikasi otomatis ke grup jaga malam.</li><li>Peningkatan rasa aman warga, khususnya lansia yang tinggal sendiri.</li><li>Lahirnya kader-kader muda sebagai operator dan perawat sistem keamanan desa.</li></ul><h3>Visi</h3><p>Menjadi model percontohan Desa Aman Digital di mana teknologi IoT tidak hanya menjadi alat pengawasan, tetapi juga sarana memperkuat kepercayaan sosial, transparansi, dan kemandirian desa dalam menjaga ketertiban.</p>',
        ]);

        $title = 'Instalasi Kamera Peternakan Sapi Warga';

        Activity::updateOrCreate(
            [
                'title' => $title,
                'community_id' => $community->id,
            ],
            [
                'description' => '<h2>Instalasi Kamera di Peternakan Sapi Warga</h2><p>Kegiatan ini merupakan kolaborasi antara Komunitas Garda Digital Desa dan kelompok peternak sapi untuk memasang sistem kamera pengawas berbasis Internet of Things (IoT) di salah satu kandang sapi warga. Melalui kegiatan ini, warga diajak melihat langsung bagaimana teknologi sederhana dapat memperkuat keamanan dan kenyamanan hidup di desa.</p><blockquote><p><em>“Teknologi bukan hanya milik kota. Di desa pun, kamera dan IoT bisa menjadi bagian dari ronda malam yang lebih cerdas dan tetap manusiawi.”</em></p></blockquote><h3>Tujuan Kegiatan</h3><ul><li>Meningkatkan keamanan kandang dan mengurangi risiko pencurian ternak.</li><li>Memberikan contoh nyata penerapan CCTV dan edge computing yang cocok untuk lingkungan pedesaan.</li><li>Melatih pemuda desa dan peternak dalam pengoperasian serta perawatan sistem keamanan digital.</li></ul><h3>Sasaran Peserta</h3><ul><li>Peternak sapi yang ingin meningkatkan keamanan kandang.</li><li>Anggota Komunitas Garda Digital Desa yang tertarik pada IoT dan CCTV.</li><li>Perangkat desa yang terlibat dalam bidang keamanan dan ketertiban.</li></ul><h3>Rangkaian Kegiatan</h3><ol><li><strong>Pengantar dan orientasi lapangan</strong><br><span>Fasilitator menjelaskan gambaran umum sistem, manfaat, dan batasan teknis yang perlu dipahami warga.</span></li><li><strong>Survey lokasi dan desain titik pemasangan</strong><br><span>Tim bersama peternak menentukan titik terbaik untuk kamera, panel surya, dan perangkat edge agar area penting terpantau tanpa mengganggu aktivitas ternak.</span></li><li><strong>Instalasi perangkat dan pengujian awal</strong><br><span>Pemasangan kamera outdoor, penataan kabel, pengaturan sudut pandang, serta uji rekaman di siang dan malam hari.</span></li><li><strong>Konfigurasi notifikasi dan simulasi kejadian</strong><br><span>Peserta mempraktikkan cara menerima notifikasi di ponsel ketika sistem mendeteksi pergerakan mencurigakan, kemudian melakukan simulasi respon cepat.</span></li></ol><h3>Fokus Teknis Utama</h3><ul><li>Penggunaan panel surya dan baterai agar sistem tetap aktif saat listrik padam.</li><li>Pengaturan kualitas video yang seimbang antara kejernihan gambar dan kapasitas penyimpanan.</li><li>Pengiriman notifikasi ke gawai warga (SMS atau WhatsApp) ketika sensor gerak memicu kamera.</li></ul><h3>Etika dan Privasi</h3><ul><li>Menentukan area yang boleh direkam dan area yang harus tetap privat (misalnya bagian rumah atau jalan pribadi).</li><li>Memastikan pemilik kandang dan warga sekitar memahami tujuan pemasangan dan setuju dengan titik kamera.</li><li>Menetapkan siapa yang berwenang mengakses rekaman dan berapa lama rekaman disimpan di server desa.</li></ul><h3>Manfaat yang Diharapkan</h3><ul><li>Peternak merasa lebih aman karena kandang dipantau otomatis selama 24 jam.</li><li>Warga belajar memanfaatkan CCTV tidak hanya untuk keamanan, tetapi juga untuk memantau kondisi ternak.</li><li>Pemuda desa mendapatkan pengalaman praktis sebagai teknisi keamanan digital yang bisa membantu instalasi serupa di lokasi lain.</li></ul>',
                'date' => now()->addDays(5)->setTime(15, 0),
                'location' => 'Kandang Sapi Pak Suyatno, Padukuhan Trimulyo',
                'organizer' => $community->name,
                'category' => 'DIGITAL',
                'image' => 'https://images.unsplash.com/photo-1516467508483-a7212febe31a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                'output_description' => "1. Terpasangnya 2 unit kamera pengawas di area kandang dan pintu akses.\n2. Tersusunnya SOP sederhana penanganan kejadian mencurigakan bagi pemilik kandang dan tetangga sekitar.\n3. Adanya template laporan insiden yang bisa dilaporkan ke perangkat desa jika diperlukan.",
                'participants' => "- Kelompok peternak sapi setempat (10 orang)\n- Pemuda Komunitas Garda Digital Desa (8 orang)\n- Perangkat desa bidang keamanan dan ketertiban",
                'committee' => "Penanggung jawab: Ketua Komunitas Garda Digital Desa\nKoordinator teknis: Tim IoT Garda Digital\nDukungan lapangan: Ketua RT/RW setempat",
                'speaker_name' => 'Dimas Pratama',
                'speaker_institution' => 'Komunitas Garda Digital Desa',
                'speaker_expertise' => 'Implementasi CCTV dan sistem keamanan IoT skala desa',
                'participant_rules' => "1. Mengikuti arahan tim teknis saat berada di area instalasi.\n2. Tidak menyentuh perangkat dan kabel tanpa pendampingan.\n3. Menjaga etika pengambilan foto/video, terutama saat mendokumentasikan warga.\n4. Menggunakan alas kaki yang sesuai karena area kandang licin.",
                'required_equipment' => "Masker atau penutup hidung\nSepatu tertutup atau sandal jepit tebal\nBuku catatan dan pulpen",
            ]
        );
    }
}
