<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Proses saat form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $supplier_id = $_POST['supplier_id']; // ID supplier yang dipilih
    $added_by = $_SESSION['user_id']; // Ambil ID admin dari session

    // Validasi input
    if (empty($nama_barang) || empty($stok) || empty($harga) || empty($supplier_id)) {
        $error = "Semua field harus diisi.";
    } else {
        // Query untuk menambahkan barang beserta added_by
        $sql = "INSERT INTO barang (nama_barang, stok, harga, supplier_id, added_by) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siidi", $nama_barang, $stok, $harga, $supplier_id, $added_by);

        if ($stmt->execute()) {
            $success = "Barang berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan barang: " . $stmt->error;
        }
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
  	<title>Tambah Barang Admin</title>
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
            <h2 class="mt-5 text-center">Tambah Barang (Admin)</h2>
            <?php if (isset($success)) { echo "<div class='alert alert-success'>$success</div>"; } ?>
            <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama_barang">Nama Barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="number" id="harga" name="harga" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="supplier_id">Supplier:</label>
                    <select class="form-control" id="supplier_id" name="supplier_id" required>
                        <?php
                        // Ambil data supplier dari database
                        $sql = "SELECT id, nama_supplier FROM supplier";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . $row['nama_supplier'] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Barang</button>
            </form>
            <a href="kelola_barang_admin.php" class="btn btn-secondary mt-3">Kembali ke Kelola Barang</a>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>