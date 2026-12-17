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
- Setelah mengimpor database, pilih database `fatayat_nu_tangerang` di phpMyAdmin, lalu impor `database/migrations/005_structure_management.sql` dan `database/migrations/006_gallery_management.sql`. Keduanya berupa SQL untuk phpMyAdmin; 005 menyiapkan kategori dan roster, sedangkan 006 memasukkan enam foto Raker II dan tiga foto PKM ke **Admin → Galeri**. Daftar galeri publik dan galeri beranda mengikuti entri backend. Menghapus foto bawaan menghapusnya dari daftar galeri, tetapi file sumber tetap ada untuk bagian Agenda/slider. Data kurasi Agenda/slider tetap di `config/raker.php` dan `config/pkm.php`; penyelenggara serta tanggal kegiatan PKM belum terkonfirmasi.
- Instalasi lama perlu menjalankan `database/migrations/008_background_music_playlist.sql` satu kali. Musik latar dan urutannya kemudian dikelola di **Admin → Musik Latar**; format MP3, M4A, MP4, OGG, WAV, dan WebM didukung hingga 50 MB. Playlist diputar berurutan dan dapat diulang melalui kontrol di situs.

## Donasi
- Informasi rekening donasi dikelola di `config/donation-account.php`.
- Tombol Donasi membuka halaman rekening khusus di `donasi.php`. Tidak ada pembayaran yang diproses di website.

## Struktur Pengurus
- Halaman struktur pengurus tersedia di `/struktur-pengurus`.
- Migrasi `005_structure_management.sql` juga memastikan kolom kategori/kelompok tersedia dan memasukkan roster awal ke tabel `pengurus`; data tambahan lama serta foto yang sudah tersimpan tetap dipertahankan.
- Data pengurus dan foto selanjutnya dikelola melalui **Admin → Pengurus**. Pilih kategori dan kelompok (untuk Bidang/Lembaga), lalu unggah foto JPG, PNG, atau WebP berukuran maksimal 3 MB. Foto akan tampil di frame bundar pada halaman struktur; tanpa foto, avatar inisial tetap digunakan.
- `data/struktur-pengurus.php` menjadi sumber roster awal untuk migrasi. Informasi periode, nama organisasi, dan kontak halaman masih dikelola di file tersebut.

## Halaman Mitra
- Instalasi baru mendapatkan kolom halaman mitra, item berulang, dan empat draf mitra dari `database/database.sql`.
- Untuk instalasi lama, pilih database situs di phpMyAdmin lalu impor `database/migrations/007_partner_pages.sql` satu kali. Migrasi menambah kolom dan tabel tanpa menghapus data lama; slug empat mitra yang sudah ada akan dipakai kembali. Jangan jalankan migrasi ini pada database instalasi baru yang sudah memakai skema terbaru dari `database/database.sql`.
- Halaman detail menggunakan `/mitra-detail.php?slug=ihf` (juga `lkp3a`, `fordaf`, dan `koperasi-yasmin`). Konten, urutan, status aktif, logo, dan item halaman dapat dikelola melalui **Admin → Kemitraan → Edit Halaman**.
- Draf awal mengikuti materi contoh Kota Bandung dengan identitas wilayah disesuaikan ke PC Kota Tangerang. Angka pencapaian, tahun, identitas pengurus, kontak, alamat, dan nama instansi kerja sama sengaja dibiarkan kosong untuk diverifikasi sebelum diterbitkan.

## Struktur penting
- `index.php` dan halaman publik
- `admin/` dashboard dan fungsi manajemen
- `config/database.php` koneksi PDO
- `database/database.sql` skema dan data awal
- `assets/` stylesheet dan JavaScript
- `uploads/` tempat file gambar

Pastikan folder `uploads` dapat ditulis oleh web server. Pada shared hosting, gunakan folder project yang mendukung PHP 8 dan PDO MySQL.
