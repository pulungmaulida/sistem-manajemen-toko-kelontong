<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';

// Ambil data barang berdasarkan ID
$id = $_GET['id'];
$sql = "SELECT * FROM barang WHERE id='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $supplier_id = $_POST['supplier_id'];

    // Update data barang termasuk supplier_id
    $sql = "UPDATE barang SET nama_barang='$nama_barang', stok='$stok', harga='$harga', supplier_id='$supplier_id' WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        header("Location: kelola_barang_admin.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
  	<title>Edit Barang Admin</title>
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
            <div class="form-container">
                <h2 class="mb-4 text-center">Edit Barang</h2>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="<?php echo $row['nama_barang']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control" value="<?php echo $row['stok']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" name="harga" id="harga" class="form-control" value="<?php echo $row['harga']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="supplier_id">Supplier</label>
                        <select class="form-control" id="supplier_id" name="supplier_id" required>
                            <?php
                            // Ambil data supplier dari database
                            $sql_supplier = "SELECT id, nama_supplier FROM supplier";
                            $result_supplier = $conn->query($sql_supplier);
                            if ($result_supplier->num_rows > 0) {
                                while ($supplier = $result_supplier->fetch_assoc()) {
                                    $selected = ($supplier['id'] == $row['supplier_id']) ? 'selected' : '';
                                    echo "<option value='" . $supplier['id'] . "' $selected>" . $supplier['nama_supplier'] . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning btn-custom">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="kelola_barang_admin.php" class="btn btn-secondary btn-custom">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>