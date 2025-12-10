<?php
session_start();
include 'db.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Tentukan role hanya sebagai 'user'
    $role = 'user';

    // Hash password menggunakan bcrypt
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Menambahkan pengguna baru ke database
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')";
    if ($conn->query($sql) === TRUE) {
        echo "Pengguna berhasil ditambahkan!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
  	<title>Tambah User</title>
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
            <h2 class="text-center mb-4">Tambah Pengguna Baru</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success btn-block" style="width: 200px; margin-bottom: 20px;">Tambah Pengguna</button>
            </form>
            <a href="kelola_user.php" class="btn btn-primary">Kembali</a>
        </div>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
  </body>
</html>