<?php
declare(strict_types=1);

$photos = [
    [
        'foto' => 'assets/images/pkm-ciledug/pkm-01-kegiatan.webp',
        'judul' => 'Dokumentasi kegiatan PKM di Kecamatan Ciledug.',
    ],
    [
        'foto' => 'assets/images/pkm-ciledug/pkm-02-komitmen.webp',
        'judul' => 'Momen komitmen bersama dalam kegiatan PKM di Kecamatan Ciledug.',
    ],
    [
        'foto' => 'assets/images/pkm-ciledug/pkm-03-sambutan.webp',
        'judul' => 'Sambutan pada dokumentasi kegiatan PKM di Kecamatan Ciledug.',
    ],
];

return [
    'title' => 'Komitmen Bersama Penurunan dan Pencegahan Stunting Kecamatan Ciledug',
    'date_label' => 'Tanggal belum terkonfirmasi',
    'location' => 'Kecamatan Ciledug',
    'description' => 'Backdrop dokumentasi menyebut komitmen bersama penurunan dan pencegahan stunting. Nama penyelenggara dan tanggal kegiatan belum terkonfirmasi.',
    'source_url' => 'https://drive.google.com/drive/folders/12YqhaX_RCAX6NiN1jFzTK7u6vLjyYa_a',
    'photos' => $photos,
    'hero_photos' => [$photos[0], $photos[2]],
];
