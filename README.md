# WISATA PURBALINGGA (WISATA PBG)

Website informasi pariwisata Kabupaten Purbalingga yang bertujuan untuk memperkenalkan berbagai destinasi wisata serta memudahkan masyarakat dalam memperoleh informasi mengenai tempat wisata.

## Tentang Proyek

Wisata Purbalingga merupakan aplikasi berbasis web yang dikembangkan sebagai media informasi pariwisata di Kabupaten Purbalingga. Website ini menyediakan informasi destinasi wisata yang dikelompokkan berdasarkan kategori sehingga pengunjung dapat menemukan tempat wisata sesuai minat.

Website ini juga dilengkapi halaman administrator untuk membantu pengelolaan data destinasi, kategori, foto, pengguna, dan ulasan pengunjung.

## Fitur Website

### 1. Fitur Pengunjung
- Melihat halaman beranda dan informasi wisata.
- Melihat daftar destinasi wisata.
- Melihat destinasi berdasarkan kategori wisata.
- Melihat detail destinasi wisata.
- Melihat deskripsi, lokasi, harga tiket, dan jam operasional.
- Melihat foto-foto destinasi wisata.
- Memberikan ulasan dan rating terhadap destinasi wisata.

### 2. Fitur Administrator
- Login administrator.
- Dashboard admin.
- Mengelola data destinasi wisata.
- Menambahkan dan menghapus destinasi wisata.
- Mengelola kategori wisata.
- Mengelola foto destinasi.
- Melihat dan mengelola ulasan pengunjung.
- Mengelola data pengguna.

## Teknologi yang Digunakan

- **PHP** – Bahasa pemrograman sisi server.
- **MySQL** – Sistem manajemen basis data.
- **HTML5** – Membuat struktur halaman website.
- **CSS3** – Mengatur tampilan website.
- **JavaScript** – Mendukung interaksi pada website.
- **Bootstrap** – Membantu membuat tampilan responsif.
- **AdminLTE** – Template antarmuka dashboard administrator.
- **Bootstrap Icons** – Ikon pada tampilan website.

## Struktur Folder

```text
wisata_purbalingga/
│
├── admin/
│   ├── index.php
│   ├── tambah-destinasi.php
│   ├── kategori.php
│   ├── foto-destinasi.php
│   ├── ulasan.php
│   └── pengguna.php
│
├── assets/
│   ├── css/
│   ├── js/
│   └── img/
│       └── galeri/
│
├── database/
│   └── wisata_purbalingga (1).sql
│
├── users/
│   ├── index.php
│   ├── kategori.php
│   ├── detail.php
│   ├── detail_wisata.php
│   └── ulasan.php
│
├── index.php
├── koneksi.php
├── register.php
├── buat_akun.php
└── logout.php
```

## Instalasi dan Menjalankan Website

### Persyaratan
- XAMPP
- PHP
- MySQL
- Web browser

### Langkah Instalasi

1. Clone atau download repository ini.
2. Pindahkan folder `wisata_purbalingga` ke dalam direktori `htdocs` pada XAMPP.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Buka phpMyAdmin melalui browser:

   `http://localhost/phpmyadmin`

5. Buat database dengan nama:

   `wisata_purbalingga`

6. Pilih database tersebut, kemudian import file SQL yang tersedia di folder `database`.
7. Sesuaikan konfigurasi database pada file `koneksi.php`.
8. Buka website melalui browser:

   `http://localhost/wisata_purbalingga/`

## Konfigurasi Database

Sesuaikan pengaturan koneksi pada file `koneksi.php` dengan konfigurasi MySQL di komputer masing-masing.

Contoh konfigurasi lokal:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "wisata_purbalingga";
$port = 3306;
```

Jangan mengunggah password database atau informasi rahasia ke repository publik.

## Database

Database website menggunakan MySQL dengan beberapa tabel utama:

- `destinasi` – Menyimpan informasi destinasi wisata.
- `kategori` – Menyimpan kategori wisata.
- `foto_destinasi` – Menyimpan data foto destinasi.
- `ulasan` – Menyimpan ulasan dan rating pengunjung.
- `users` – Menyimpan data pengguna dan administrator.

## Tujuan Pengembangan

Website Wisata Purbalingga dikembangkan untuk:
- Memperkenalkan potensi pariwisata Kabupaten Purbalingga.
- Mempermudah masyarakat mencari informasi destinasi wisata.
- Menyediakan informasi wisata dalam satu website.
- Membantu administrator mengelola informasi pariwisata secara terstruktur.

## Pengembang

**Proyek:** Website Wisata Purbalingga (Wisata PBG)

**Jenis Proyek:** Website Informasi Pariwisata

**Bahasa:** PHP, HTML, CSS, dan JavaScript

**Database:** MySQL

---

© 2026 Wisata Purbalingga. All Rights Reserved.
