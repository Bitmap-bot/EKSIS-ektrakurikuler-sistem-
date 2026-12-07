# Website Manajemen Ekstrakurikuler SMK Cibitung 1

Website sekolah untuk membantu siswa mengenal dan mendaftar kegiatan ekstrakurikuler. Website juga menyediakan informasi berita, galeri kegiatan, profil sekolah, dan kontak.

Proyek ini dibuat sebagai proyek sekolah menggunakan PHP dan MySQL/MariaDB dengan XAMPP.

## Fitur

- Beranda dengan sorotan informasi sekolah.
- Daftar dan detail ekstrakurikuler, termasuk kategori, jadwal, pembina, dan foto.
- Form pendaftaran ekskul untuk siswa.
- Halaman admin untuk melihat pendaftaran, mengubah status, dan menghapus data.
- Halaman berita, galeri, profil sekolah, dan kontak.
- Tampilan responsif dengan Bootstrap.

> Berita dan galeri direncanakan dikelola melalui phpMyAdmin. Fitur yang sudah tersedia bergantung pada source code yang ada di repository.

## Teknologi

- HTML5
- CSS3
- Bootstrap 5
- PHP
- MySQL atau MariaDB
- XAMPP
- MySQLi dengan prepared statement

## Struktur Proyek

Contoh susunan folder yang digunakan:

```text
ekskul-smk/
├── index.php
├── ekstrakurikuler.php
├── detail-ekskul.php
├── daftar.php
├── berita.php
├── berita-detail.php
├── galeri.php
├── profil.php
├── kontak.php
├── koneksi.php
├── admin/
│   ├── login.php
│   └── pendaftaran.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── img/
└── database/
    └── db_ekstrakurikuler.sql
```

## Cara Menjalankan di XAMPP

1. Pasang dan buka XAMPP.
2. Salin folder proyek ke folder `htdocs`, misalnya `C:\xampp\htdocs\ekskul-smk`.
3. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
4. Buka `http://localhost/phpmyadmin`.
5. Pilih tab **Import**, lalu pilih file `database/db_ekstrakurikuler.sql` dari proyek.
6. Buka file `koneksi.php` dan sesuaikan host, username, password, serta nama database dengan pengaturan MySQL lokal. Nama database bawaan: `db_ekstrakurikuler`.
7. Buka website melalui `http://localhost/ekskul-smk/`.

## Database

File database berada di `database/db_ekstrakurikuler.sql`. Tabel utamanya:

- `ekstrakurikuler`: informasi ekskul.
- `pendaftaran`: data pendaftaran siswa dan statusnya.
- `admin`: akun untuk login ke halaman admin.
- `berita`: artikel berita sekolah.
- `galeri`: keterangan dan lokasi foto galeri.

Data pendaftaran terhubung ke ekskul melalui kolom `id_ekskul`. Satu siswa dapat mendaftar ke lebih dari satu ekskul. Data ekskul di file SQL adalah data awal dan dapat disesuaikan melalui phpMyAdmin.

## Catatan Keamanan

- Gunakan prepared statement saat menyimpan data dari form.
- Simpan password admin menggunakan `password_hash()`; jangan simpan password dalam bentuk teks biasa.
- Jangan unggah password database atau data pribadi siswa ke repository publik.
- Sebelum dipakai sungguhan, ubah pengaturan akun database sesuai lingkungan yang digunakan.

## Pengembangan

Proyek ini merupakan proyek sekolah dan dapat dikembangkan lebih lanjut sesuai kebutuhan SMK Cibitung 1. Data seperti jadwal, pembina, foto, berita, galeri, serta informasi kontak perlu disesuaikan dengan data resmi sekolah.


