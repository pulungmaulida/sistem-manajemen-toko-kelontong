<?php
session_start();
include 'db.php'; // Pastikan ini adalah file yang mengatur koneksi database

// Cek apakah pengguna sudah login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Ambil data barang beserta supplier dari database
$sql = "SELECT b.id, b.nama_barang, b.harga, b.stok, s.nama_supplier 
        FROM barang b 
        JOIN supplier s ON b.supplier_id = s.id";
$result = $conn->query($sql);

// Cek apakah query berhasil
if (!$result) {
    die("Query gagal: " . $conn->error);
}
?>

<!doctype html>
<html lang="en">
  <head>
  	<title>Daftar Barang dan Suplier</title>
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
        .table th, .table td {
            text-align: center;
        }
        .btn-custom {
            transition: all 0.3s ease;
            display: inline-block;
            margin: 10px;
        }
        .btn-custom:hover {
            transform: scale(1.1);
            background-color: #0056b3;
        }
        .btn-custom i {
            margin-right: 8px;
        }
    </style>
  </head>
  <body>
		
    <?php include 'header_pengguna.php'; ?>
        <div class="container">
            <h2 class="mt-5 text-center">Daftar Barang dan Supplier</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Supplier</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['nama_barang']; ?></td>
                                <td><?php echo $row['harga']; ?></td>
                                <td><?php echo $row['stok']; ?></td>
                                <td><?php echo $row['nama_supplier']; ?></td>
                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data barang.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            
            <!-- Tombol Kembali ke Index -->
            <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
        </div>         
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>