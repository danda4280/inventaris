<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
}
include 'koneksi.php';
$barang = mysqli_query($koneksi, "SELECT * FROM barang");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Inventaris Sekolah</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
  <h1>Inventaris Sekolah</h1>
  <?php if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
    <a href="tambah.php">Tambah Barang</a>
  <?php endif; ?>
  <a href="logout.php">Logout</a>
  <table border="1" cellpadding="8">
    <tr>
      <th>No</th>
      <th>No Inventaris</th>
      <th>Nama Barang</th>
      <th>Jenis Barang</th>
      <th>Jumlah</th>
      <th>Kondisi</th>
      <th>Lokasi Penyimpanan</th>
      <th>Aksi</th>
    </tr>
    <?php $no=1; while($b=mysqli_fetch_assoc($barang)): ?>
    <tr>
      <td><?= $no++ ?></td>
      <td><?= htmlspecialchars($b['no_inventaris'] ?? $b['no'] ?? '-') ?></td>
      <td><?= htmlspecialchars($b['nama_barang'] ?? '-') ?></td>
      <td><?= htmlspecialchars($b['jenis_barang'] ?? $b['jenis'] ?? '-') ?></td>
      <td><?= htmlspecialchars($b['jumlah'] ?? '-') ?></td>
      <td><?= htmlspecialchars($b['kondisi'] ?? '-') ?></td>
      <td><?= htmlspecialchars($b['lokasi_penyimpanan'] ?? $b['lokasi'] ?? '-') ?></td>
      <td>
        <?php if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): ?>
          <a href="edit.php?id=<?= $b['id'] ?>">Edit</a> | 
          <a href="hapus.php?id=<?= $b['id'] ?>" onclick="return confirm('Hapus barang ini?')">Hapus</a>
        <?php else: ?>
          <span class="muted">-</span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endwhile; ?>
  
</table>
</body>
</html>
