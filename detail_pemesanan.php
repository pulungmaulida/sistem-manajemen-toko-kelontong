<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Ambil ID pesanan dari URL
$id = $_GET['id'];
$sql = "SELECT p.id, u.username, b.nama_barang, p.jumlah, p.total_harga, p.timestamp 
        FROM pesanan p 
        JOIN users u ON p.username = u.id 
        JOIN barang b ON p.barang_id = b.id 
        WHERE p.id = '$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1 class="mt-5">Detail Pesanan</h1>
        <?php if ($row) { ?>
            <p><strong>ID Pesanan:</strong> <?php echo $row['id']; ?></p>
            <p><strong>Nama User:</strong> <?php echo $row['username']; ?></p>
            <p><strong>Nama Barang:</strong> <?php echo $row['nama_barang']; ?></p>
            <p><strong>Jumlah:</strong> <?php echo $row['jumlah']; ?></p>
            <p><strong>Total Harga:</strong> <?php echo $row['total_harga']; ?></p>
            <p><strong>Tanggal:</strong> <?php echo $row['timestamp']; ?></p>
        <?php } else { ?>
            <p>Detail pesanan tidak ditemukan.</p>
        <?php } ?>
        <a href="history_pemesan_admin.php" class="btn btn-primary">Kembali ke History</a>
    </div>
</body>
</html>