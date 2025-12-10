<?php
session_start();
include 'db.php'; // Pastikan ini adalah file yang mengatur koneksi database

// Cek apakah pengguna sudah login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

// Proses pemesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order'])) {
    $barang_id = $_POST['barang_id'];
    $jumlah = $_POST['jumlah'];

    // Ambil data barang termasuk stok dan harga
    $sql = "SELECT harga, stok FROM barang WHERE id='$barang_id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stok = $row['stok'];
        $harga = $row['harga'];

        // Cek apakah stok mencukupi
        if ($stok >= $jumlah) {
            $total_harga = $harga * $jumlah;

            // Simpan pemesanan ke database
            $username = $_SESSION['username']; // Asumsikan username disimpan di session
            $sql = "INSERT INTO pesanan (username, barang_id, jumlah, total_harga) VALUES ('$username', '$barang_id', '$jumlah', '$total_harga')";
            if ($conn->query($sql) === TRUE) {
                // Kurangi stok barang
                $stok_baru = $stok - $jumlah;
                $sql_update_stok = "UPDATE barang SET stok='$stok_baru' WHERE id='$barang_id'";
                $conn->query($sql_update_stok);

                // Tampilkan alert JavaScript jika pemesanan berhasil
                echo "<script>alert('Pemesanan berhasil!'); window.location.href='index.php';</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        } else {
            echo "<script>alert('Stok tidak mencukupi!');</script>";
        }
    } else {
        echo "Barang tidak ditemukan.";
    }
}

// Ambil data barang untuk ditampilkan di form pemesanan
$sql = "SELECT * FROM barang";
$result = $conn->query($sql);
?>

<!doctype html>
<html lang="en">
  <head>
  	<title>Proses Transaksi</title>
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
            <h2 class="mt-5 text-center">Transaksi Pemesanan</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="barang_id">Pilih Barang:</label>
                    <select name="barang_id" class="form-control" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <option value="<?php echo $row['id']; ?>"><?php echo $row['nama_barang']; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="jumlah">Jumlah:</label>
                    <input type="number" name="jumlah" class="form-control" required>
                </div>
                <button type="submit" name="order" class="btn btn-success">Pesan</button>
            </form>
            
            <!-- Tombol Kembali ke Index -->
            <a href="index.php" class="btn btn-primary mt-3">Kembali ke Beranda</a>
        </div>           
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>