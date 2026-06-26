<?php
include 'config/koneksi.php';

if (isset($_POST['register'])) {
    $nama = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password_acak = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query_register = "INSERT INTO users (nama_lengkap, username, password) VALUES ('$nama', '$username', '$password_acak')";

    if (mysqli_query($koneksi, $query_register)) {
        echo "<script>alert('Akun berhasil dibuat! Silahkan login.'); window.location='login.php'; </script>";
    } else {
        echo "<script>alert('Gagal! Username mungkin sudah dipakai.'); </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register HTS COFFEE</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Daftar Akun</h2>
        <form method="POST">
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="register" class="btn-black">Register</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px;">Punya Akun? <a href="login.php" style="color: #000; font-weight: 600;">Login di sini</a></p>
    </div>
</body>
</html>