
<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

if (empty($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../index.php");
    exit;
}

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../users/index.php");
    exit;
}

require_once '../koneksi.php';

$nama_admin = $_SESSION["nama"] ?? $_SESSION["username"] ?? "Admin";

// Mengambil data destinasi
$query = "
    SELECT
        d.id_destinasi,
        d.nama_destinasi,
        d.gambar,
        d.kategori,
        k.nama_kategori
    FROM destinasi d
    LEFT JOIN kategori k
        ON d.id_kategori = k.id_kategori
    ORDER BY d.id_destinasi DESC
";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Gagal mengambil data foto: " . mysqli_error($koneksi));
}

$total_foto = mysqli_num_rows($result);

// Menentukan lokasi gambar
function gambar_destinasi($gambar)
{
    $folder = __DIR__ . '/../assets/img/';
    $url = '../assets/img/';

    if (!empty($gambar) && is_file($folder . $gambar)) {
        return $url . rawurlencode($gambar);
    }

    return $url . 'default.jpg';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Foto Destinasi | Wisata PBG</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .app-header {
            background: #fff;
            border-bottom: 1px solid #ddd;
        }

        .app-sidebar {
            background: #212529;
        }

        .sidebar-brand {
            background: #191c1f !important;
            color: white !important;
        }

        .brand-text {
            font-weight: bold;
        }

        .sidebar-wrapper .nav-link {
            color: #ddd;
            margin: 3px 8px;
            border-radius: 4px;
        }

        .sidebar-wrapper .nav-link:hover,
        .sidebar-wrapper .nav-link.active {
            background: #343a40 !important;
            color: #fff !important;
            border-left: 3px solid #168b43;
        }

        .sidebar-wrapper .nav-icon {
            color: #bdbdbd;
        }

        .nav-header {
            color: #999 !important;
            font-size: 11px;
        }

        .app-main {
            background: #f4f4f4;
        }

        .app-footer {
            background: #fff;
            border-top: 1px solid #ddd;
            font-size: 13px;
        }

        .stat-card {
            padding: 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .photo-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            height: 100%;
            transition: 0.2s;
        }

        .photo-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.10);
        }

        .photo-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .photo-body {
            padding: 15px;
        }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-white">

        <div class="container-fluid">

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list fs-4"></i>
                    </a>
                </li>

                <li class="nav-item d-flex align-items-center">
                    <span class="fw-semibold">Halaman Admin</span>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">

                <li class="nav-item d-flex align-items-center me-3">
                    <i class="bi bi-person-circle me-2"></i>
                    <?= htmlspecialchars($nama_admin); ?>
                </li>

                <li class="nav-item">
                    <a href="../logout.php" class="nav-link text-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <!-- BRAND -->
        <div class="sidebar-brand">

            <a href="index.php" class="brand-link text-decoration-none">

                <i class="bi bi-geo-alt-fill text-success fs-4 me-2"></i>

                <span class="brand-text">
                    WISATA PBG
                </span>

            </a>

        </div>

        <!-- SIDEBAR MENU -->
        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA WISATA</li>

                    <li class="nav-item">
                        <a href="tambah-destinasi.php" class="nav-link">
                            <i class="nav-icon bi bi-geo-alt"></i>
                            <p>Data Destinasi</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="kategori.php" class="nav-link">
                            <i class="nav-icon bi bi-grid"></i>
                            <p>Kategori Wisata</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="foto-destinasi.php" class="nav-link active">
                            <i class="nav-icon bi bi-images"></i>
                            <p>Foto Destinasi</p>
                        </a>
                    </li>

                    <li class="nav-header">PENGUNJUNG</li>

                    <li class="nav-item">
                        <a href="ulasan.php" class="nav-link">
                            <i class="nav-icon bi bi-chat-dots"></i>
                            <p>Ulasan Pengunjung</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pengguna.php" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Data Pengguna</p>
                        </a>
                    </li>

                    <li class="nav-header">LAINNYA</li>

                    <li class="nav-item">
                        <a href="../users/index.php" class="nav-link">
                            <i class="nav-icon bi bi-globe"></i>
                            <p>Lihat Website</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

        <div class="app-content">

            <div class="container-fluid py-4">

                <h3 class="fw-bold">Foto Destinasi</h3>

                <p class="text-secondary">
                    Koleksi foto destinasi wisata Kabupaten Purbalingga.
                </p>

                <!-- TOTAL FOTO -->
                <div class="row mt-3">

                    <div class="col-md-4">

                        <div class="stat-card">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-secondary mb-1">
                                        Total Foto Destinasi
                                    </p>

                                    <h3 class="fw-bold">
                                        <?= $total_foto; ?>
                                    </h3>
                                </div>

                                <i class="bi bi-images fs-1 text-success"></i>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- GALERI FOTO -->
                <div class="mt-4">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-image me-2"></i>
                        Galeri Destinasi
                    </h5>

                    <div class="row g-4">

                        <?php if ($total_foto > 0): ?>

                            <?php while ($data = mysqli_fetch_assoc($result)): ?>

                                <div class="col-md-6 col-lg-4 col-xl-3">

                                    <div class="photo-card">

                                        <img
                                            src="<?= htmlspecialchars(gambar_destinasi($data['gambar'])); ?>"
                                            alt="<?= htmlspecialchars($data['nama_destinasi']); ?>"
                                            onerror="this.onerror=null;this.src='../assets/img/default.jpg';"
                                        >

                                        <div class="photo-body">

                                            <h6 class="fw-bold mb-2">
                                                <?= htmlspecialchars($data['nama_destinasi']); ?>
                                            </h6>

                                            <p class="text-secondary small mb-2">

                                                <?= htmlspecialchars(
                                                    $data['nama_kategori'] ?? $data['kategori'] ?? 'Belum ada kategori'
                                                ); ?>

                                            </p>

                                            <a
                                                href="destinasi.php"
                                                class="btn btn-outline-success btn-sm"
                                            >
                                                <i class="bi bi-pencil-square me-1"></i>
                                                Kelola Destinasi
                                            </a>

                                        </div>

                                    </div>

                                </div>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <div class="col-12">

                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Belum ada foto destinasi yang tersimpan.
                                </div>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="app-footer">

        <div class="float-end d-none d-sm-inline">
            Sistem Informasi Wisata Purbalingga
        </div>

        <strong>
            Copyright &copy; <?= date("Y"); ?> Wisata PBG.
        </strong>
        All rights reserved.

    </footer>

</div>

<!-- AdminLTE JS -->
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
