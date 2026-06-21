<?php
session_start();
if (isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTS COFFEE</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="navbar">
        <a href="index.php" class="logo">kopi<br>Maulana</a>

        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="about.php">Aboutr</a>
            <a href="order.php">Order</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="story-container">
        <div class="story-image">
            <img src="assets/image">
    </div>

    <div class="story-content">
        <h1>Isi ini</h1>
        <p>Hallo, <?= echo htmlspecialchars($_SESSION['nama_lengkap']); ?>. Selamat datang di coffeshop HTS.</p>
        <p>Kami menggunakan</p>
        <a href="order.php" class="btn-order">Pesan Sekarang</a>
    </div>
</div>


</body>
</html>