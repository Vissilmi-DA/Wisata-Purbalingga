
<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

// Periksa login
if (empty($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../index.php");
    exit;
}

// Hanya admin yang boleh masuk
if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../users/index.php");
    exit;
}

require_once '../koneksi.php';

$nama_admin = $_SESSION["nama"] ?? $_SESSION["username"] ?? "Admin";

// Mengambil kategori beserta jumlah destinasi
$query = "
    SELECT
        k.id_kategori,
        k.nama_kategori,
        k.deskripsi,
        COUNT(d.id_destinasi) AS total_destinasi
    FROM kategori k
    LEFT JOIN destinasi d
        ON k.id_kategori = d.id_kategori
    GROUP BY
        k.id_kategori,
        k.nama_kategori,
        k.deskripsi
    ORDER BY k.id_kategori ASC
";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Gagal mengambil data kategori: " . mysqli_error($koneksi));
}

$total_kategori = mysqli_num_rows($result);

// Menghitung seluruh destinasi
$query_total = mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS total FROM destinasi"
);

if (!$query_total) {
    die("Gagal menghitung destinasi: " . mysqli_error($koneksi));
}

$total_destinasi = mysqli_fetch_assoc($query_total)['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kategori Wisata | Wisata PBG</title>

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

        .category-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8f5ed;
            color: #198754;
            border-radius: 8px;
            font-size: 20px;
            flex-shrink: 0;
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
                        <a href="kategori.php" class="nav-link active">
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

                <h3 class="fw-bold">Kategori Wisata</h3>

                <p class="text-secondary">
                    Daftar kategori destinasi wisata di Kabupaten Purbalingga.
                </p>

                <!-- RINGKASAN -->
                <div class="row g-3 mt-2">

                    <div class="col-md-6">

                        <div class="stat-card">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-secondary mb-1">
                                        Total Kategori
                                    </p>

                                    <h3 class="fw-bold">
                                        <?= $total_kategori; ?>
                                    </h3>
                                </div>

                                <i class="bi bi-layers fs-1 text-success"></i>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="stat-card">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-secondary mb-1">
                                        Total Destinasi
                                    </p>

                                    <h3 class="fw-bold">
                                        <?= $total_destinasi; ?>
                                    </h3>
                                </div>

                                <i class="bi bi-geo-alt fs-1 text-primary"></i>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- DAFTAR KATEGORI -->
                <div class="card mt-4">

                    <div class="card-header bg-white py-3">

                        <strong>
                            <i class="bi bi-grid me-2"></i>
                            Daftar Kategori Wisata
                        </strong>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th width="60">No</th>
                                        <th>Nama Kategori</th>
                                        <th>Deskripsi</th>
                                        <th width="160">Jumlah Destinasi</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if ($total_kategori > 0): ?>

                                        <?php $no = 1; ?>

                                        <?php while ($data = mysqli_fetch_assoc($result)): ?>

                                            <tr>

                                                <td>
                                                    <?= $no++; ?>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center gap-2">

                                                        <div class="category-icon">

                                                            <?php
                                                            $nama = strtolower($data['nama_kategori']);

                                                            if (strpos($nama, 'alam') !== false) {
                                                                echo '<i class="bi bi-tree"></i>';
                                                            } elseif (strpos($nama, 'budaya') !== false) {
                                                                echo '<i class="bi bi-masks"></i>';
                                                            } elseif (strpos($nama, 'sejarah') !== false) {
                                                                echo '<i class="bi bi-bank"></i>';
                                                            } else {
                                                                echo '<i class="bi bi-people"></i>';
                                                            }
                                                            ?>

                                                        </div>

                                                        <strong>
                                                            <?= htmlspecialchars($data['nama_kategori']); ?>
                                                        </strong>

                                                    </div>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars(
                                                        $data['deskripsi'] ?? 'Belum ada deskripsi.'
                                                    ); ?>
                                                </td>

                                                <td>
                                                    <span class="badge bg-success">
                                                        <?= (int)$data['total_destinasi']; ?>
                                                        Destinasi
                                                    </span>
                                                </td>

                                            </tr>

                                        <?php endwhile; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="4"
                                                class="text-center text-secondary py-4">
                                                Belum ada kategori wisata.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                        <div class="alert alert-info mt-3 mb-0">

                            <i class="bi bi-info-circle me-2"></i>

                            Jumlah destinasi dihitung berdasarkan hubungan
                            <strong>id_kategori</strong> pada tabel destinasi.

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
