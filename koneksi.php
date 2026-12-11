<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_klinik_annisa";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = mysqli_connect($host, $user, $pass);

    // ===== Buat database otomatis jika belum ada =====
    if (mysqli_num_rows(mysqli_query($koneksi, "SHOW DATABASES LIKE '$db'")) === 0) {
        mysqli_multi_query($koneksi, <<<SQL
CREATE DATABASE $db;
USE $db;
CREATE TABLE pasien (no_pasien CHAR(10) PRIMARY KEY, nama CHAR(100) NOT NULL, alamat CHAR(200), telp CHAR(20));
CREATE TABLE dokter (kode_dokter CHAR(10) PRIMARY KEY, nama CHAR(100) NOT NULL, spesialis CHAR(50), tarif INT NOT NULL);
CREATE TABLE obat (kode_obat CHAR(10) PRIMARY KEY, nama CHAR(100) NOT NULL, harga INT NOT NULL);
CREATE TABLE kwitansi (
  no_kwitansi CHAR(10) PRIMARY KEY, tanggal DATE NOT NULL,
  no_pasien CHAR(10) NOT NULL, kode_dokter CHAR(10) NOT NULL, tarif INT NOT NULL,
  FOREIGN KEY (no_pasien) REFERENCES pasien(no_pasien),
  FOREIGN KEY (kode_dokter) REFERENCES dokter(kode_dokter));
CREATE TABLE detail_kwitansi (
  no_kwitansi CHAR(10), kode_obat CHAR(10), harga INT NOT NULL, qty INT NOT NULL,
  PRIMARY KEY (no_kwitansi, kode_obat),
  FOREIGN KEY (no_kwitansi) REFERENCES kwitansi(no_kwitansi) ON DELETE CASCADE,
  FOREIGN KEY (kode_obat) REFERENCES obat(kode_obat));
INSERT INTO pasien VALUES ('P2','Hanifah','Rawasari','4248951');
INSERT INTO dokter VALUES ('D2','dr. Dewi','Anak',60000);
INSERT INTO obat VALUES ('B08','Bisolvon',25000), ('B05','Amoxilin',2000);
INSERT INTO kwitansi VALUES ('K1','2009-02-02','P2','D2',60000);
INSERT INTO detail_kwitansi VALUES ('K1','B08',25000,1), ('K1','B05',2000,10);
SQL);
        while (mysqli_next_result($koneksi)) {}
    }
    mysqli_select_db($koneksi, $db);
} catch (mysqli_sql_exception $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
    die("Sesi tidak valid, muat ulang halaman.");
}

// Query aman (prepared statement)
function q($sql, $p = []) {
    global $koneksi;
    $st = mysqli_prepare($koneksi, $sql);
    if ($p) mysqli_stmt_bind_param($st, str_repeat('s', count($p)), ...$p);
    mysqli_stmt_execute($st);
    return mysqli_stmt_get_result($st);
}
function rows($sql, $p = []) { return mysqli_fetch_all(q($sql, $p), MYSQLI_ASSOC); }
function e($s) { return htmlspecialchars((string) $s); }
function rp($n) { return 'Rp ' . number_format((int) $n, 0, ',', '.'); }
function token() { return '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">'; }

// ===== Tampilan: header dan footer =====
function atas($judul) {
    $menu = ['index'=>'Beranda','pasien'=>'Pasien','dokter'=>'Dokter','obat'=>'Obat','kwitansi'=>'Kwitansi'];
    $aktif = basename($_SERVER['PHP_SELF'], '.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> | Klinik Annisa</title>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php
$icons = [
    'index'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1z"/></svg>',
    'pasien'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    'dokter'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6 6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/><path d="M8 15v1a6 6 0 0 0 6 6 6 6 0 0 0 6-6v-4"/><circle cx="20" cy="10" r="2"/></svg>',
    'obat'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg>',
    'kwitansi' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>',
];
?>
<header>
  <div class="header-inner">
    <a class="logo" href="index.php">
      <b>+</b>
      <span class="logo-text">
        <strong>Klinik Annisa</strong>
        <small>Jl. Percetakan Negara No. 2</small>
      </span>
    </a>
    <nav><?php foreach ($menu as $f => $n): ?>
      <a href="<?= $f ?>.php" class="<?= $f === $aktif ? 'aktif' : '' ?>"><?= $icons[$f] ?><span><?= $n ?></span></a>
    <?php endforeach ?></nav>
    <span class="header-bell" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
    </span>
  </div>
</header>
<main>
<?php }
function bawah() { echo '</main><script src="assets/script.js"></script></body></html>'; }