<!doctype html>
<html lang="en">
  <head>
  	<title>Admin Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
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
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Selamat Datang di Dashboard Admin</h3>
                        <p class="card-text">Di sini Anda dapat mengelola barang, melihat riwayat pemesanan, dan mengelola pengguna.</p>
                    </div>
                </div>
            </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>