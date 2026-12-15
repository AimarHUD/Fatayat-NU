# Website Fatayat NU PC Kota Tangerang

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
- Untuk database lama saja, jalankan `database/migrations/004_agenda_management.sql` satu kali setelah migrasi sebelumnya. Migrasi ini mempertahankan tanggal, jam mulai, dan lokasi agenda lama, menetapkan tipe lokasinya sebagai offline, lalu menghapus kolom status lama. Kolom jam selesai dan link pendaftaran agenda lama dibiarkan kosong sampai dilengkapi melalui Admin → Agenda. Instalasi baru mendapatkan skema terbaru dari `database/database.sql` dan tidak perlu menjalankan migrasi 004.
- Isi identitas ketua, periode, foto, kontak, URL resmi, media sosial, logo, dan statistik melalui menu **Admin → Pengaturan Website** hanya setelah diverifikasi. Nilai kosong akan tampil sebagai TODO.
- Agenda dapat dikelola melalui **Admin → Agenda**. Agenda yang disimpan langsung tersedia di halaman publik; tidak ada lagi status draft/publikasi.
- Logo dan foto harus berupa file lokal yang berizin; tidak ada logo, foto, tautan sosial, jumlah anggota, atau agenda resmi yang disediakan sebagai data contoh.
- Dokumentasi Raker II PC Fatayat NU Kota Tangerang dan foto PKM Kecamatan Ciledug ditampilkan terpisah dan diberi atribusi pada Beranda, Galeri, dan arsip Agenda. Foto lokal berada di `assets/images/raker-kota-tangerang/` dan `assets/images/pkm-ciledug/`; datanya dikelola lewat `config/raker.php` dan `config/pkm.php`. Penyelenggara serta tanggal kegiatan PKM belum terkonfirmasi.

## Donasi
- Informasi rekening donasi dikelola di `config/donation-account.php`.
- Tombol Donasi membuka halaman rekening khusus di `donasi.php`. Tidak ada pembayaran yang diproses di website.

## Struktur Pengurus
- Halaman struktur pengurus tersedia di `/struktur-pengurus`.
- Data jabatan, pengurus, dan kontak dikelola di `data/struktur-pengurus.php`.
- Letakkan foto pengurus resmi di `assets/images/pengurus/`, lalu isi path lokal pada field `foto` di file data. Foto kosong otomatis menampilkan avatar.

## Struktur penting
- `index.php` dan halaman publik
- `admin/` dashboard dan fungsi manajemen
- `config/database.php` koneksi PDO
- `database/database.sql` skema dan data awal
- `assets/` stylesheet dan JavaScript
- `uploads/` tempat file gambar

Pastikan folder `uploads` dapat ditulis oleh web server. Pada shared hosting, gunakan folder project yang mendukung PHP 8 dan PDO MySQL.
