<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
  $user = trim($_POST['username']);
  $pass_input = $_POST['password'];

 
  if ($stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ? LIMIT 1")) {
    mysqli_stmt_bind_param($stmt, "s", $user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
      $dbPass = isset($row['password']) ? $row['password'] : '';
      $role = isset($row['role']) ? $row['role'] : 'user';
      $authenticated = false;

   
      if (function_exists('password_verify') && password_verify($pass_input, $dbPass)) {
        $authenticated = true;
      }

   
      if (!$authenticated && md5($pass_input) === $dbPass) {
        $authenticated = true;
      }

     
      if (!$authenticated && $pass_input === $dbPass) {
        $authenticated = true;
      }

      if ($authenticated) {
        session_regenerate_id(true);
        $_SESSION['login'] = $user;
        $_SESSION['role'] = $role;
        // Redirect based on role
        if (strtolower($role) === 'admin') {
          header("Location: admin.php");
        } else {
          header("Location: pembeli.php");
        }
        exit;
      } else {
        echo "<script>alert('Username atau password salah');</script>";
      }
    } else {
      echo "<script>alert('Username atau password salah');</script>";
    }

    mysqli_stmt_close($stmt);
  } else {
  
    echo "<script>alert('Query gagal: " . mysqli_error($koneksi) . "');</script>";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login Inventaris</title>
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="login-box">
  <h2>Login</h2>
  <form method="post">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="login">Masuk</button>
    <a class="switch-btn" href="register.php">Belum punya akun? Daftar</a>
  </form>
</div>
</body>
</html>
