<?php
session_start();
include 'koneksi.php';

// Only admin
if (!isset($_SESSION['login']) || !isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
  header('Location: login.php');
  exit;
}

$id = intval($_GET['id'] ?? 0);
$q = mysqli_query($koneksi, "SELECT * FROM barang WHERE id=$id");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
  $no_inv = trim($_POST['no_inventaris'] ?? '');
  $nama = trim($_POST['nama_barang'] ?? '');
  $jenis = trim($_POST['jenis_barang'] ?? '');
  $jumlah = intval($_POST['jumlah'] ?? 0);
  $kondisi = trim($_POST['kondisi'] ?? '');
  $lokasi = trim($_POST['lokasi_penyimpanan'] ?? '');

  if ($stmt = mysqli_prepare($koneksi, "UPDATE barang SET no_inventaris = ?, nama_barang = ?, jenis_barang = ?, jumlah = ?, kondisi = ?, lokasi_penyimpanan = ? WHERE id = ?")) {
    mysqli_stmt_bind_param($stmt, 'sssissi', $no_inv, $nama, $jenis, $jumlah, $kondisi, $lokasi, $id);
    if (mysqli_stmt_execute($stmt)) {
      mysqli_stmt_close($stmt);
      header("Location: index.php");
      exit;
    }
    mysqli_stmt_close($stmt);
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Barang</title>
  <link rel="stylesheet" href="css/edit.css">
</head>
<body>
  <h2>Edit Barang</h2>
  <form method="post">
    <label>No Inventaris</label>
    <input type="text" name="no_inventaris" value="<?= htmlspecialchars($data['no_inventaris'] ?? '') ?>"><br>
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang'] ?? '') ?>" required><br>
    <label>Jenis Barang</label>
    <input type="text" name="jenis_barang" value="<?= htmlspecialchars($data['jenis_barang'] ?? '') ?>"><br>
    <label>Jumlah</label>
    <input type="number" name="jumlah" value="<?= htmlspecialchars($data['jumlah'] ?? '') ?>" required><br>
    <label>Kondisi</label>
    <input type="text" name="kondisi" value="<?= htmlspecialchars($data['kondisi'] ?? '') ?>" required><br>
    <label>Lokasi Penyimpanan</label>
    <input type="text" name="lokasi_penyimpanan" value="<?= htmlspecialchars($data['lokasi_penyimpanan'] ?? '') ?>"><br>
    <button name="update">Simpan</button>
  </form>
</body>
</html>
