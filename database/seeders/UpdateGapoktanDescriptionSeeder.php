<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;

class UpdateGapoktanDescriptionSeeder extends Seeder
{
    public function run()
    {
        $description = "Gabungan Kelompok Tani (Gapoktan) adalah organisasi bentukan kumpulan beberapa kelompok tani (poktan) di tingkat desa/kelurahan yang bekerja sama untuk meningkatkan skala ekonomi, efisiensi usaha, dan posisi tawar petani. Gapoktan berfungsi sebagai wadah pembinaan, pemasaran hasil, permodalan, dan penyedia teknologi.

Berikut adalah deskripsi lengkap mengenai Gapoktan:

Tujuan Utama: Meningkatkan skala ekonomi, efisiensi usaha tani, dan kesejahteraan petani anggota melalui kerjasama dan pengelolaan hasil yang lebih terarah.

Fungsi dan Peran:
Unit Produksi: Menyediakan kebutuhan sarana produksi pertanian.
Pemasaran & Pengolahan: Memfasilitasi pascapanen dan memasarkan produk anggota agar mendapatkan harga lebih baik.
Permodalan: Memberikan akses permodalan, seperti melalui program PUAP (Pengembangan Usaha Agribisnis Perdesaan).
Wadah Pembinaan: Menjadi mitra pemerintah dalam memberikan informasi, teknologi, dan penyuluhan kepada petani.

Struktur: Terdiri dari minimal 3 (tiga) kelompok tani (Poktan) yang bergabung. Pengurusnya dipilih secara demokratis dan dikukuhkan oleh pemerintah desa/kelurahan.

Ciri Gapoktan yang Kuat: Memiliki pertemuan berkala, rencana kerja yang terukur, peraturan bersama yang ditaati, administrasi tertib, dan mampu bermitra dengan pihak luar.

Gapoktan kini juga berperan aktif sebagai badan usaha (seringkali berbentuk koperasi) untuk menyalurkan pupuk bersubsidi dan mengelola bisnis pertanian secara komersial.";

        Community::where('id', 1)->update(['description' => $description]);
        
        $this->command->info('Deskripsi Gapoktan berhasil diperbarui.');
    }
}
