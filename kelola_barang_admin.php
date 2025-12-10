<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Ambil data barang termasuk user yang menambahkannya

$sql = "SELECT b.id, b.nama_barang, b.stok, b.harga, u.username AS added_by 
        FROM barang b 
        LEFT JOIN users u ON b.added_by = u.id";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
  <head>
  	<title>Kelola Barang Admin</title>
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
        <div class="container">
            <h2 class="mt-5 mb-3 text-center">Kelola Barang (Admin)</h2>
            <a href="tambah_barang_admin.php" class="btn btn-primary mb-3 btn-custom">
                <i class="fas fa-plus"></i> Tambah Barang
            </a>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Ditambahkan Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['nama_barang']; ?></td>
                                <td><?php echo $row['stok']; ?></td>
                                <td><?php echo number_format($row['harga'], 2, ',', '.'); ?></td>
                                <td><?php echo $row['added_by']; ?></td>
                                <td>
                                    <a href="edit_barang_admin.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                                    <a href="hapus_barang_admin.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Hapus</a>
                                </td>
                            </tr>
                        <?php }
                    } else {
                        echo "<tr><td colspan='6'>Tidak ada barang</td></tr>";
                    } ?>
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