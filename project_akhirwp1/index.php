<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>HTS COFFEE - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="navbar">
        <a href="index.php" class="logo">kopi<br>Maulana</a>
        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="order.php">Order</a>
            <a href="proses_pesanan.php">Riwayat</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="story-container">
        <div class="story-image">
            <img src="image/image.png" alt="Coffee Image">
        </div> 
        <div class="story-content">
            <h1>Selamat Datang</h1>
            <p>Hallo, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>. Selamat datang di coffeshop HTS. Nikmati varian rasa kopi terbaik buatan kami.</p>
            <a href="order.php" class="btn-order">Pesan Sekarang</a>
        </div>
    </div>

</body>
</html>