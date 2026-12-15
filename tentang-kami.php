<?php
declare(strict_types=1);require __DIR__.'/config/database.php';require __DIR__.'/includes/functions.php';$settings=settings($pdo);$pageTitle='Tentang Kami | '.$settings['nama_organisasi'];$pageDescription='Mengenal perjalanan, nilai, dan kiprah Fatayat NU PC Kota Tangerang dalam memberdayakan perempuan muda.';$pageBanner=['theme'=>'about','breadcrumb'=>'Tentang Kami','kicker'=>'Profil Organisasi','kicker_icon'=>'bi-flower1','title'=>'Tentang Fatayat NU Kota Tangerang','description'=>$pageDescription,'art_icon'=>'bi-flower1','float_icon_one'=>'bi-people-fill','float_icon_two'=>'bi-heart-fill','label_icon'=>'bi-stars','art_label'=>'Perempuan muda berdaya'];
$pengurus=$pdo->query("SELECT * FROM pengurus ORDER BY id")->fetchAll();$galeri=$pdo->query("SELECT * FROM galeri ORDER BY created_at DESC LIMIT 6")->fetchAll();
require __DIR__.'/includes/header.php';require __DIR__.'/includes/navbar.php';
?>
<?php require __DIR__.'/includes/page-banner.php'; ?>
<main id="main-content"><section class="section"><div class="container"><div class="row g-5 align-items-center"><div class="col-lg-6" data-aos="fade-right"><div class="portrait" style="height:420px"><i class="bi bi-flower1"></i></div></div><div class="col-lg-6" data-aos="fade-left"><div class="section-kicker">Profil Organisasi</div><h2 class="section-title mb-4"><?=e($settings['nama_organisasi'])?></h2><p class="section-desc"><?=e($settings['tentang_singkat'])?></p><p class="section-desc">Fatayat NU berperan dalam pengkaderan perempuan muda, penguatan kapasitas, pemberdayaan ekonomi, pelayanan sosial, kesehatan, pendidikan, dan advokasi sesuai nilai-nilai keagamaan serta kemaslahatan masyarakat.</p></div></div></div></section>
<section class="section history-section">
  <div class="container">
    <div class="history-heading" data-aos="fade-up">
      <div>
        <div class="section-kicker">Jejak Perjalanan</div>
        <h2 class="section-title">Sejarah Fatayat NU</h2>
      </div>
      <div class="history-year"><strong>1950</strong><span>Tahun Berdiri</span></div>
    </div>
    <div class="history-intro" data-aos="fade-up" data-aos-delay="100">
      <i class="bi bi-flower1"></i>
      <p>Fatayat NU lahir sebagai wadah bagi perempuan muda Nahdlatul Ulama untuk mengembangkan kepemimpinan, pengkaderan, pendidikan, dan pengabdian bagi masyarakat.</p>
    </div>
    <div class="history-timeline">
      <article class="history-item" data-aos="fade-right" tabindex="0">
        <div class="history-marker"><span>1940</span></div>
        <div class="history-card">
          <span class="history-label">Awal Perintisan</span>
          <h3>Perempuan Muda NU Mulai Bergerak</h3>
          <p>Dalam Muktamar NU ke-15 di Surabaya pada 1940, pelajar putri MTs NU Surabaya terlibat dalam kepanitiaan bersama Muslimat NU. Kehadiran mereka kemudian melahirkan komunitas Putri NUM, Pemudi NUM, dan Fatayat.</p>
        </div>
        <div class="history-extra">
          <div class="history-extra-content">
            <span class="history-extra-kicker"><i class="bi bi-journal-text"></i> Bacaan lanjutan</span>
            <p>Keterlibatan perempuan muda dalam kepanitiaan muktamar menjadi salah satu akar tumbuhnya ruang organisasi bagi pemudi NU.</p>
            <figure class="history-reference-image">
              <img src="<?=e(base_url('assets/images/anggia-ermarini-commons.jpg'))?>" alt="Anggia Ermarini, Ketua Umum PP Fatayat NU pada 2015–2020">
              <figcaption>Ilustrasi tokoh Fatayat NU, bukan foto Muktamar 1940. Foto: Syaiful Bahri, <a href="https://commons.wikimedia.org/wiki/File:Anggia_Ermarini.jpg" target="_blank" rel="noopener">Wikimedia Commons (CC0)</a>.</figcaption>
            </figure>
            <div class="history-reading">
              <a href="https://jurnalmiqotojs.uinsu.ac.id/index.php/jurnalmiqot/article/view/260" target="_blank" rel="noopener"><i class="bi bi-journal-bookmark"></i> Hamidah (2016), “Indonesian Islamic Movement of Women: A Study of Fatayat Muslimat NU (1938–2013),” MIQOT 40(1).</a>
              <a href="https://jabar.nu.or.id/sejarah/sejarah-fatayat-nu-SjUDc" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> Baca sumber sejarah di NU Online Jabar</a>
            </div>
          </div>
        </div>
      </article>
      <article class="history-item history-item-right" data-aos="fade-left" tabindex="0">
        <div class="history-marker"><span>1948</span></div>
        <div class="history-card">
          <span class="history-label">Masa Konsolidasi</span>
          <h3>Koordinasi Gerakan Pemudi</h3>
          <p>Murtasiyah di Surabaya, Ghuzaimah Mansur di Gresik, dan Aminah di Sidoarjo aktif mengoordinasikan pemudi NU. Jaringan awal ini tumbuh di Surabaya, Gresik, Sidoarjo, dan Pasuruan.</p>
        </div>
        <div class="history-extra">
          <div class="history-extra-content">
            <span class="history-extra-kicker"><i class="bi bi-journal-text"></i> Bacaan lanjutan</span>
            <p>Gerakan di sejumlah kota tersebut menjadi fondasi konsolidasi organisasi sebelum Fatayat NU memperoleh pengakuan resmi.</p>
            <figure class="history-reference-image">
              <img src="<?=e(base_url('assets/images/history-1948.svg'))?>" alt="Ilustrasi kader pemudi NU yang saling terhubung">
              <figcaption>Ilustrasi konsolidasi kader, bukan foto arsip tahun 1948.</figcaption>
            </figure>
            <div class="history-reading">
              <a href="https://jurnalmiqotojs.uinsu.ac.id/index.php/jurnalmiqot/article/view/260" target="_blank" rel="noopener"><i class="bi bi-journal-bookmark"></i> Hamidah (2016), studi sosial-historis Fatayat-Muslimat NU 1938–2013, MIQOT 40(1).</a>
              <a href="https://jabar.nu.or.id/sejarah/sejarah-fatayat-nu-SjUDc" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> Sumber sejarah: NU Online Jabar</a>
            </div>
          </div>
        </div>
      </article>
      <article class="history-item history-item-highlighted" data-aos="fade-right" tabindex="0">
        <div class="history-marker"><span>1950</span></div>
        <div class="history-card history-card-featured">
          <span class="history-label">Pengesahan Resmi</span>
          <h3>Fatayat NU Menjadi Badan Otonom</h3>
          <p>Melalui dukungan Ketua Umum PBNU KH Mochammad Dahlan, Dewan Pimpinan Fatayat NU memperoleh pengakuan pada 14 Februari 1950. Pada Muktamar NU ke-18 di Jakarta tahun yang sama, Fatayat NU diputuskan menjadi badan otonom NU.</p>
        </div>
        <div class="history-extra">
          <div class="history-extra-content">
            <span class="history-extra-kicker"><i class="bi bi-journal-text"></i> Bacaan lanjutan</span>
            <p>Catatan sejarah juga menyebut Fatayat NU didirikan pada 24 April 1950. Pengakuan PBNU pada Februari dan keputusan Muktamar NU ke-18 menjadi bagian penting dari proses penguatan organisasinya.</p>
            <a href="https://jabar.nu.or.id/sejarah/sejarah-fatayat-nu-SjUDc" target="_blank" rel="noopener">Baca sejarah lengkap di NU Online Jabar <i class="bi bi-arrow-up-right"></i></a>
          </div>
        </div>
      </article>
      <article class="history-item history-item-right" data-aos="fade-left" tabindex="0">
        <div class="history-marker"><span>1951</span></div>
        <div class="history-card">
          <span class="history-label">Penyebaran Informasi</span>
          <h3>Majalah Melati Terbit</h3>
          <p>Fatayat NU menerbitkan majalah <em>Melati</em> sebagai wadah komunikasi antar kader, sekaligus memperluas ruang pendidikan dan penyebaran gagasan organisasi.</p>
        </div>
        <div class="history-extra">
          <div class="history-extra-content">
            <span class="history-extra-kicker"><i class="bi bi-journal-text"></i> Bacaan lanjutan</span>
            <p>Pada tahun berikutnya, jumlah cabang Fatayat NU tercatat mencapai 28 dengan 4.087 anggota. Majalah <em>Melati</em> menjadi salah satu sarana komunikasi antarkader.</p>
            <figure class="history-reference-image">
              <img src="<?=e(base_url('assets/images/history-1951.svg'))?>" alt="Ilustrasi majalah Melati sebagai media komunikasi kader">
              <figcaption>Ilustrasi media cetak; bukan sampul arsip majalah Melati.</figcaption>
            </figure>
            <div class="history-reading">
              <a href="https://doi.org/10.19109/tanjak.v4i1.22010" target="_blank" rel="noopener"><i class="bi bi-journal-bookmark"></i> Damayanti (2024), “Peran Organisasi Fatayat NU dalam Penyebaran Islam di Indonesia,” Tanjak 4(1).</a>
              <a href="https://jabar.nu.or.id/sejarah/sejarah-fatayat-nu-SjUDc" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> Sumber sejarah: NU Online Jabar</a>
            </div>
          </div>
        </div>
      </article>
      <article class="history-item" data-aos="fade-right" tabindex="0">
        <div class="history-marker"><span>1979</span></div>
        <div class="history-card">
          <span class="history-label">Regenerasi Kepemimpinan</span>
          <h3>Penguatan Kader Muda</h3>
          <p>Kongres di Semarang menghasilkan kepengurusan baru dari kader-kader muda. Pendaftaran ulang anggota dan konsolidasi cabang juga berhasil memperluas jejaring Fatayat NU di seluruh Indonesia.</p>
        </div>
        <div class="history-extra">
          <div class="history-extra-content">
            <span class="history-extra-kicker"><i class="bi bi-journal-text"></i> Bacaan lanjutan</span>
            <p>Upaya registrasi dan konsolidasi setelah kongres memperkuat jaringan organisasi; sumber sejarah mencatat perkembangan hingga sekitar 300 cabang dan 69.996 anggota.</p>
            <figure class="history-reference-image">
              <img src="<?=e(base_url('assets/images/history-1979.svg'))?>" alt="Ilustrasi forum kongres dan kader organisasi">
              <figcaption>Ilustrasi kongres organisasi, bukan foto arsip Semarang 1979.</figcaption>
            </figure>
            <div class="history-reading">
              <a href="https://jurnalmiqotojs.uinsu.ac.id/index.php/jurnalmiqot/article/view/260" target="_blank" rel="noopener"><i class="bi bi-journal-bookmark"></i> Hamidah (2016), studi sosial-historis Fatayat-Muslimat NU 1938–2013, MIQOT 40(1).</a>
              <a href="https://jabar.nu.or.id/sejarah/sejarah-fatayat-nu-SjUDc" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> Sumber sejarah: NU Online Jabar</a>
            </div>
          </div>
        </div>
      </article>
      <article class="history-item history-item-right" data-aos="fade-left" tabindex="0">
        <div class="history-marker"><span>Kini</span></div>
        <div class="history-card">
          <span class="history-label">Terus Berkarya</span>
          <h3>Berdaya untuk Umat dan Bangsa</h3>
          <p>Semangat pengkaderan, pemberdayaan perempuan, ekonomi, kesehatan, sosial, pendidikan, dan advokasi terus dikembangkan oleh Fatayat NU pada tingkat kabupaten, provinsi, dan nasional.</p>
        </div>
        <div class="history-extra">
          <div class="history-extra-content">
            <span class="history-extra-kicker"><i class="bi bi-journal-text"></i> Bacaan lanjutan</span>
            <p>Perjalanan panjang Fatayat NU menunjukkan kesinambungan pengkaderan dan pengabdian perempuan muda di berbagai wilayah Indonesia.</p>
            <figure class="history-reference-image">
              <img src="<?=e(base_url('assets/images/history-current.svg'))?>" alt="Ilustrasi kader perempuan bekerja sama untuk pemberdayaan">
              <figcaption>Ilustrasi pemberdayaan kader masa kini, bukan dokumentasi kegiatan tertentu.</figcaption>
            </figure>
            <div class="history-reading">
              <a href="https://doi.org/10.17509/ijace.v5i2.67736" target="_blank" rel="noopener"><i class="bi bi-journal-bookmark"></i> Qur’ani, Indrianti &amp; Ariefianto (2024), studi pemberdayaan perempuan melalui peran Fatayat NU di Jember.</a>
              <a href="https://jabar.nu.or.id/sejarah/sejarah-fatayat-nu-SjUDc" target="_blank" rel="noopener"><i class="bi bi-link-45deg"></i> Baca sejarah Fatayat NU di NU Online Jabar</a>
            </div>
          </div>
        </div>
      </article>
    </div>
    <p class="history-source">Ringkasan disusun berdasarkan <a href="https://jabar.nu.or.id/sejarah/sejarah-fatayat-nu-SjUDc" target="_blank" rel="noopener">Sejarah Fatayat NU</a>, NU Jawa Barat.</p>
  </div>
</section>
<section class="section section-soft" id="visi-misi"><div class="container"><div class="row g-4"><div class="col-md-6"><div class="content-box h-100"><div class="section-kicker">Visi</div><h2 class="h4 fw-bold">Terwujudnya perempuan muda NU yang berilmu, berakhlak, mandiri, dan berdaya bagi umat serta bangsa.</h2></div></div><div class="col-md-6"><div class="content-box h-100"><div class="section-kicker">Misi</div><ul class="mb-0 ps-3"><li class="mb-2">Menguatkan pengkaderan dan kepemimpinan perempuan muda.</li><li class="mb-2">Mengembangkan pendidikan, ekonomi, sosial, dan kesehatan kader.</li><li class="mb-2">Memperkuat advokasi serta kerja sama kemasyarakatan.</li><li>Menjaga identitas ke-NU-an dan kemaslahatan masyarakat.</li></ul></div></div></div></div></section>
<section class="section"><div class="container"><div class="text-center mb-5"><div class="section-kicker">Struktur Kepengurusan</div><h2 class="section-title">Pengurus Organisasi</h2></div><div class="row g-4"><?php foreach($pengurus as $person):?><div class="col-6 col-lg-3"><div class="program-card text-center px-3"><div class="portrait mb-3" style="height:220px;font-size:70px"><?php if(local_asset_exists((string)($person['foto']??''))):?><img src="<?=e(base_url($person['foto']))?>" alt="Foto <?=e($person['nama'])?>" loading="lazy" style="width:100%;height:100%;object-fit:cover;border-radius:12px"><?php else:?><i class="bi bi-person"></i><span class="d-block fs-6">Foto belum tersedia</span><?php endif;?></div><h3 class="h6"><?=e($person['nama'])?></h3><p class="mb-1"><?=e($person['jabatan'])?></p><small class="text-success"><?=e($person['bidang'])?></small></div></div><?php endforeach;if(!$pengurus):?><div class="col-12"><div class="content-box empty-state"><i class="bi bi-person-badge" aria-hidden="true"></i><h3>Data pengurus belum tersedia</h3><p>TODO: isi data pengurus resmi melalui dashboard administrator.</p></div></div><?php endif;?></div></div></section>
<section class="section section-soft"><div class="container"><div class="text-center mb-5"><div class="section-kicker">Dokumentasi</div><h2 class="section-title">Kegiatan Organisasi</h2></div><?php if($galeri):?><div class="gallery-grid"><?php foreach($galeri as $foto):?><figure class="gallery-item"><img src="<?=e(base_url($foto['foto']))?>" alt="<?=e($foto['judul'])?>" width="640" height="480" loading="lazy"><figcaption><?=e($foto['judul'])?></figcaption></figure><?php endforeach;?></div><?php else:?><div class="content-box empty-state"><i class="bi bi-images" aria-hidden="true"></i><h3>Dokumentasi belum tersedia</h3><p>TODO: unggah foto kegiatan resmi dengan izin publikasi.</p></div><?php endif;?></div></section></main>
<?php require __DIR__.'/includes/footer.php'; ?>
