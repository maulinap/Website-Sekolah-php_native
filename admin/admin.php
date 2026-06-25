<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Anda harus login terlebih dahulu!'); window.location='../index.php';</script>";
    exit;
}

$hak_akses = $_SESSION['hak_akses']; // Ambil hak akses user
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../gambar/img_avatar2.png">
    <link rel="stylesheet" href="style.css">
    <title>Data Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="admin.php?page=dashboard">Yayasan Almansur</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=dashboard">DASHBOARD</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="menuDropdown" role="button" data-bs-toggle="dropdown">
                            MENU
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="admin.php?page=data">Admin</a></li>
                            <li><a class="dropdown-item" href="admin.php?page=guru">Guru</a></li>
                            <li><a class="dropdown-item" href="admin.php?page=kritik">Saran & Kritik</a></li>
                            <li><a class="dropdown-item" href="admin.php?page=pendaftaran">Data Pendaftaran</a></li>
                        </ul>
                    </li>
                </ul>
                <a href="halaman/logout.php" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin logout?')">LOGOUT</a>
            </div>
        </div>
    </nav>

    <!-- Konten Dinamis -->
    <div class="container mt-4">
        <h3>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h3>
        <h5>Hak Akses: <?php echo $hak_akses; ?></h5>

        <?php
        if (isset($_GET['page'])) {
            $page = htmlspecialchars($_GET['page']); // Hindari XSS

            // User hanya bisa melihat, Admin bisa akses penuh
            if ($hak_akses == "User" && in_array($page, ['data', 'guru', 'pendaftaran'])) {
                echo "<div class='alert alert-danger'>Anda tidak memiliki izin untuk mengakses halaman ini!</div>";
            } else {
                switch ($page) {
                    case 'dashboard':
                        include 'dashboard.php';
                        break;
                    case 'data':
                        include 'halaman/data.php';
                        break;
                    case 'guru':
                        include 'guru/data.php';
                        break;
                    case 'kritik':
                        include 'kritik/data.php';
                        break;
                    case 'pendaftaran':
                        include 'pendaftaran/data.php';
                        break;
                    default:
                        echo "<div class='alert alert-danger'>Halaman tidak ditemukan!</div>";
                        break;
                }
            }
        } else {
            include 'dashboard.php';
        }
        ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-4">
        &copy; 2021-<?php echo date("Y"); ?> Yayasan Almansur
    </footer>

    <!-- Script -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
