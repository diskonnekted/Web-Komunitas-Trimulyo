<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Course;
use App\Models\CourseSection;
use App\Models\CourseLesson;
use Illuminate\Support\Str;

class EdgeGuardLmsSeeder extends Seeder
{
    public function run(): void
    {
        // Utamakan mengaitkan kursus ke komunitas utama (Trimulyo) yang tampil di halaman /communities/84
        $community = Community::find(84)
            ?? Community::where('name', 'like', '%Trimulyo%')->first()
            ?? Community::where('name', 'like', '%EdgeGuard%')->first();

        if (!$community) {
            $community = Community::create([
                'name' => 'Komunitas Kalurahan Trimulyo',
                'category' => 'LINGKUNGAN',
                'description' => 'Wadah warga untuk kegiatan komunitas dan mitigasi bencana di Kalurahan Trimulyo.',
                'contact' => 'Admin Komunitas - 0812-0000-0000',
                'image' => 'https://source.unsplash.com/800x600/?village,community',
            ]);
        }

        // Cari kursus yang sudah ada terlebih dahulu (berdasarkan slug atau judul)
        $course = Course::where('slug', 'kelas-monitoring-tanah-longsor-Rf57x')->first()
            ?? Course::where('slug', 'like', 'kelas-monitoring-tanah-longsor-%')->latest()->first()
            ?? Course::where('title', 'Kelas Monitoring Tanah Longsor')->latest()->first();

        if (!$course) {
            $course = Course::create([
                'community_id' => $community->id,
                'title' => 'Kelas Monitoring Tanah Longsor',
                'slug' => 'kelas-monitoring-tanah-longsor-Rf57x',
                'description' => 'Kelas praktis untuk komunitas tentang monitoring tanah longsor dengan detektor sling sederhana dan sistem peringatan dini ke kantor desa.',
                'content' => '<p>Selamat datang di Kelas Monitoring Tanah Longsor. Di kelas ini, kita mempelajari konsep dasar longsor, merancang alat detektor berbasis tarikan sling, menyambungkannya ke ESP32 LoRa, memasang di lapangan, hingga menghubungkan alarm ke kantor desa.</p>',
                'image' => 'https://source.unsplash.com/800x600/?landslide,hill',
                'author' => 'Komunitas EdgeGuard Desa',
                'is_published' => true,
            ]);
        } else {
            $course->update([
                'community_id' => $community->id,
                'title' => 'Kelas Monitoring Tanah Longsor',
                'slug' => 'kelas-monitoring-tanah-longsor-Rf57x',
                'description' => 'Kelas berjenjang untuk karang taruna, Destana, dan petani tentang cara membuat dan mengelola detektor longsor sederhana berbasis sling dan ESP32 LoRa.',
                'content' => '<p>Kursus ini terdiri dari tiga level: Basic (konsep longsor dan perangkap sling), Medium (elektronika dan IoT dengan ESP32 LoRa), dan Advanced (instalasi lapangan, kalibrasi, serta sistem penerima di kantor desa dan SOP evakuasi).</p>',
                'image' => $course->image ?: 'https://source.unsplash.com/800x600/?landslide,hill',
                'author' => $course->author ?: 'Komunitas EdgeGuard Desa',
                'is_published' => true,
            ]);
        }

        $basic = CourseSection::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Dasar Monitoring', 'level' => 'BASIC'],
            ['position' => 1]
        );
        $medium = CourseSection::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Instalasi & Kalibrasi', 'level' => 'MEDIUM'],
            ['position' => 2]
        );
        $advanced = CourseSection::updateOrCreate(
            ['course_id' => $course->id, 'title' => 'Operasional & Simulasi', 'level' => 'ADVANCED'],
            ['position' => 3]
        );

        // BASIC
        CourseLesson::updateOrCreate(
            ['slug' => 'pengantar-longsor'],
            [
                'course_id' => $course->id,
                'section_id' => $basic->id,
                'title' => 'Pengantar Longsor & Logika EWS Sederhana',
                'content' => '<h2>Pengantar Longsor</h2><p>Tanah longsor terjadi ketika gaya penahan tanah (akar, kekuatan tanah) kalah oleh gaya pendorong (berat tanah, air hujan, dan gravitasi). Banyak kejadian terjadi tiba-tiba di malam hari saat hujan deras.</p><h2>Kenapa Perlu EWS?</h2><p>Tujuan EWS (Early Warning System) adalah memberi sinyal <strong>lebih awal</strong> saat tanah mulai bergerak, sehingga warga punya waktu untuk mengungsi.</p><h2>Logika EWS Sederhana</h2><ul><li>Tanah bergerak &rarr; tali/sling ikut bergerak.</li><li>Sling menarik saklar &rarr; saklar klik.</li><li>ESP32 membaca klik &rarr; mengirim pesan ke kantor desa.</li></ul>',
                'video_url' => $course->video_url ?? null,
                'position' => 1,
                'is_published' => true,
            ]
        );

        CourseLesson::updateOrCreate(
            ['slug' => 'ekstensometer-sling'],
            [
                'course_id' => $course->id,
                'section_id' => $basic->id,
                'title' => 'Prinsip Ekstensometer Sling (Zona Stabil vs Labil)',
                'content' => '<h2>Zona Stabil vs Zona Labil</h2><p><strong>Zona stabil</strong> adalah tanah keras/tempat aman di mana box alat diletakkan. <strong>Zona labil</strong> adalah bagian lereng yang retak atau berpotensi longsor, tempat patok jangkar dipasang.</p><h2>Prinsip Ekstensometer</h2><p>Ekstensometer adalah alat untuk mengukur perubahan jarak antara dua titik. Pada versi sederhana ini, kita tidak menghitung centimeter-nya, tetapi hanya mendeteksi apakah jarak sudah berubah cukup jauh sehingga butuh peringatan.</p><ul><li>Patok A di zona labil.</li><li>Box alat (Patok B) di zona stabil.</li><li>Sling menghubungkan A dan B. Jika A bergeser, jarak A–B berubah, sling ikut tertarik.</li></ul>',
                'position' => 2,
                'is_published' => true,
            ]
        );

        CourseLesson::updateOrCreate(
            ['slug' => 'bahan-mekanik-trap'],
            [
                'course_id' => $course->id,
                'section_id' => $basic->id,
                'title' => 'Bahan Mekanik & Rancang Bangun Perangkap Sling',
                'content' => '<h2>Daftar Bahan Mekanik</h2><ul><li><strong>Limit switch</strong> tipe roller lever: saklar kecil dengan tuas roda yang akan menekan saat sling tertarik.</li><li><strong>Sling / kawat rem sepeda</strong>: kuat, fleksibel, tahan cuaca.</li><li><strong>Pegas</strong>: menjaga tegangan sling dan meredam getaran kecil.</li><li><strong>Turnbuckle</strong>: alat untuk menyetel kekencangan sling secara halus.</li><li><strong>Pipa PVC & box kedap air</strong>: melindungi kabel dan komponen dari hujan.</li></ul><h2>Bentuk Fisik Perangkap</h2><p>Sling masuk melalui pipa pelindung ke dalam box alat, kemudian diikat ke tuas limit switch. Saat tanah bergeser dan sling tertarik, tuas switch bergeser dan mengirim sinyal ke otak alat (ESP32).</p>',
                'position' => 3,
                'is_published' => true,
            ]
        );

        // MEDIUM
        CourseLesson::updateOrCreate(
            ['slug' => 'esp32-lora'],
            [
                'course_id' => $course->id,
                'section_id' => $medium->id,
                'title' => 'Pengenalan ESP32 LoRa & Alasan Memakai LoRa',
                'content' => '<h2>ESP32 LoRa sebagai Otak Alat</h2><p>ESP32 adalah mikrokontroler kecil dengan WiFi dan banyak pin I/O. Versi yang kita gunakan sudah terpasang modul radio <strong>LoRa</strong> sehingga bisa mengirim data jarak jauh ke kantor desa.</p><h2>Kenapa LoRa?</h2><ul><li>Lokasi rawan longsor sering jauh dari pemukiman.</li><li>Sinyal HP dan WiFi sering tidak stabil.</li><li>LoRa mampu menjangkau 1–5 km dengan daya kecil.</li></ul><p>Dengan kombinasi ESP32 + LoRa, alat di bukit bisa tetap terjangkau oleh gateway di kantor desa.</p>',
                'position' => 1,
                'is_published' => true,
            ]
        );

        CourseLesson::updateOrCreate(
            ['slug' => 'wiring-limit-switch'],
            [
                'course_id' => $course->id,
                'section_id' => $medium->id,
                'title' => 'Wiring Limit Switch ke ESP32',
                'content' => '<h2>Mengenal Kaki Limit Switch</h2><ul><li><strong>COM</strong> (Common).</li><li><strong>NO</strong> (Normally Open) &mdash; akan terhubung ke COM saat tuas ditekan.</li></ul><h2>Skema Koneksi</h2><ul><li>COM dihubungkan ke GND ESP32.</li><li>NO dihubungkan ke salah satu pin digital, misalnya GPIO 13.</li></ul><h2>Konsep INPUT_PULLUP</h2><p>Pin diset sebagai <code>INPUT_PULLUP</code> sehingga saat normal bernilai HIGH. Ketika sling menarik tuas switch, pin menjadi LOW karena terhubung ke GND.</p>',
                'position' => 2,
                'is_published' => true,
            ]
        );

        CourseLesson::updateOrCreate(
            ['slug' => 'logika-kode-lora'],
            [
                'course_id' => $course->id,
                'section_id' => $medium->id,
                'title' => 'Logika Kode: Dari Klik Menjadi Pesan LoRa',
                'content' => '<h2>Alur Program</h2><ol><li>Inisialisasi pin sling sebagai <code>INPUT_PULLUP</code>.</li><li>Baca status pin secara berkala.</li><li>Jika pin berubah dari HIGH ke LOW &rarr; artinya sling tertarik.</li><li>Kirim pesan peringatan melalui LoRa.</li><li>Tunggu beberapa detik agar tidak mengirim pesan berulang-ulang.</li></ol><h2>Contoh Pseudocode</h2><pre><code>const int pinSling = 13;

void setup() {
  pinMode(pinSling, INPUT_PULLUP);
}

void loop() {
  int statusSling = digitalRead(pinSling);
  if (statusSling == LOW) {
    kirimPesanKeDesa(\"BAHAYA! Pergerakan tanah di Titik A\");
    delay(5000); // cegah spam
  }
}</code></pre>',
            'github_url' => null,
            'download_url' => null,
            'position' => 3,
            'is_published' => true,
            ]
        );

        // ADVANCED
        CourseLesson::updateOrCreate(
            ['slug' => 'praktik-pemasangan-patok'],
            [
                'course_id' => $course->id,
                'section_id' => $advanced->id,
                'title' => 'Praktik Lapangan: Pemasangan Patok & Penarikan Sling',
                'content' => '<h2>Memilih Lokasi</h2><ul><li>Identifikasi retakan tanah yang sudah ada.</li><li>Pilih lokasi box alat di tanah yang keras dan aman.</li></ul><h2>Langkah Pemasangan</h2><ol><li>Pasang Patok A di zona labil (area retakan).</li><li>Pasang Patok B / tiang box di zona stabil.</li><li>Bentangkan sling dari A ke B, lewat jalur yang tidak mengganggu pergerakan warga dan ternak.</li><li>Lindungi sling dengan pipa di area yang rawan tersandung.</li></ol>',
                'position' => 1,
                'is_published' => true,
            ]
        );

        CourseLesson::updateOrCreate(
            ['slug' => 'kalibrasi-sling'],
            [
                'course_id' => $course->id,
                'section_id' => $advanced->id,
                'title' => 'Kalibrasi Tegangan Sling & Mengurangi False Alarm',
                'content' => '<h2>Tujuan Kalibrasi</h2><p>Menentukan kekencangan sling yang cukup sensitif terhadap pergerakan tanah, tetapi tidak mudah terpicu hanya oleh angin atau getaran kecil.</p><h2>Teknik Kalibrasi</h2><ol><li>Setel turnbuckle hingga sling terasa tegang tapi tidak ekstrem.</li><li>Geser Patok A beberapa centimeter untuk mensimulasikan pergerakan tanah.</li><li>Catat seberapa jauh gerakan yang dibutuhkan hingga saklar klik dan sistem mengirim alarm.</li><li>Ulangi sampai menemukan titik ideal (misalnya 5&ndash;10 cm).</li></ol>',
                'position' => 2,
                'is_published' => true,
            ]
        );

        CourseLesson::updateOrCreate(
            ['slug' => 'gateway-dan-sop-desa'],
            [
                'course_id' => $course->id,
                'section_id' => $advanced->id,
                'title' => 'Gateway Kantor Desa, Sirine, dan SOP Tanggap Darurat',
                'content' => '<h2>Perangkat di Kantor Desa</h2><ul><li>Gateway LoRa penerima pesan dari bukit.</li><li>Sirine atau lampu strobo sebagai indikator bahaya.</li><li>Opsional: dashboard sederhana untuk menampilkan titik pantau.</li></ul><h2>Alur Sinyal</h2><ol><li>Node bukit mengirim pesan: <em>\"AWAS: Longsor di Titik A (RT 05)\"</em>.</li><li>Gateway menerima dan memicu sirine/lampu.</li><li>Petugas piket membaca pesan dan mengkonfirmasi titik lokasi.</li></ol><h2>SOP Singkat</h2><ul><li>Aktifkan pengeras suara di balai dusun/masjid untuk memberi tahu warga.</li><li>Arahkan warga menuju titik kumpul aman yang sudah disepakati.</li><li>Catat waktu kejadian dan kirim laporan ke BPBD jika diperlukan.</li></ul>',
                'video_url' => null,
                'github_url' => null,
                'download_url' => null,
                'position' => 3,
                'is_published' => true,
            ]
        );
    }
}
