# Sistem Informasi Akademik - UNTAG Surabaya

Aplikasi web untuk manajemen akademik yang dikembangkan menggunakan Laravel 11.

## Deskripsi

Sistem Informasi Akademik adalah aplikasi berbasis web yang dirancang untuk mengelola data akademik di Universitas 17 Agustus 1945 Surabaya. Aplikasi ini menyediakan fitur untuk admin, dosen, dan mahasiswa.

## Fitur Utama

### Admin
- Manajemen data mahasiswa (CRUD)
- Manajemen data dosen (CRUD)
- Manajemen mata kuliah (CRUD)
- Manajemen kelas (CRUD)
- Manajemen master data (Fakultas & Program Studi)
- Export data ke Excel dan PDF
- Upload dan manajemen file ijazah mahasiswa
- Manajemen data kesehatan dan riwayat IPK mahasiswa

### Mahasiswa
- Melihat dashboard akademik
- Grafik perkembangan IPS/IPK
- Grafik SKS per semester
- Pengambilan KRS (Kartu Rencana Studi)
- Manajemen profil

### Dosen
- Melihat dashboard
- Manajemen profil

## Teknologi yang Digunakan

- **Framework**: Laravel 11
- **Database**: MySQL
- **Frontend**: Blade Template, TailwindCSS, Alpine.js
- **Library Tambahan**:
  - Maatwebsite Excel (Export Excel)
  - DomPDF (Export PDF)
  - Chart.js (Visualisasi data)

## Instalasi

1. Clone repository
```bash
git clone [repository-url]
cd UAS_PAW
```

2. Install dependencies
```bash
composer install
npm install
```

3. Konfigurasi environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di file `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username
DB_PASSWORD=password
```

5. Jalankan migrasi database
```bash
php artisan migrate
```

6. Jalankan seeder (opsional)
```bash
php artisan db:seed
```

7. Buat symbolic link untuk storage
```bash
php artisan storage:link
```

8. Jalankan aplikasi
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://127.0.0.1:8000`

## Akun Default

Setelah menjalankan seeder, gunakan akun berikut untuk login:

- **Admin**: username `admin`, password `1`
- **Mahasiswa**: username `mahasiswa`, password `1`
- **Dosen**: username `dosen`, password `1`

## Struktur Database

### Tabel Utama
- `users` - Data pengguna sistem
- `mahasiswa` - Data mahasiswa
- `dosen` - Data dosen
- `mata_kuliah` - Data mata kuliah
- `kelas` - Data kelas perkuliahan
- `krs` - Kartu Rencana Studi mahasiswa
- `fakultas` - Master data fakultas
- `program_studi` - Master data program studi
- `mahasiswa_ipk_history` - Riwayat IPK mahasiswa
- `mahasiswa_health_record` - Data kesehatan mahasiswa
- `mahasiswa_medical_history` - Riwayat medis mahasiswa

## Fitur Keamanan

- Autentikasi berbasis session
- Middleware untuk role-based access control
- Password hashing menggunakan bcrypt
- CSRF protection
- File upload validation

## Kontributor

Proyek UAS Pengembangan Aplikasi Web - UNTAG Surabaya 2025

## Lisensi

Proyek ini dibuat untuk keperluan akademik.
