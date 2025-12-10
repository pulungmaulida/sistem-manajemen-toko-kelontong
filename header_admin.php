        <div class="wrapper d-flex align-items-stretch">
			<nav id="sidebar">
				<div class="p-4 pt-5 mt-5">
                    <h2 class="text-white">Dashboard</h2>
                    <ul class="list-unstyled components mb-5">
                        <?php
                        $current_file = basename($_SERVER['PHP_SELF']);
                        ?>

                        <li class="<?= ($current_file == 'admin_dashboard.php') ? 'active' : '' ?>">
                            <a href="admin_dashboard.php">Home</a>
                        </li>
                        <li class="<?= (in_array($current_file, ['kelola_barang_admin.php', 'tambah_barang_admin.php', 'edit_barang_admin.php'])) ? 'active' : '' ?>">
                            <a href="kelola_barang_admin.php">Kelola Barang</a>
                        </li>
                        <li class="<?= ($current_file == 'history_pemesanan_admin.php') ? 'active' : '' ?>">
                            <a href="history_pemesanan_admin.php">History Pemesanan</a>
                        </li>
                        <li class="<?= (in_array($current_file, ['kelola_user.php', 'tambah_user.php', 'edit_user.php'])) ? 'active' : '' ?>">
                            <a href="kelola_user.php">Kelola Pengguna</a>
                        </li>        </ul>
	            </div>
    	    </nav>

            <!-- Page Content  -->
            <div id="content" class="p-4 p-md-5">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">

                        <button type="button" id="sidebarCollapse" class="btn btn-primary">
                        <i class="fa fa-bars"></i>
                        <span class="sr-only">Toggle Menu</span>
                        </button>
                        <button class="btn btn-dark d-inline-block d-lg-none ml-auto" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fa fa-bars"></i>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="nav navbar-nav ml-auto">
                            <li class="nav-item">
                                <a class="nav-link text-danger" href="logout.php">Logout</a>
                            </li>
                        </ul>
                        </div>
                    </div>
                </nav>