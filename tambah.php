<?php
session_start();
include 'koneksi.php';

// Only admin can access
if (!isset($_SESSION['login']) || !isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
  header('Location: login.php');
  exit;
}

$error = '';
if (isset($_POST['simpan'])) {
  $no_inv = trim($_POST['no_inventaris'] ?? '');
  $nama = trim($_POST['nama_barang'] ?? '');
  $jenis = trim($_POST['jenis_barang'] ?? '');
  $jumlah = intval($_POST['jumlah'] ?? 0);
  $kondisi = trim($_POST['kondisi'] ?? '');
  $lokasi = trim($_POST['lokasi_penyimpanan'] ?? '');

  if ($nama === '' || $jumlah <= 0 || $kondisi === '' ) {
    $error = 'Semua field wajib diisi dan jumlah harus > 0';
  } else {
    if ($stmt = mysqli_prepare($koneksi, "INSERT INTO barang (no_inventaris, nama_barang, jenis_barang, jumlah, kondisi, lokasi_penyimpanan) VALUES (?, ?, ?, ?, ?, ?)")) {
      mysqli_stmt_bind_param($stmt, 'sssiss', $no_inv, $nama, $jenis, $jumlah, $kondisi, $lokasi);
      if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: index.php");
        exit;
      } else {
        $error = 'Gagal menyimpan data';
      }
    } else {
      $error = 'Gagal menyiapkan query';
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Barang</title>
  <link rel="stylesheet" href="css/tambah.css">
</head>
<body>
  <h2>Tambah Barang</h2>
  <?php if ($error): ?><div style="color:#b91c1c;margin-bottom:12px"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <label>No Inventaris</label>
    <input type="text" name="no_inventaris" value="<?= htmlspecialchars($_POST['no_inventaris'] ?? '') ?>"><br>
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required value="<?= htmlspecialchars($_POST['nama_barang'] ?? '') ?>"><br>
    <label>Jenis Barang</label>
    <input type="text" name="jenis_barang" value="<?= htmlspecialchars($_POST['jenis_barang'] ?? '') ?>"><br>
    <label>Jumlah</label>
    <input type="number" name="jumlah" required value="<?= htmlspecialchars($_POST['jumlah'] ?? '') ?>"><br>
    <label>Kondisi</label>
    <input type="text" name="kondisi" required value="<?= htmlspecialchars($_POST['kondisi'] ?? '') ?>"><br>
    <label>Lokasi Penyimpanan</label>
    <input type="text" name="lokasi_penyimpanan" value="<?= htmlspecialchars($_POST['lokasi_penyimpanan'] ?? '') ?>"><br>
    <button name="simpan">Simpan</button>
  </form>
  <p><a href="index.php">Kembali ke daftar</a></p>
</body>
</html>
