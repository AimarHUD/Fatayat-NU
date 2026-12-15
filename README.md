# Website Fatayat NU PC Kabupaten Tangerang

Website organisasi berbasis PHP Native 8, MySQL/PDO, Bootstrap 5, dan JavaScript tanpa proses build.

## Persyaratan
- PHP 8.1 atau lebih baru
- Ekstensi MySQL PDO aktif
- MySQL/MariaDB
- Laragon, XAMPP, atau hosting PHP

## Instalasi di Laragon/XAMPP
1. Letakkan folder project di `C:\laragon\www\FatayatNU` atau folder `htdocs` XAMPP.
2. Buat database dan tabel melalui phpMyAdmin dengan mengimpor `database/database.sql`.
3. Periksa `config/database.php`. Nilai bawaan menggunakan `localhost`, database `fatayat_nu_tangerang`, user `root`, dan password kosong.
4. Untuk konfigurasi yang berbeda, gunakan environment variable `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
5. Jalankan Laragon dan buka `http://localhost/FatayatNU/`.

## Login admin
- URL: `/admin/login.php`
- Username: `admin`
- Password: `admin123`

Segera ubah password administrator setelah instalasi. Password demo telah disimpan menggunakan `password_hash`.

## Pembaruan homepage dan agenda
- Untuk instalasi lama, jalankan `database/migrations/001_homepage_refresh.sql` satu kali pada database yang sudah digunakan. Migrasi ini menambahkan tabel agenda dan menandai data contoh bawaan sebagai draft.
- Isi identitas ketua, periode, foto, kontak, URL resmi, media sosial, logo, dan statistik melalui menu **Admin → Pengaturan Website** hanya setelah diverifikasi. Nilai kosong akan tampil sebagai TODO.
- Agenda dapat dikelola melalui **Admin → Agenda**. Agenda hanya tampil di website setelah statusnya diubah menjadi **Publikasi**.
- Logo dan foto harus berupa file lokal yang berizin; tidak ada logo, foto, tautan sosial, jumlah anggota, atau agenda resmi yang disediakan sebagai data contoh.
- Dokumentasi Raker II PC Fatayat NU Kota Tangerang dan foto PKM Kecamatan Ciledug ditampilkan terpisah dan diberi atribusi pada Beranda, Galeri, dan arsip Agenda. Foto lokal berada di `assets/images/raker-kota-tangerang/` dan `assets/images/pkm-ciledug/`; datanya dikelola lewat `config/raker.php` dan `config/pkm.php`. Penyelenggara serta tanggal kegiatan PKM belum terkonfirmasi.

## Konfigurasi kanal donasi
- `DONATION_URL_PUSAT` saat ini memakai `https://peduli.nu.or.id/` sesuai URL yang diberikan pengelola. Isi `DONATION_URL_PC` jika kanal PC resmi sudah dikonfirmasi; URL PC akan diprioritaskan.
- Isi URL hanya dengan alamat situs HTTPS resmi yang sudah diverifikasi. Nama platform pada `DONATION_NAME_PC` dan `DONATION_NAME_PUSAT` bersifat opsional.
- Seluruh tautan Donasi memakai satu resolver; URL PC diprioritaskan, URL pusat menjadi fallback, dan tombol nonaktif jika keduanya belum valid. Tidak ada pembayaran yang diproses di website ini.

## Struktur penting
- `index.php` dan halaman publik
- `admin/` dashboard dan fungsi manajemen
- `config/database.php` koneksi PDO
- `database/database.sql` skema dan data awal
- `assets/` stylesheet dan JavaScript
- `uploads/` tempat file gambar

Pastikan folder `uploads` dapat ditulis oleh web server. Pada shared hosting, gunakan folder project yang mendukung PHP 8 dan PDO MySQL.
