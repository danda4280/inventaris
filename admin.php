<?php
session_start();
if (!isset($_SESSION['login']) || !isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="css/login.css">
  <style>
    .dash{max-width:900px;margin:40px auto;padding:20px;background:#fff;border-radius:10px;box-shadow:0 6px 24px rgba(0,0,0,0.08)}
    .dash h1{color:#1e88e5}
  </style>
</head>
<body>
  <div class="dash">
    <h1>Admin Dashboard</h1>
    <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['login']) ?></strong> — Anda masuk sebagai <strong>Admin</strong>.</p>
    <p>
      <a href="index.php">Lihat Inventaris</a> | 
      <a href="tambah.php">Tambah Barang</a> | 
      <a href="logout.php">Logout</a>
    </p>
  </div>
</body>
</html>
