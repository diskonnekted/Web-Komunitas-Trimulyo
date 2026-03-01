
---

## Cara Melakukan Update (Pull Terbaru)

Jika ada pembaruan kode di GitHub dan Anda ingin mengupdate server, jalankan langkah-langkah berikut:

### 1. Masuk ke Mode Maintenance (Opsional)
Agar pengguna tidak mengakses aplikasi saat proses update berlangsung.
```bash
php artisan down
```

### 2. Tarik Kode Terbaru
```bash
git pull origin main
```

### 3. Update Dependency (Jika Ada)
```bash
composer install --no-dev --optimize-autoloader
```

### 4. Jalankan Migrasi Database
Jika ada perubahan struktur database.
```bash
php artisan migrate --force
```

### 5. Build Ulang Aset Frontend (Jika Perlu)
Jika ada perubahan pada file CSS/JS.
```bash
npm install
npm run build
```

### 6. Bersihkan & Cache Ulang Konfigurasi
Penting dilakukan agar perubahan konfigurasi terbaca.
```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 7. Keluar dari Mode Maintenance
```bash
php artisan up
```

Selesai! Server Anda sekarang menggunakan versi terbaru.
