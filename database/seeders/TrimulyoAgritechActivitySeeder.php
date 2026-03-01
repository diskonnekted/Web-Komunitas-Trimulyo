<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\Activity;

class TrimulyoAgritechActivitySeeder extends Seeder
{
    public function run(): void
    {
        $official = Community::firstOrCreate(
            ['name' => 'Komunitas Trimulyo Agrotech'],
            [
                'description' => 'Komunitas Trimulyo Agritech',
                'category' => 'PERTANIAN',
                'contact' => 'Komunitas Trimulyo Agrotech - 0812-0000-2024',
            ]
        );

        $duplicate = Community::where('name', 'Trimulyo Agritech')->first();

        if ($duplicate && $duplicate->id !== $official->id) {
            Activity::where('community_id', $duplicate->id)->update(['community_id' => $official->id]);
            $duplicate->delete();
        }

        $community = $official;

        $title = 'Demo Lahan Smart Irrigation Berbasis Sensor Tanah';

        Activity::updateOrCreate(
            [
                'title' => $title,
                'community_id' => $community->id,
            ],
            [
                'description' => '<h2>Demo Lahan Smart Irrigation Trimulyo Agritech</h2><p>Kegiatan ini menghadirkan demo langsung pemanfaatan sensor kelembapan tanah dan sistem irigasi otomatis di lahan percontohan Kalurahan Trimulyo. Petani diajak melihat cara kerja perangkat, membaca data, dan menyesuaikan pola siram agar lebih hemat air namun tetap optimal untuk tanaman.</p><blockquote><p><em>“Air yang hemat dan tepat sasaran akan membuat lahan lebih produktif tanpa membebani petani.”</em></p></blockquote><h3>Tujuan Kegiatan</h3><ul><li>Mengenalkan konsep irigasi pintar (smart irrigation) yang sederhana dan bisa direplikasi di lahan warga.</li><li>Membantu petani memahami cara membaca data sensor tanah untuk menentukan waktu siram yang tepat.</li><li>Membuka diskusi tentang perhitungan biaya dan manfaat penerapan agritech di tingkat desa.</li></ul><h3>Rangkaian Acara</h3><ol><li><strong>Pemaparan konsep singkat</strong><br><span>Penjelasan prinsip kerja sensor tanah, kontrol pompa, dan alur data ke dashboard atau aplikasi.</span></li><li><strong>Demo di lahan percontohan</strong><br><span>Peserta melihat langsung pemasangan sensor di bedengan, cara alat membaca kondisi lembap/kering, dan bagaimana pompa menyala otomatis.</span></li><li><strong>Sesi pegang alat</strong><br><span>Peserta diajak mencoba mengubah setpoint kelembapan, memeriksa kabel, dan memantau tampilan data.</span></li><li><strong>Diskusi biaya dan perawatan</strong><br><span>Tim Trimulyo Agritech berbagi pengalaman biaya komponen, tips perawatan, dan skema kerja sama untuk petani yang ingin mencoba.</span></li></ol><h3>Manfaat bagi Petani</h3><ul><li>Mengurangi pemborosan air dan tenaga untuk menyiram secara manual.</li><li>Meningkatkan pemahaman petani terhadap data (angka kelembapan, durasi siram, dan pola cuaca).</li><li>Memberi gambaran nyata bahwa teknologi pertanian bisa dibuat bertahap dan disesuaikan dengan kemampuan modal warga.</li></ul>',
                'date' => now()->addDays(10)->setTime(8, 30),
                'location' => 'Lahan Percontohan Trimulyo Agritech',
                'organizer' => $community->name,
                'category' => 'PERTANIAN',
                'image' => 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=1200&q=80',
                'output_description' => "1. Terbentuknya satu petak lahan percontohan smart irrigation.\n2. Tersusunnya catatan sederhana standar kelembapan tanah untuk beberapa jenis tanaman.\n3. Daftar petani yang berminat mencoba sistem di lahannya masing-masing.",
                'participants' => "- Petani anggota Trimulyo Agritech\n- Perwakilan Gapoktan Trimulyo\n- Pemuda desa yang tertarik di bidang agritech",
                'committee' => "Penanggung jawab: Koordinator Trimulyo Agritech\nTim teknis sensor: Divisi IoT Trimulyo Agritech\nDukungan lapangan: Ketua RT dan pengurus kelompok tani setempat",
                'speaker_name' => 'Sugeng Prasetyo',
                'speaker_institution' => 'Trimulyo Agritech',
                'speaker_expertise' => 'Implementasi sensor tanah dan irigasi otomatis skala lahan kecil',
                'participant_rules' => "1. Mengikuti instruksi tim saat berada di area pemasangan sensor.\n2. Tidak menarik kabel atau memindahkan perangkat tanpa izin.\n3. Menggunakan alas kaki yang sesuai saat memasuki lahan.\n4. Mengisi daftar hadir dan form minat jika ingin mencoba di lahan sendiri.",
                'required_equipment' => "Topi atau pelindung kepala\nAir minum pribadi\nBuku catatan dan pulpen",
            ]
        );
    }
}
