<?php
require 'koneksi.php';
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($username === '' || $password === '' || $password2 === '') {
        $error = 'Semua field wajib diisi!';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'Username sudah terdaftar!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = mysqli_prepare($koneksi, "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt2, 'ss', $username, $hash);
            if (mysqli_stmt_execute($stmt2)) {
                $success = 'Registrasi berhasil! Silakan <a href=\'login.php\'>login</a>.';
            } else {
                $error = 'Gagal mendaftar. Coba lagi.';
            }
            mysqli_stmt_close($stmt2);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
<div class="register-box">
    <h2>Register Akun</h2>
    <?php if ($error): ?><div class="msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="msg success"><?= $success ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" required autofocus value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required>
        <label for="password2">Konfirmasi Password</label>
        <input type="password" name="password2" id="password2" required>
        <button type="submit">Daftar</button>
    </form>
    <a class="switch-btn" href="login.php">Sudah punya akun? Login</a>
</div>
</body>
</html>
