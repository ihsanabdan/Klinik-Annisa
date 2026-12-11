<?php
include "koneksi.php";
$pesan = '';
if (isset($_POST['hapus'])) {
    q("DELETE FROM kwitansi WHERE no_kwitansi = ?", [$_POST['hapus']]);
    header("Location: kwitansi.php");
    exit;
}
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        mysqli_begin_transaction($koneksi);
        $no = trim($_POST['no']);
        $dok = rows("SELECT tarif FROM dokter WHERE kode_dokter = ?", [$_POST['dokter']])[0];
        q("INSERT INTO kwitansi VALUES (?,?,?,?,?)", [$no, $_POST['tanggal'], $_POST['pasien'], $_POST['dokter'], $dok['tarif']]);
        $beli = [];   // obat yang sama digabung
        foreach ($_POST['obat'] as $i => $kode) {
            $qty = (int) $_POST['qty'][$i];
            if ($kode !== '' && $qty > 0) $beli[$kode] = ($beli[$kode] ?? 0) + $qty;
        }
        foreach ($beli as $kode => $qty) {
            q("INSERT INTO detail_kwitansi SELECT ?, kode_obat, harga, ? FROM obat WHERE kode_obat = ?", [$no, $qty, $kode]);
        }
        mysqli_commit($koneksi);
        header("Location: kwitansi_cetak.php?no=" . urlencode($no));
        exit;
    } catch (mysqli_sql_exception $ex) {
        mysqli_rollback($koneksi);
        $pesan = 'Gagal menyimpan. Pastikan nomor kwitansi belum dipakai.';
    }
}
$cari = $_GET['cari'] ?? '';
$data = rows("SELECT k.no_kwitansi, k.tanggal, p.nama,
    k.tarif + COALESCE(SUM(d.harga * d.qty), 0) total
  FROM kwitansi k JOIN pasien p USING (no_pasien)
  LEFT JOIN detail_kwitansi d USING (no_kwitansi)
  WHERE CONCAT_WS(' ', k.no_kwitansi, p.nama) LIKE ?
  GROUP BY k.no_kwitansi, k.tanggal, p.nama, k.tarif ORDER BY k.tanggal DESC", ["%$cari%"]);
$obat = rows("SELECT * FROM obat ORDER BY nama");
$urut = rows("SELECT COALESCE(MAX(CAST(SUBSTRING(no_kwitansi,2) AS UNSIGNED)),0)+1 n FROM kwitansi")[0]['n'];
atas('Kwitansi');
?>
<h1>Kwitansi Baru</h1>
<?php if ($pesan): ?><p class="msg"><?= $pesan ?></p><?php endif ?>
<form method="post" class="panel">
  <?= token() ?>
  <div class="grid">
    <label>No Kwitansi<input name="no" value="K<?= $urut ?>" required></label>
    <label>Tanggal<input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required></label>
    <label>Pasien<select name="pasien" required><option value="">Pilih pasien</option>
      <?php foreach (rows("SELECT * FROM pasien ORDER BY nama") as $p): ?>
      <option value="<?= e($p['no_pasien']) ?>"><?= e($p['no_pasien'].' - '.$p['nama']) ?></option>
      <?php endforeach ?></select></label>
    <label>Dokter<select name="dokter" id="dokter" required onchange="hitung()"><option value="">Pilih dokter</option>
      <?php foreach (rows("SELECT * FROM dokter ORDER BY nama") as $d): ?>
      <option value="<?= e($d['kode_dokter']) ?>" data-harga="<?= $d['tarif'] ?>"><?= e($d['nama'].' ('.$d['spesialis'].') '.rp($d['tarif'])) ?></option>
      <?php endforeach ?></select></label>
  </div>
  <h3 style="margin:20px 0 8px">Rincian obat</h3>
  <div id="daftar">
    <div class="grid item">
      <label>Obat<select name="obat[]" onchange="hitung()"><option value="">Tanpa obat</option>
        <?php foreach ($obat as $o): ?>
        <option value="<?= e($o['kode_obat']) ?>" data-harga="<?= $o['harga'] ?>"><?= e($o['nama'].' '.rp($o['harga'])) ?></option>
        <?php endforeach ?></select></label>
      <label>Qty<input type="number" name="qty[]" min="1" value="1" oninput="hitung()"></label>
      <label>Jumlah<input class="jumlah" readonly></label>
    </div>
  </div>
  <p class="bar" style="margin-top:12px"><button type="button" class="btn alt" onclick="tambah()">Tambah obat</button></p>
  <p class="total besar"><span>Total bayar</span><span id="total">Rp 0</span></p>
  <button class="btn">Simpan kwitansi</button>
</form>

<h1>Data Kwitansi</h1>
<div class="panel">
  <form class="bar noprint">
    <input name="cari" placeholder="Cari no kwitansi atau pasien" value="<?= e($cari) ?>">
    <button class="btn">Cari</button>
  </form>
  <table>
    <tr><th>No</th><th>Tanggal</th><th>Pasien</th><th>Total bayar</th><th>Aksi</th></tr>
    <?php foreach ($data as $d): ?>
    <tr>
      <td><?= e($d['no_kwitansi']) ?></td>
      <td><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>
      <td><?= e($d['nama']) ?></td>
      <td><?= rp($d['total']) ?></td>
      <td>
        <a class="btn alt" href="kwitansi_cetak.php?no=<?= urlencode($d['no_kwitansi']) ?>">Lihat</a>
        <form method="post" onsubmit="return confirm('Hapus kwitansi ini?')">
          <?= token() ?>
          <button class="btn del" name="hapus" value="<?= e($d['no_kwitansi']) ?>">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach ?>
  </table>
</div>
<?php bawah();