<?php
include "koneksi.php";
atas('Beranda');
?>
<section class="hero">
  <span class="hero-tag">Layanan Kesehatan Keluarga</span>
  <h1>Sehat lagi,<br>senyum lagi.</h1>
  <p>Periksakan diri Anda dan keluarga di Klinik Annisa, Jl. Percetakan Negara No. 2, Jakarta.</p>
  <a class="btn kuning" href="#dokter">Lihat dokter kami <span class="btn-arrow" aria-hidden="true">↗</span></a>
  <svg viewBox="0 0 600 80" aria-hidden="true">
    <path pathLength="1" d="M0 40H190l18-24 22 52 24-68 22 56 16-16H600"/>
  </svg>
</section>

<div class="section-head">
  <h2 id="dokter">Dokter kami</h2>
  <a class="section-link" href="dokter.php">Kelola Dokter</a>
</div>
<div class="grid dokter-list">
<?php foreach (rows("SELECT * FROM dokter ORDER BY nama") as $d): ?>
  <article class="panel">
    <div class="doc-top">
      <span class="doc-avatar" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg>
      </span>
      <div>
        <h3><?= e($d['nama']) ?></h3>
        <p>Spesialis <?= e($d['spesialis']) ?></p>
      </div>
    </div>
    <div class="doc-foot">
      <strong><?= rp($d['tarif']) ?></strong>
      <span class="arrow-chip" aria-hidden="true">↗</span>
    </div>
  </article>
<?php endforeach ?>
</div>

<div class="section-head">
  <h2>Ringkasan klinik</h2>
</div>
<div class="grid stat-grid">
<?php
$statIcons = [
  'pasien'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
  'dokter'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg>',
  'obat'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>',
  'kwitansi' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>',
];
foreach (['pasien'=>'Pasien terdaftar','dokter'=>'Dokter','obat'=>'Jenis obat','kwitansi'=>'Kwitansi'] as $t => $n): ?>
  <a class="panel stat" href="<?= $t ?>.php">
    <div class="stat-top">
      <span class="stat-icon" aria-hidden="true"><?= $statIcons[$t] ?></span>
      <span class="arrow-chip" aria-hidden="true">↗</span>
    </div>
    <strong><?= rows("SELECT COUNT(*) j FROM $t")[0]['j'] ?></strong>
    <span><?= $n ?></span>
  </a>
<?php endforeach ?>
</div>
<?php bawah();