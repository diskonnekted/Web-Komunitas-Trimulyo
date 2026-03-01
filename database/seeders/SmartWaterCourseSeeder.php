<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Course;
use Illuminate\Support\Str;

class SmartWaterCourseSeeder extends Seeder
{
    public function run(): void
    {
        $community = Community::where('name', 'Komunitas Trimulyo Agrotech')->first();

        if (!$community) {
            return;
        }

        $title = 'Smart Watering: Sistem Irigasi Otomatis untuk Pot Tanaman';
        $slug = Str::slug($title . '-' . $community->id);

        $description = 'Kursus 2 hari untuk pemula yang ingin membuat sistem penyiraman tanaman otomatis berbasis ESP32 dan sensor kelembaban tanah, lengkap dengan dashboard HP.';

        $content = '
            <h2>Overview Kursus</h2>
            <p>Kursus ini disusun oleh Komunitas Trimulyo Agrotech berdasarkan modul Smart Irrigation System. Selama 2 hari, peserta diajak memahami logika dasar irigasi otomatis, merakit hardware, melakukan kalibrasi sensor, hingga menghubungkan sistem ke dashboard HP (Blynk/Telegram).</p>

            <h3>Tujuan Utama</h3>
            <ul>
                <li>Peserta pulang membawa satu set alat penyiram tanaman otomatis yang berfungsi.</li>
                <li>Peserta memahami cara membaca data kelembaban tanah dan mengatur ambang batas siram.</li>
                <li>Peserta bisa memantau dan mengendalikan pompa dari HP.</li>
            </ul>

            <h2>Silabus Ringkas (2 Hari / 8 Jam)</h2>

            <h3>Sesi 1: Pengenalan &amp; Anatomi Sistem</h3>
            <p>Pada sesi ini peserta mengenal konsep "tanah kering" menjadi perintah "nyalakan pompa". Dibahas peran setiap komponen:</p>
            <ul>
                <li><strong>Otak:</strong> ESP32 dengan WiFi &amp; Bluetooth.</li>
                <li><strong>Indera:</strong> sensor kelembaban tanah capacitive (dibandingkan dengan sensor resistive yang mudah korosi).</li>
                <li><strong>Otot:</strong> relay 1 channel dan pompa air mini.</li>
                <li><strong>Power:</strong> perbedaan 5V (USB) dan 12V (pompa).</li>
            </ul>

            <h3>Sesi 2: Merakit Hardware (Wiring)</h3>
            <p>Peserta merangkai semua komponen di breadboard tanpa solder:</p>
            <ul>
                <li>Sensor capacitive ke pin analog ESP32 (GPIO 34/35).</li>
                <li>Relay IN ke pin digital (mis. GPIO 26).</li>
                <li>Pompa terhubung melalui kontak NO dan COM pada relay.</li>
            </ul>
            <p>Disertai penguatan konsep <em>Safety First</em>: bermain aman dengan listrik dan air.</p>

            <h3>Sesi 3: Coding &amp; Kalibrasi Sensor</h3>
            <p>Peserta menginstal Arduino IDE, menambahkan board ESP32, lalu melakukan kalibrasi:</p>
            <ul>
                <li>Mencelup sensor ke air untuk mendapatkan nilai basah.</li>
                <li>Meletakkan sensor di udara untuk nilai kering.</li>
                <li>Menentukan threshold persentase kelembaban sebagai pemicu siraman.</li>
            </ul>
            <p>Logika dasar yang digunakan: <em>IF Soil &lt; 30% THEN Pump ON</em> dengan histeresis agar pompa tidak sering nyala-mati.</p>

            <h3>Sesi 4: IoT Dashboard &amp; Integrasi HP</h3>
            <p>Terakhir, peserta menghubungkan sistem ke platform IoT:</p>
            <ul>
                <li>Membuat dashboard di Blynk (gauge kelembaban, tombol manual, grafik riwayat).</li>
                <li>Alternatif penggunaan Telegram Bot untuk notifikasi sederhana.</li>
                <li>Simulasi tanah kering/basah dan pengujian respons sistem.</li>
            </ul>

            <h2>Contoh Potongan Kode</h2>
            <p>Kode inti menggunakan pembacaan analog, konversi ke persen, dan histeresis untuk mengendalikan pompa:</p>
            <pre><code class="language-cpp">// Contoh logika dasar Smart Watering
const int sensorPin = 34;
const int relayPin = 26;

const int dryValue = 3500; // Nilai di udara (kering)
const int wetValue = 1500; // Nilai di air (basah)

void loop() {
  int rawValue = analogRead(sensorPin);
  int soilPercent = map(rawValue, dryValue, wetValue, 0, 100);
  soilPercent = constrain(soilPercent, 0, 100);

  if (soilPercent &lt; 30) {
    digitalWrite(relayPin, LOW);
  } else if (soilPercent &gt; 60) {
    digitalWrite(relayPin, HIGH);
  }

  delay(1000);
}</code></pre>

            <h2>Kit Peralatan Peserta</h2>
            <p>Setiap peserta/kelompok disarankan memiliki:</p>
            <ul>
                <li>1x ESP32 development board.</li>
                <li>1x capacitive soil moisture sensor v1.2.</li>
                <li>1x relay module 1 channel 5V.</li>
                <li>1x pompa mini celup 5V/12V + selang ~50 cm.</li>
                <li>Kabel jumper (male-female, female-female).</li>
                <li>Wadah tanaman kecil dan media tanah.</li>
            </ul>

            <h2>Segmen Tambahan: Troubleshooting</h2>
            <ul>
                <li>Sensor cepat rusak: gunakan sensor capacitive, bukan resistive.</li>
                <li>Pompa kurang kuat: pertimbangkan pompa diafragma 12V untuk selang panjang.</li>
                <li>Bacaan tidak stabil: perhatikan panjang kabel sensor dan pertimbangkan kabel shielded atau tambahan kapasitor.</li>
            </ul>
        ';

        Course::updateOrCreate(
            ['title' => $title, 'community_id' => $community->id],
            [
                'slug' => $slug,
                'description' => $description,
                'content' => $content,
                'image' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1200&q=80',
                'video_url' => null,
                'file_path' => null,
                'author' => 'Komunitas Trimulyo Agrotech',
                'is_published' => true,
            ]
        );
    }
}

