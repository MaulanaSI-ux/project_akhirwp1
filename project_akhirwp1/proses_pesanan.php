<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user      = $_SESSION['id_user'];
    $id_kopi      = $_POST['id_kopi'];
    $jumlah_pesan = $_POST['jumlah_pesan'];

    $query_insert = "INSERT INTO pesanan (id_user, id_kopi, jumlah_pesan) VALUES ('$id_user', '$id_kopi', '$jumlah_pesan')";

    if (mysqli_query($koneksi, $query_insert)) {
        echo "<script>alert('Pesanan berhasil masuk!'); window.location='proses_pesanan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Pesanan Gagal!');</script>";
    }
}

$id_user = $_SESSION['id_user'];
$query_riwayat = "SELECT p.id_pesanan, m.nama_kopi, m.harga, p.jumlah_pesan, p.tanggal_pesan
                  FROM pesanan p
                  JOIN menu_kopi m ON p.id_kopi = m.id_kopi
                  WHERE p.id_user = '$id_user' ORDER BY p.tanggal_pesan DESC";
$result = mysqli_query($koneksi, $query_riwayat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pesanan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="navbar">
        <a href="index.php" class="logo">kopi<br>Maulana</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="order.php">Order</a>
            <a href="proses_pesanan.php" class="active">Riwayat</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="auth-container" style="max-width: 600px;">
        <h2>Riwayat Pesanan</h2>
        <table>
            <thead>
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                        $total_bayar = $row['harga'] * $row['jumlah_pesan'];
                ?>
                <tr>
                    <td><?php echo $row['nama_kopi']; ?></td>
                    <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><?php echo $row['jumlah_pesan']; ?></td>
                    <td>Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; color:#777;'>Belum ada riwayat pesanan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>