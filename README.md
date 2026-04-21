
# 🌾 WARTRANS KAGUBANG 
**Sistem Informasi Warga Transmigrasi Kawasan Gula Habang**

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)

## 📖 Tentang Aplikasi
**WARTRANS KAGUBANG** (Warga Transmigrasi Kawasan Gula Habang) adalah inovasi digital berbentuk tata kelola yang diterapkan di Kabupaten Balangan. Aplikasi berbasis *web* ini dirancang khusus untuk mempermudah dan mendigitalisasi pendataan warga transmigrasi, pendataan kelompok tani, serta pemantauan penyaluran bantuan atau hibah agar lebih tepat sasaran.


## 🎯 Latar Belakang & Permasalahan
Pengembangan aplikasi ini dilatarbelakangi oleh beberapa isu strategis:
* Tidak adanya data warga transmigrasi yang tepat dan akurat.
* Data dan daftar penerima bantuan/hibah belum termonitoring dengan baik.
* Tata kelola administrasi yang sebelumnya masih bersifat manual dan belum tertata rapi.

## 💡 Manfaat & Hasil Inovasi
Kehadiran sistem aplikasi ini memberikan dampak positif, antara lain:
* Menciptakan tata kelola administrasi yang rapi, tepat, akurat, dan *paperless*.
* Memudahkan proses monitoring penyaluran bantuan/hibah secara bertahap dan berkelanjutan.
* Terciptanya data Warga Transmigrasi dan Kelompok Tani yang rapi, dengan peningkatan keakuratan data dari 0% menjadi 75%.

## ✨ Fitur Utama
1. **Portal Transparansi Publik (Beranda):** Halaman depan informatif bagi masyarakat untuk memantau statistik total penduduk, warga disetujui, kelompok tani, dan riwayat penyaluran bantuan terbaru tanpa perlu login.
2. **Dashboard Admin:** Dasbor ringkasan untuk memantau aktivitas keseluruhan.
3. **Manajemen Data Penduduk:** Pendaftaran dan pengelolaan data identitas Warga Transmigrasi.
4. **Manajemen Kelompok Tani:** Pendataan dan pengelompokan warga ke dalam Kelompok Tani.
5. **Manajemen Bantuan (Grant Aid):** Pencatatan dan monitoring penyaluran bantuan kepada warga/kelompok tani.
6. **Cetak & Rekap Laporan:** Fitur untuk mengunduh rekap data administrasi dan bantuan dalam format yang rapi.

## 🛠️ Teknologi yang Digunakan
* **Framework Backend:** Laravel 
* **Frontend:** Bootstrap 5, HTML5, CSS3, JavaScript (jQuery)
* **Template Admin:** Material Dashboard
* **Database:** MySQL

## 🚀 Panduan Instalasi (Development)

Ikuti langkah-langkah berikut untuk menjalankan aplikasi ini di komputer lokal (localhost):

1. **Clone Repository**
   ```bash
   git clone [https://github.com/username-kamu/aplikasi-migrasi-balangan.git](https://github.com/username-kamu/aplikasi-migrasi-balangan.git)
   cd aplikasi-migrasi-balangan
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan atur koneksi database kamu:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=wartrans_db
   DB_USERNAME=root
   DB_PASSWORD=root
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Database**
   * Buat database baru di MySQL (misal menggunakan phpMyAdmin) dengan nama `db_wartrans`.
   * **Import file `.sql`** yang terdapat di dalam folder `database_sql/` (jika tersedia di repository ini) ke dalam database yang baru saja dibuat untuk memuat struktur tabel beserta data awalnya.
   * *(Alternatif)* Jika kamu menggunakan migration: jalankan `php artisan migrate --seed`

6. **Jalankan Aplikasi**
   ```bash
   php artisan serve
   ```
   * Halaman Publik (Beranda): `http://127.0.0.1:8000`
   * Halaman Login Admin: `http://127.0.0.1:8000/login-admin`

## 🐳 Docker Setup (Recommended)

Untuk menjalankan proyek ini menggunakan Docker, ikuti langkah-langkah berikut:

1. **Jalankan Container**
   ```bash
   docker-compose up -d --build
   ```

2. **Akses Aplikasi**
   - **Aplikasi Laravel**: [http://localhost:8000](http://localhost:8000)
   - **phpMyAdmin**: [http://localhost:8080](http://localhost:8080) (Log in dengan Username: `root`, Password: `root`)

3. **Setup Awal di Dalam Container**
   ```bash
   # Masuk ke container app
   docker-compose exec app bash

   # Di dalam container, jalankan setup dasar (Backend & Frontend):
   composer install
   npm install
   npm run build
   php artisan key:generate
   php artisan migrate --seed # Atau migrasi manual sesuai kebutuhan
   exit
   ```

## 🤝 Hak Cipta & Lisensi
Aplikasi ini dikembangkan sebagai bentuk Inovasi Daerah.
Hak Cipta &copy;2026 Dinas Koperasi UKM & Tenaga Kerja Kabupaten Balangan.
```
