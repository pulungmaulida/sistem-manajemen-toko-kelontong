<?php
session_start();
include 'db.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Mengambil data pesanan dan informasi barang
$sql = "SELECT pesanan.id, pesanan.username, barang.nama_barang, pesanan.jumlah, pesanan.total_harga, pesanan.timestamp
        FROM pesanan
        JOIN barang ON pesanan.barang_id = barang.id
        ORDER BY pesanan.timestamp DESC";

// Mengeksekusi query dan memeriksa apakah query berhasil
$result = $conn->query($sql);

if (!$result) {
    // Jika query gagal, tampilkan pesan error
    die("Error executing query: " . $conn->error);
}

?>

<!doctype html>
<html lang="en">
  <head>
  	<title>History Pemesanan</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #f7f7f7;
        }
        .dashboard-container {
            margin-top: 50px;
        }
        .dashboard-container .card {
            margin-bottom: 30px;
        }
        .btn-custom {
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: scale(1.1);
            background-color: #0056b3;
        }
    </style>
  </head>
  <body>
		
    <?php include 'header_admin.php'; ?>
        <div class="container mt-5">
            <h2 class="text-center mb-4">History Pemesanan</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID Pemesanan</th>
                        <th>Username</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Menampilkan data dari query jika ada hasil
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><?php echo $row['nama_barang']; ?></td>
                                <td><?php echo $row['jumlah']; ?></td>
                                <td><?php echo number_format($row['total_harga'], 2, ',', '.'); ?></td>
                                <td><?php echo $row['timestamp']; ?></td>
                            </tr>
                        <?php }
                    } else {
                        // Jika tidak ada data yang ditemukan
                        echo "<tr><td colspan='6' class='text-center'>Tidak ada pemesanan</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <!-- Tombol Kembali ke Index -->
            <a href="admin_dashboard.php" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>