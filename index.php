<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
  <head>
  	<title>Sistem Manajemen Toko Kelontong</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .dashboard-container {
            background: #ffffff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            animation: fade-in 1s ease-out;
        }
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
        .custom-color {
        background-color: #B59F78; /* kustom */
        color: white;
    }
    </style>
  </head>
  <body>
		
            <?php include 'header_pengguna.php'; ?>
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Selamat Datang <?php echo $_SESSION['username']; ?></h3>
                        <p class="card-text">Di sini Anda dapat mengelola barang, menambahkan transaksi, melihat riwayat pemesanan, melihat daftar suplier, dan mengelola profil.</p>
                    </div>
                </div>
            </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>