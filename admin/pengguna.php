
<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

// Pemeriksaan login
if (empty($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../index.php");
    exit;
}

// Hanya admin yang boleh mengakses
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../users/index.php");
    exit;
}

require_once '../koneksi.php';

$nama_admin = $_SESSION["nama"] ?? $_SESSION["username"] ?? "Admin";

// Mengambil data pengguna
$query = "
    SELECT id_user, nama, username, email, role, created_at
    FROM users
    ORDER BY created_at DESC
";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Gagal mengambil data pengguna: " . mysqli_error($koneksi));
}

$total_pengguna = mysqli_num_rows($result);

// Menghitung jumlah admin dan user
$query_admin = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'admin'"
);

$query_user = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM users WHERE role = 'user'"
);

if (!$query_admin || !$query_user) {
    die("Gagal menghitung data pengguna: " . mysqli_error($koneksi));
}

$total_admin = mysqli_fetch_assoc($query_admin)['total'];
$total_user = mysqli_fetch_assoc($query_user)['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pengguna | Wisata PBG</title>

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
            height: 100%;
        }

        .table th {
            background: #f8f9fa;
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

        <div class="sidebar-brand">

            <a href="index.php" class="brand-link text-decoration-none">

                <i class="bi bi-geo-alt-fill text-success fs-4 me-2"></i>

                <span class="brand-text">
                    WISATA PBG
                </span>

            </a>

        </div>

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
                        <a href="foto-destinasi.php" class="nav-link">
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
                        <a href="pengguna.php" class="nav-link active">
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

                <h3 class="fw-bold">Data Pengguna</h3>

                <p class="text-secondary">
                    Informasi akun admin dan pengguna website Wisata Purbalingga.
                </p>

                <!-- RINGKASAN -->
                <div class="row g-3 mt-2">

                    <div class="col-md-4">

                        <div class="stat-card">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-secondary mb-1">
                                        Total Pengguna
                                    </p>

                                    <h3 class="fw-bold">
                                        <?= $total_pengguna; ?>
                                    </h3>
                                </div>

                                <i class="bi bi-people fs-1 text-primary"></i>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="stat-card">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-secondary mb-1">
                                        Administrator
                                    </p>

                                    <h3 class="fw-bold">
                                        <?= $total_admin; ?>
                                    </h3>
                                </div>

                                <i class="bi bi-person-fill-gear fs-1 text-success"></i>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="stat-card">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-secondary mb-1">
                                        Pengunjung
                                    </p>

                                    <h3 class="fw-bold">
                                        <?= $total_user; ?>
                                    </h3>
                                </div>

                                <i class="bi bi-person fs-1 text-warning"></i>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- TABEL PENGGUNA -->
                <div class="card mt-4">

                    <div class="card-header bg-white py-3">

                        <strong>
                            <i class="bi bi-people me-2"></i>
                            Daftar Pengguna
                        </strong>

                        <span class="badge bg-success">
                            <?= $total_pengguna; ?>
                        </span>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Tanggal Daftar</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if ($total_pengguna > 0): ?>

                                        <?php $no = 1; ?>

                                        <?php while ($data = mysqli_fetch_assoc($result)): ?>

                                            <tr>

                                                <td>
                                                    <?= $no++; ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($data['nama']); ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($data['username']); ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($data['email']); ?>
                                                </td>

                                                <td>

                                                    <?php if ($data['role'] == 'admin'): ?>

                                                        <span class="badge bg-success">
                                                            Admin
                                                        </span>

                                                    <?php else: ?>

                                                        <span class="badge bg-primary">
                                                            User
                                                        </span>

                                                    <?php endif; ?>

                                                </td>

                                                <td>
                                                    <?= date(
                                                        "d-m-Y H:i",
                                                        strtotime($data['created_at'])
                                                    ); ?>
                                                </td>

                                            </tr>

                                        <?php endwhile; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="6"
                                                class="text-center text-secondary py-4">
                                                Belum ada data pengguna.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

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
