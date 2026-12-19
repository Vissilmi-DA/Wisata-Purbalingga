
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

// Hapus ulasan
if (isset($_GET['hapus'])) {
    $id_ulasan = (int) $_GET['hapus'];

    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM ulasan WHERE id_ulasan = ?"
    );

    if (!$stmt) {
        die("Gagal menyiapkan penghapusan ulasan: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param($stmt, "i", $id_ulasan);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: ulasan.php?status=hapus");
    exit;
}

// Ambil seluruh data ulasan dan nama destinasi
$query = "
    SELECT
        ulasan.id_ulasan,
        ulasan.nama_pengunjung,
        ulasan.rating,
        ulasan.komentar,
        ulasan.tanggal,
        destinasi.nama_destinasi
    FROM ulasan
    INNER JOIN destinasi
        ON ulasan.id_destinasi = destinasi.id_destinasi
    ORDER BY ulasan.tanggal DESC
";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Gagal mengambil data ulasan: " . mysqli_error($koneksi));
}

$total_ulasan = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ulasan Pengunjung | Wisata PBG</title>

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

        .table th {
            background: #f8f9fa;
            white-space: nowrap;
        }

        .rating {
            color: #f0ad00;
            white-space: nowrap;
            font-size: 17px;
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
                        <a href="ulasan.php" class="nav-link active">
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

                <h3 class="fw-bold">Ulasan Pengunjung</h3>

                <p class="text-secondary">
                    Lihat dan kelola ulasan dari pengunjung website Wisata Purbalingga.
                </p>

                <!-- NOTIFIKASI -->
                <?php if (isset($_GET['status']) && $_GET['status'] == 'hapus'): ?>

                    <div class="alert alert-success alert-dismissible fade show">

                        <i class="bi bi-check-circle me-2"></i>
                        Ulasan berhasil dihapus.

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>

                    </div>

                <?php endif; ?>

                <!-- TOTAL ULASAN -->
                <div class="row mt-3">

                    <div class="col-md-4">

                        <div class="card">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <p class="text-secondary mb-1">
                                            Total Ulasan Pengunjung
                                        </p>

                                        <h3 class="fw-bold mb-0">
                                            <?= $total_ulasan; ?>
                                        </h3>

                                    </div>

                                    <i class="bi bi-chat-dots fs-1 text-success"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- DAFTAR ULASAN -->
                <div class="card mt-4">

                    <div class="card-header bg-white py-3">

                        <strong>
                            <i class="bi bi-chat-square-text me-2"></i>
                            Daftar Ulasan
                        </strong>

                        <span class="badge bg-success">
                            <?= $total_ulasan; ?>
                        </span>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">

                                <thead>

                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Pengunjung</th>
                                        <th>Destinasi</th>
                                        <th>Rating</th>
                                        <th>Komentar</th>
                                        <th>Tanggal</th>
                                        <th width="90">Aksi</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if ($total_ulasan > 0): ?>

                                        <?php $no = 1; ?>

                                        <?php while ($data = mysqli_fetch_assoc($result)): ?>

                                            <tr>

                                                <td>
                                                    <?= $no++; ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($data['nama_pengunjung']); ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($data['nama_destinasi']); ?>
                                                </td>

                                                <td>

                                                    <span class="rating">

                                                        <?php
                                                        $rating = max(0, min(5, (int)$data['rating']));
                                                        echo str_repeat("★", $rating);
                                                        echo str_repeat("☆", 5 - $rating);
                                                        ?>

                                                    </span>

                                                </td>

                                                <td>
                                                    <?= nl2br(htmlspecialchars($data['komentar'])); ?>
                                                </td>

                                                <td>
                                                    <?= date(
                                                        "d-m-Y H:i",
                                                        strtotime($data['tanggal'])
                                                    ); ?>
                                                </td>

                                                <td>

                                                    <a
                                                        href="ulasan.php?hapus=<?= (int)$data['id_ulasan']; ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus ulasan ini?')"
                                                        title="Hapus ulasan"
                                                    >
                                                        <i class="bi bi-trash"></i>
                                                    </a>

                                                </td>

                                            </tr>

                                        <?php endwhile; ?>

                                    <?php else: ?>

                                        <tr>

                                            <td colspan="7"
                                                class="text-center text-secondary py-4">

                                                <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>

                                                Belum ada ulasan dari pengunjung.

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
