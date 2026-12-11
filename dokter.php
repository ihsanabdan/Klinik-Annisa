<?php
$tabel = 'dokter'; $judul = 'Dokter';
$kolom = ['kode_dokter'=>'Kode Dokter', 'nama'=>'Nama Dokter', 'spesialis'=>'Spesialis', 'tarif'=>'Tarif'];
include "koneksi.php";

$pk = array_key_first($kolom);
$file = "$tabel.php";
$angka = ['tarif', 'harga'];
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            q("DELETE FROM $tabel WHERE $pk = ?", [$_POST['hapus']]);
        } else {
            $data = [];
            foreach ($kolom as $k => $label) $data[] = trim($_POST[$k]);
            if ($_POST['lama'] !== '') {   // ubah data
                $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($kolom)));
                q("UPDATE $tabel SET $set WHERE $pk = ?", [...$data, $_POST['lama']]);
            } else {                       // tambah data
                $tanya = implode(',', array_fill(0, count($data), '?'));
                q("INSERT INTO $tabel (" . implode(',', array_keys($kolom)) . ") VALUES ($tanya)", $data);
            }
        }
        header("Location: $file");
        exit;
    } catch (mysqli_sql_exception $ex) {
        $pesan = isset($_POST['hapus'])
            ? 'Data tidak bisa dihapus karena sudah dipakai di kwitansi.'
            : 'Gagal menyimpan. Pastikan kode belum dipakai dan kode yang sudah ada di kwitansi tidak diubah.';
    }
}

$edit = rows("SELECT * FROM $tabel WHERE $pk = ?", [$_GET['edit'] ?? ''])[0] ?? [];
$cari = $_GET['cari'] ?? '';
$data = rows("SELECT * FROM $tabel WHERE CONCAT_WS(' ', " . implode(',', array_keys($kolom)) . ") LIKE ? ORDER BY $pk", ["%$cari%"]);
atas($judul);
?>
<h1>Data <?= $judul ?></h1>
<?php if ($pesan): ?><p class="msg"><?= $pesan ?></p><?php endif ?>

<form method="post" class="panel grid noprint">
  <?= token() ?>
  <input type="hidden" name="lama" value="<?= e($edit[$pk] ?? '') ?>">
  <?php foreach ($kolom as $k => $label): ?>
    <label><?= $label ?>
      <input name="<?= $k ?>" type="<?= in_array($k, $angka) ? 'number' : 'text' ?>" min="0" value="<?= e($edit[$k] ?? '') ?>" required>
    </label>
  <?php endforeach ?>
  <div>
    <button class="btn"><?= $edit ? 'Simpan perubahan' : 'Tambah data' ?></button>
    <?php if ($edit): ?><a class="btn alt" href="<?= $file ?>">Batal</a><?php endif ?>
  </div>
</form>

<div class="panel">
  <form class="bar noprint">
    <input name="cari" placeholder="Cari data..." value="<?= e($cari) ?>">
    <button class="btn">Cari</button>
    <a class="btn alt" href="<?= $file ?>">Reset</a>
    <button type="button" class="btn alt" onclick="print()">Cetak data</button>
  </form>
  <table>
    <tr><?php foreach ($kolom as $label): ?><th><?= $label ?></th><?php endforeach ?><th class="noprint">Aksi</th></tr>
    <?php foreach ($data as $d): ?>
    <tr>
      <?php foreach ($kolom as $k => $label): ?><td><?= in_array($k, $angka) ? rp($d[$k]) : e($d[$k]) ?></td><?php endforeach ?>
      <td class="noprint">
        <a class="btn alt" href="?edit=<?= urlencode($d[$pk]) ?>">Ubah</a>
        <form method="post" onsubmit="return confirm('Hapus data ini?')">
          <?= token() ?>
          <button class="btn del" name="hapus" value="<?= e($d[$pk]) ?>">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endforeach ?>
    <?php if (!$data): ?><tr><td colspan="9">Data tidak ditemukan.</td></tr><?php endif ?>
  </table>
</div>
<?php bawah();