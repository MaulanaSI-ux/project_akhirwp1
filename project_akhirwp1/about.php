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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - HTS COFFEE</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="navbar">
        <a href="index.php" class="logo">kopi<br>Maulana</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.php" class="active">About</a> 
            <a href="order.php">Order</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <section class="about-hero">
        <div class="about-hero-text">
            <span class="eyebrow">Tentang Kami</span>
            <h1>CoffeShop</h1>
            <p class="tagline">Hangat. Tenang. Selalu Spesial.</p>
            <p class="desc">
                CoffeShop hadir untuk menemani setiap momenmu dengan secangkir kopi berkualitas.
            </p>
        </div>
    </section>
</body>
</html>