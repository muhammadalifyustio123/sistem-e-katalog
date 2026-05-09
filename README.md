# UD Generasi Fiber Glass - Sistem Manajemen E-Katalog

Sistem Manajemen UD Generasi Fiber Glass adalah aplikasi e-katalog dan manajemen produk berbasis web yang dirancang khusus untuk mempermudah pengelolaan produk, kategori, dan pemesanan produk fiberglass. Aplikasi ini menyajikan katalog digital bagi pelanggan dan antarmuka *Content Management System* (CMS) dinamis bagi admin.

## 🚀 Fitur Utama

### 🛠️ Admin Panel (CMS)
- **Manajemen Produk Terintegrasi:** Proses CRUD (Create, Read, Update, Delete) yang intuitif untuk semua data produk.
- **Spesifikasi Produk Dinamis:** Menggunakan struktur data fleksibel (Key-Value pairs) untuk menyesuaikan spesifikasi yang berbeda-beda tiap produk tanpa perlu modifikasi *database schema*.
- **Manajemen Kategori & Relasi:** Pengelompokan produk dengan dukungan relasi *many-to-many* untuk fleksibilitas pengaturan katalog.
- **Manajemen Media & Aset:** Upload gambar produk dengan manajemen *storage* lokal/publik yang tertata.
- **Autentikasi & Keamanan:** Perlindungan dashboard admin dari akses tidak sah.

### 🌐 Frontend (Katalog Pelanggan)
- **Katalog Digital Interaktif:** Daftar produk yang disajikan dengan antarmuka yang bersih (*clean design*) dan responsif.
- **Pencarian & Filtering:** Pencarian cepat dan filter produk berdasarkan kategori.
- **Informasi Detail Produk:** Menampilkan rincian lengkap mulai dari harga, ketersediaan stok, deskripsi, hingga spesifikasi mendetail.
- **Sistem Pemesanan:** Formulir interaktif untuk kemudahan pelanggan dalam melakukan pemesanan (terintegrasi dengan *thankyou page*).

## 💻 Tech Stack

Proyek ini dibangun menggunakan teknologi modern:
- **Backend:** Laravel 9 (PHP 8.1+)
- **Frontend:** Tailwind CSS, Alpine.js, Laravel Blade
- **Database:** MySQL
- **Asset Bundler:** Laravel Mix

## ⚙️ Persyaratan Sistem

Pastikan lingkungan lokal Anda memenuhi persyaratan berikut sebelum melakukan instalasi:
- PHP ^8.1
- Composer
- Node.js & NPM
- MySQL 5.7+ atau MariaDB 10.2+

## 🛠️ Panduan Instalasi

Ikuti langkah-langkah berikut untuk menjalankan proyek ini secara lokal:

1. **Clone repository ini**
   ```bash
   git clone [repo-url]
   cd UD-Generasi
   ```

2. **Install dependensi PHP (Composer)**
   ```bash
   composer install
   ```

3. **Install dependensi Node (NPM)**
   ```bash
   npm install
   npm run development
   ```

4. **Konfigurasi Environment**
   Salin file konfigurasi `.env` dan sesuaikan pengaturan database Anda:
   ```bash
   cp .env.example .env
   ```

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Konfigurasi Database**
   Buka file `.env` dan atur koneksi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=username_database
   DB_PASSWORD=password_database
   ```

7. **Migrasi dan Seeder**
   Jalankan migrasi untuk membuat tabel database beserta data awal:
   ```bash
   php artisan migrate --seed
   ```

8. **Link Storage**
   Buat *symbolic link* agar gambar yang diunggah dapat diakses publik:
   ```bash
   php artisan storage:link
   ```

9. **Jalankan Aplikasi**
   Jalankan server *development*:
   ```bash
   php artisan serve
   ```
   Akses aplikasi pada `http://localhost:8000`.

## 📁 Struktur Direktori Utama

```text
sistem-e-katalog/
├── app/
│   ├── Http/Controllers/   # Logika bisnis (Admin & Frontend)
│   └── Models/             # Model Eloquent (Menu, Category, dll.)
├── resources/
│   ├── views/              # Tampilan Blade (Frontend & Admin panel)
│   ├── css/                # Styling Tailwind CSS
│   └── js/                 # File JavaScript & Alpine.js
├── routes/
│   └── web.php             # Definisi rute aplikasi
└── public/                 # Aset yang dapat diakses publik (CSS, JS terkompilasi, Storage)
```

## 🤝 Kontribusi

1. Lakukan *Fork* repository ini.
2. Buat *branch* fitur Anda (`git checkout -b fitur/nama-fitur-keren`).
3. *Commit* perubahan Anda (`git commit -m 'Menambahkan fitur keren'`).
4. *Push* ke *branch* tersebut (`git push origin fitur/nama-fitur-keren`).
5. Buat *Pull Request*.

## 📄 Lisensi

Proyek ini bersifat *open-sourced* dan dilisensikan di bawah [MIT License](LICENSE).