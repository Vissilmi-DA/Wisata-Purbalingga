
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

// Nama admin sesuai akun yang sedang login
$nama_admin = $_SESSION["nama"] ?? $_SESSION["username"] ?? "Admin";

$total_destinasi = 25;
$total_kategori = 4;
$total_foto = 85;
$total_ulasan = 42;

// Contoh data destinasi
$destinasi = [
    [
        "nama" => "Owabong",
        "kategori" => "Wisata Keluarga"
    ],
    [
        "nama" => "Purbasari Pancuran Mas",
        "kategori" => "Wisata Keluarga"
    ],
    [
        "nama" => "D'Las Serang",
        "kategori" => "Wisata Alam"
    ],
    [
        "nama" => "Sanggaluri Park",
        "kategori" => "Wisata Keluarga"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Wisata Purbalingga</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

/* Navbar */
.app-header {
    background: #ffffff;
    border-bottom: 1px solid #ddd;
}

/* Sidebar */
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
    color: #dddddd;
    margin: 3px 8px;
    border-radius: 4px;
}

.sidebar-wrapper .nav-link:hover,
.sidebar-wrapper .nav-link.active {
    background: #343a40 !important;
    color: #ffffff !important;
    border-left: 3px solid #168b43;
}

.sidebar-wrapper .nav-icon {
    color: #bdbdbd;
}

.nav-header {
    color: #999999 !important;
    font-size: 11px;
}

/* Konten */
.app-main {
    background: #f4f4f4;
}

.judul-halaman {
    color: #222222;
    font-size: 24px;
    font-weight: bold;
}

/* Statistik */
.stat-card {
    background: #ffffff;
    border: 1px solid #dddddd;
    border-radius: 5px;
    padding: 18px;
    height: 100%;
}

.stat-card h3 {
    color: #222222;
    font-size: 26px;
    font-weight: bold;
    margin: 8px 0 4px;
}

.stat-card p {
    color: #777777;
    font-size: 14px;
    margin: 0;
}

.stat-card i {
    font-size: 22px;
    color: #168b43;
}

/* Tabel */
.card {
    border: 1px solid #dddddd;
    border-radius: 5px;
    box-shadow: none;
}

.card-header {
    background: #ffffff;
    border-bottom: 1px solid #dddddd;
    padding: 15px;
}

.card-title {
    color: #222222;
    font-weight: bold;
    font-size: 16px;
}

.table thead th {
    background: #eeeeee;
    color: #333333;
    font-size: 13px;
}

.table td {
    font-size: 13px;
    vertical-align: middle;
}

/* Status */
.status-aktif {
    background: #e4f3e8;
    color: #168b43;
    padding: 5px 10px;
    border-radius: 3px;
}

/* Tombol */
.btn-hijau {
    background: #168b43;
    color: white;
    border: none;
    border-radius: 4px;
}

.btn-hijau:hover {
    background: #116b34;
    color: white;
}

/* Menu */
.menu-link {
    display: block;
    color: #333333;
    text-decoration: none;
    padding: 12px 5px;
    border-bottom: 1px solid #eeeeee;
}

.menu-link:hover {
    color: #168b43;
}

.menu-link i {
    color: #168b43;
    margin-right: 8px;
}

/* Footer */
.app-footer {
    background: #ffffff;
    border-top: 1px solid #dddddd;
    font-size: 13px;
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
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#">
                        <i class="bi bi-list fs-4"></i>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="../users/index.php" class="nav-link">
                        Lihat Website
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($nama_admin); ?>
                    </span>
                </li>

                <li class="nav-item">
                    <a href="../logout.php" class="nav-link text-danger">
                        Logout
                    </a>
                </li>

            </ul>

        </div>
    </nav>


    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link text-decoration-none">
                <i class="bi bi-geo-alt-fill text-success me-2"></i>
                <span class="brand-text">WISATA PBG</span>
            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-3">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link active">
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
                        <a href="foto-destinasi.php" class="nav-link">
                            <i class="nav-icon bi bi-images"></i>
                            <p>Foto Destinasi</p>
                        </a>
                    </li>

                    <li class="nav-header">PENGUNJUNG</li>

                    <li class="nav-item">
                        <a href="ulasan.php" class="nav-link">
                            <i class="nav-icon bi bi-chat-left-text"></i>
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


    <!-- KONTEN -->
    <main class="app-main">

        <div class="app-content">

            <div class="container-fluid py-4">

                <!-- JUDUL -->
                <div class="mb-4">
                    <h3 class="judul-halaman">Dashboard Admin</h3>
                    <p class="text-secondary">
                        Halaman pengelolaan data Wisata Purbalingga.
                    </p>
                </div>


                <!-- STATISTIK -->
                <div class="row g-3 mb-4">

                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <i class="bi bi-geo-alt"></i>
                            <h3><?= $total_destinasi; ?></h3>
                            <p>Total Destinasi</p>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <i class="bi bi-grid"></i>
                            <h3><?= $total_kategori; ?></h3>
                            <p>Total Kategori</p>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <i class="bi bi-images"></i>
                            <h3><?= $total_foto; ?></h3>
                            <p>Total Foto</p>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="stat-card">
                            <i class="bi bi-chat-dots"></i>
                            <h3><?= $total_ulasan; ?></h3>
                            <p>Total Ulasan</p>
                        </div>
                    </div>

                </div>


                <!-- DATA DESTINASI -->
                <div class="row g-3">

                    <div class="col-lg-8">

                        <div class="card">

                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    Data Destinasi Wisata
                                </h5>
                            </div>

                            <div class="card-body table-responsive">

                                <table class="table table-bordered table-hover">

                                    <thead>
                                        <tr>
                                            <th width="50">No</th>
                                            <th>Nama Destinasi</th>
                                            <th>Kategori</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                    <?php foreach ($destinasi as $no => $d): ?>

                                        <tr>
                                            <td><?= $no + 1; ?></td>

                                            <td>
                                                <?= htmlspecialchars($d["nama"]); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d["kategori"]); ?>
                                            </td>

                                            <td>
                                                <span class="status-aktif">
                                                    Aktif
                                                </span>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                    </tbody>

                                </table>

                                <a href="destinasi.php"
                                   class="btn btn-hijau btn-sm">
                                    Lihat Semua Destinasi
                                </a>

                            </div>

                        </div>

                    </div>


                    <!-- MENU PENGELOLAAN -->
                    <div class="col-lg-4">

                        <div class="card">

                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    Menu Pengelolaan
                                </h5>
                            </div>

                            <div class="card-body">

                                <a href="tambah-destinasi.php" class="menu-link">
                                    <i class="bi bi-plus-circle"></i>
                                    Tambah Destinasi
                                </a>

                                <a href="kategori.php" class="menu-link">
                                    <i class="bi bi-grid"></i>
                                    Kelola Kategori
                                </a>

                                <a href="foto.php" class="menu-link">
                                    <i class="bi bi-images"></i>
                                    Kelola Foto
                                </a>

                                <a href="ulasan.php" class="menu-link">
                                    <i class="bi bi-chat-left-text"></i>
                                    Lihat Ulasan
                                </a>

                                <a href="pengguna.php" class="menu-link">
                                    <i class="bi bi-people"></i>
                                    Data Pengguna
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="app-footer">

        <div class="float-end d-none d-sm-inline">
            Wisata Purbalingga
        </div>

        <strong>
            Copyright &copy; 2026 Wisata Purbalingga.
        </strong>

    </footer>

</div>


<!-- AdminLTE JS -->
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
