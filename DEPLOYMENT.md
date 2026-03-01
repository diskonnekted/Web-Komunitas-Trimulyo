# Panduan Deployment ke Server (Production)

Berikut adalah langkah-langkah untuk memasang aplikasi **Komunitas Trimulyo** di server Anda (VPS/Hosting) menggunakan source code dari GitHub.

## Persyaratan Server
Pastikan server Anda memiliki spesifikasi berikut:
- **PHP**: Versi 8.2 atau lebih baru
- **Database**: MySQL atau MariaDB
- **Web Server**: Nginx atau Apache
- **Composer**: Dependency manager untuk PHP
- **Node.js & NPM**: Untuk build aset frontend (Tailwind CSS)
- **Git**: Untuk mengambil kode dari GitHub

## Skenario: Deploy ke Folder yang Sudah Ada
Jika Anda sudah berada di dalam folder tujuan (misal: `~/htdocs/trimulyo.smartvillage.center`) dan folder tersebut memiliki isi (misal: folder `public` bawaan), ikuti langkah ini:

### 1. Bersihkan & Tarik Kode
Masuk ke terminal server Anda dan jalankan perintah berikut di dalam folder tersebut:

```bash
# Pindah ke folder tujuan
cd ~/htdocs/trimulyo.smartvillage.center

# Hapus folder public bawaan (PASTIKAN KOSONG/TIDAK PENTING)
# Jika ragu, rename saja: mv public public_old
rm -rf public 

# Inisialisasi Git dan ambil kode
git init
git remote add origin https://github.com/diskonnekted/Web-Komunitas-Trimulyo.git
git fetch
git checkout -t origin/main -f
```

### 2. Install Dependency PHP (Composer)
Install library PHP yang dibutuhkan.

```bash
composer install --optimize-autoloader --no-dev
```

### 3. Konfigurasi Environment (.env)
Salin file contoh konfigurasi dan sesuaikan dengan server Anda.

```bash
cp .env.example .env
nano .env
```
**Penting:** Ubah bagian berikut di dalam file `.env`:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://trimulyo.smartvillage.center`
- `DB_DATABASE=nama_database_anda`
- `DB_USERNAME=user_database_anda`
- `DB_PASSWORD=password_database_anda`

### 4. Generate App Key & Database
```bash
php artisan key:generate
php artisan migrate --seed --force
```

### 5. Install Dependency Frontend & Build
```bash
npm install
npm run build
```

### 6. Link Storage & Permission
```bash
php artisan storage:link

# Sesuaikan permission (contoh jika user web server adalah www-data)
# Jika menggunakan user hosting biasa, mungkin langkah chown tidak perlu, cukup chmod
chmod -R 775 storage bootstrap/cache
```

### 7. Optimasi
```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Konfigurasi Web Server (PENTING)

Struktur folder Laravel mengharuskan web server (Nginx/Apache) mengarah ke folder **`/public`**, bukan ke root folder proyek.

### Jika Menggunakan Nginx
Edit konfigurasi server block Nginx Anda:
```nginx
server {
    listen 80;
    server_name trimulyo.smartvillage.center;
    
    # PERHATIKAN BAGIAN INI: Tambahkan /public di akhir
    root /home/trimulyomin/htdocs/trimulyo.smartvillage.center/public; 

    index index.php;
    
    # ... konfigurasi lainnya ...
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    # ...
}
```

### Jika Menggunakan Apache
Pastikan `DocumentRoot` mengarah ke folder public:
```apache
DocumentRoot "/home/trimulyomin/htdocs/trimulyo.smartvillage.center/public"
<Directory "/home/trimulyomin/htdocs/trimulyo.smartvillage.center/public">
    AllowOverride All
    Require all granted
</Directory>
```

### Jika Tidak Bisa Mengubah Document Root (Shared Hosting)
Jika Anda **terpaksa** menaruh file index.php sejajar dengan folder `app`, `config`, dll (tidak disarankan untuk keamanan), Anda perlu memindahkan isi folder `public` ke root folder dan mengedit `index.php` untuk menyesuaikan path `require`.
