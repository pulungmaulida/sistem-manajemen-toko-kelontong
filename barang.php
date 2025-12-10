<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php"); // Redirect ke halaman beranda jika bukan admin
    exit;
}
include 'db.php';

// Ambil data barang
$sql = "SELECT * FROM barang";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
<head>
    <title>Kelola Barang</title>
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
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Kelola Barang</h2>
        <a href="tambah_barang.php" class="btn btn-primary mb-3 btn-custom">
            <i class="fas fa-plus"></i> Tambah Barang
        </a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['nama_barang']; ?></td>
                            <td><?php echo $row['stok']; ?></td>
                            <td><?php echo number_format($row['harga'], 2, ',', '.'); ?></td>
                            <td>
                                <a href="edit_barang.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-custom">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="hapus_barang.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-custom">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                    <?php }
                } else {
                    echo "<tr><td colspan='5'>Tidak ada barang</td></tr>";
                } ?>
            </tbody>
        </table>
        <a href="index.php" class="btn btn-primary btn-custom">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>