<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$menu = mysqli_query($koneksi, "SELECT * FROM menu_kopi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Order Kopi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="navbar">
        <a href="index.php" class="logo">kopi<br>Maulana</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="order.php" class="active">Order</a>
            <a href="proses_pesanan.php">Riwayat</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="auth-container">
        <h2>Form Order Kopi</h2>
        <form method="POST" action="proses_pesanan.php">
            <select name="id_kopi" required>
                <option value="">-- Pilih Menu Kopi --</option>
                <?php while ($row = mysqli_fetch_assoc($menu)) { ?>
                    <option value="<?php echo $row['id_kopi']; ?>">
                        <?php echo $row['nama_kopi']; ?> - Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?>
                    </option>
                <?php } ?>
            </select>
            <input type="number" name="jumlah_pesan" placeholder="Jumlah Pesan" min="1" required>
            <button type="submit" class="btn-black">Kirim Pesanan</button>
        </form>
    </div>

</body>
</html>