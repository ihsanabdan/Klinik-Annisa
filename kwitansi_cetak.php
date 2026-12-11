<?php
include "koneksi.php";
$no = $_GET['no'] ?? '';
$k = rows("SELECT k.*, p.nama pasien, p.alamat, p.telp, d.nama dokter, d.spesialis
  FROM kwitansi k JOIN pasien p USING (no_pasien) JOIN dokter d USING (kode_dokter)
  WHERE no_kwitansi = ?", [$no])[0] ?? null;
if (!$k) die('Kwitansi tidak ditemukan.');
$detail = rows("SELECT d.*, o.nama FROM detail_kwitansi d JOIN obat o USING (kode_obat) WHERE no_kwitansi = ?", [$no]);
$totalObat = 0;
atas('Kwitansi ' . $no);
?>
<div class="panel nota">
  <b>Klinik Annisa</b><br>Jl. Percetakan Negara No. 2<br>Jakarta
  <h2>Kwitansi Pembayaran</h2>
  <div class="grid">
    <p>No Kwitansi: <?= e($k['no_kwitansi']) ?><br>No Pasien: <?= e($k['no_pasien']) ?><br>Nama Pasien: <?= e($k['pasien']) ?><br>Alamat: <?= e($k['alamat']) ?><br>Telp: <?= e($k['telp']) ?></p>
    <p>Tanggal: <?= date('d/m/Y', strtotime($k['tanggal'])) ?><br>Kode Dokter: <?= e($k['kode_dokter']) ?><br>Nama Dokter: <?= e($k['dokter']) ?><br>Spesialis: <?= e($k['spesialis']) ?><br>Tarif: <?= rp($k['tarif']) ?></p>
  </div>
  <p style="margin-top:16px"><b>Rincian obat</b></p>
  <table>
    <tr><th>Kode</th><th>Nama Obat</th><th>Harga</th><th>Qty</th><th>Jumlah</th></tr>
    <?php foreach ($detail as $d): $j = $d['harga'] * $d['qty']; $totalObat += $j; ?>
    <tr><td><?= e($d['kode_obat']) ?></td><td><?= e($d['nama']) ?></td><td><?= rp($d['harga']) ?></td><td><?= $d['qty'] ?></td><td><?= rp($j) ?></td></tr>
    <?php endforeach ?>
  </table>
  <p class="total"><span>Total obat</span><span><?= rp($totalObat) ?></span></p>
  <p class="total besar"><span>Total bayar</span><span><?= rp($totalObat + $k['tarif']) ?></span></p>
</div>
<p class="bar noprint" style="justify-content:center">
  <button class="btn" onclick="print()">Cetak kwitansi</button>
  <a class="btn alt" href="kwitansi.php">Kembali</a>
</p>
<?php bawah();