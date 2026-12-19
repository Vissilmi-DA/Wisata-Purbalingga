
<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

// KEAMANAN HALAMAN ADMIN
if (empty($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../index.php");
    exit;
}

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../users/index.php");
    exit;
}

require_once '../koneksi.php';

$pesan = "";
$jenis_pesan = "success";

$folder_gambar = "../assets/img/";

// TOKEN KEAMANAN
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// KATEGORI YANG DIIZINKAN
$kategori_diizinkan = [
    "Wisata Alam",
    "Wisata Budaya",
    "Wisata Sejarah",
    "Wisata Keluarga"
];

// AMBIL DATA KATEGORI
$query_kategori = mysqli_query(
    $koneksi,
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);

if (!$query_kategori) {
    die("Gagal mengambil kategori: " . mysqli_error($koneksi));
}

$daftar_kategori = [];

while ($k = mysqli_fetch_assoc($query_kategori)) {
    $daftar_kategori[] = $k;
}

// ==================================================
// PROSES TAMBAH DESTINASI
// ==================================================

if (isset($_POST['simpan'])) {

    $nama = trim($_POST['nama_destinasi'] ?? '');
    $id_kategori = (int) ($_POST['id_kategori'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $harga = (int) ($_POST['harga_tiket'] ?? 0);
    $jam = trim($_POST['jam_operasional'] ?? '');

    $kategori_dipilih = null;

    foreach ($daftar_kategori as $k) {
        if ((int)$k['id_kategori'] === $id_kategori) {
            $kategori_dipilih = $k['nama_kategori'];
            break;
        }
    }

    if ($nama === '' || $id_kategori <= 0 || !$kategori_dipilih) {

        $pesan = "Nama destinasi dan kategori wajib diisi.";
        $jenis_pesan = "danger";

    } elseif (!in_array($kategori_dipilih, $kategori_diizinkan, true)) {

        $pesan = "Kategori tidak sesuai.";
        $jenis_pesan = "danger";

    } elseif ($harga < 0) {

        $pesan = "Harga tiket tidak boleh negatif.";
        $jenis_pesan = "danger";

    } else {

        $nama_gambar = "default.jpg";

        // UPLOAD GAMBAR
        if (
            isset($_FILES['gambar']) &&
            $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {

                $pesan = "Gagal mengunggah gambar.";
                $jenis_pesan = "danger";

            } elseif ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {

                $pesan = "Ukuran gambar maksimal 2 MB.";
                $jenis_pesan = "danger";

            } else {

                $info_gambar = getimagesize($_FILES['gambar']['tmp_name']);

                if ($info_gambar === false) {

                    $pesan = "File harus berupa gambar.";
                    $jenis_pesan = "danger";

                } else {

                    $ekstensi_diizinkan = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    $tipe = $info_gambar['mime'];

                    if (!isset($ekstensi_diizinkan[$tipe])) {

                        $pesan = "Format gambar harus JPG, PNG, atau WEBP.";
                        $jenis_pesan = "danger";

                    } else {

                        $ekstensi = $ekstensi_diizinkan[$tipe];

                        $nama_gambar = uniqid('wisata_') . '.' . $ekstensi;

                        if (!is_dir($folder_gambar)) {
                            mkdir($folder_gambar, 0775, true);
                        }

                        if (!move_uploaded_file(
                            $_FILES['gambar']['tmp_name'],
                            $folder_gambar . $nama_gambar
                        )) {

                            $pesan = "Gambar gagal disimpan.";
                            $jenis_pesan = "danger";
                        }
                    }
                }
            }
        }

        // SIMPAN KE DATABASE
        if ($pesan === "") {

            $sql = "INSERT INTO destinasi
                    (nama_destinasi, kategori, deskripsi, lokasi,
                     harga_tiket, jam_operasional, gambar, id_kategori)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $sql);

            if (!$stmt) {
                $pesan = "Query gagal: " . mysqli_error($koneksi);
                $jenis_pesan = "danger";
            } else {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssissi",
                    $nama,
                    $kategori_dipilih,
                    $deskripsi,
                    $lokasi,
                    $harga,
                    $jam,
                    $nama_gambar,
                    $id_kategori
                );

                if (mysqli_stmt_execute($stmt)) {

                    mysqli_stmt_close($stmt);

                    header("Location: tambah-destinasi.php?status=berhasil");
                    exit;

                } else {

                    $pesan = "Destinasi gagal ditambahkan: " .
                             mysqli_stmt_error($stmt);

                    $jenis_pesan = "danger";

                    if (
                        $nama_gambar !== "default.jpg" &&
                        is_file($folder_gambar . $nama_gambar)
                    ) {
                        unlink($folder_gambar . $nama_gambar);
                    }

                    mysqli_stmt_close($stmt);
                }
            }
        }
    }
}

// ==================================================
// PROSES HAPUS DESTINASI
// ==================================================

if (isset($_POST['hapus_destinasi'])) {

    $id_hapus = (int) ($_POST['id_destinasi'] ?? 0);
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        $pesan = "Permintaan tidak valid.";
        $jenis_pesan = "danger";

    } elseif ($id_hapus <= 0) {

        $pesan = "ID destinasi tidak valid.";
        $jenis_pesan = "danger";

    } else {

        // AMBIL GAMBAR DESTINASI
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT gambar FROM destinasi WHERE id_destinasi = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id_hapus);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $data_hapus = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($stmt);

        if (!$data_hapus) {

            $pesan = "Destinasi tidak ditemukan.";
            $jenis_pesan = "danger";

        } else {

            // HAPUS DATA DARI DATABASE
            $stmt = mysqli_prepare(
                $koneksi,
                "DELETE FROM destinasi WHERE id_destinasi = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $id_hapus);

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                // HAPUS FOTO DESTINASI
                $gambar_hapus = $data_hapus['gambar'];

                if (
                    $gambar_hapus &&
                    $gambar_hapus !== "default.jpg" &&
                    is_file($folder_gambar . $gambar_hapus)
                ) {
                    unlink($folder_gambar . $gambar_hapus);
                }

                header("Location: tambah-destinasi.php?status=hapus");
                exit;

            } else {

                $pesan = "Destinasi gagal dihapus. Data mungkin masih digunakan oleh tabel lain.";
                $jenis_pesan = "danger";

                mysqli_stmt_close($stmt);
            }
        }
    }
}

// ==================================================
// PESAN NOTIFIKASI
// ==================================================

if (isset($_GET['status'])) {

    if ($_GET['status'] === 'berhasil') {
        $pesan = "Destinasi berhasil ditambahkan!";
        $jenis_pesan = "success";
    }

    if ($_GET['status'] === 'hapus') {
        $pesan = "Destinasi berhasil dihapus!";
        $jenis_pesan = "success";
    }
}

// ==================================================
// AMBIL SELURUH DATA DESTINASI
// ==================================================

$query_destinasi = mysqli_query(
    $koneksi,
    "SELECT d.*, k.nama_kategori
     FROM destinasi d
     LEFT JOIN kategori k
     ON d.id_kategori = k.id_kategori
     ORDER BY d.id_destinasi DESC"
);

if (!$query_destinasi) {
    die("Gagal mengambil data destinasi: " . mysqli_error($koneksi));
}

$total_destinasi = mysqli_num_rows($query_destinasi);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Destinasi - Admin Wisata Purbalingga</title>

    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .app-header {
            background: white;
            border-bottom: 1px solid #ddd;
        }

        .app-sidebar {
            background: #212529;
        }

        .sidebar-brand {
            background: #191c1f !important;
            color: white !important;
        }

        .sidebar-wrapper .nav-link {
            color: #ddd;
            margin: 3px 8px;
            border-radius: 4px;
        }

        .sidebar-wrapper .nav-link:hover,
        .sidebar-wrapper .nav-link.active {
            background: #343a40 !important;
            color: white !important;
            border-left: 3px solid #168b43;
        }

        .app-main {
            background: #f4f4f4;
        }

        .judul-halaman {
            color: #222;
            font-size: 24px;
            font-weight: bold;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: none;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #ddd;
            padding: 15px;
        }

        .card-title {
            font-weight: bold;
            font-size: 16px;
        }

        .btn-hijau {
            background: #168b43;
            color: white;
            border: none;
        }

        .btn-hijau:hover {
            background: #116b34;
            color: white;
        }

        .table thead th {
            background: #eee;
            font-size: 13px;
            white-space: nowrap;
        }

        .table td {
            font-size: 13px;
            vertical-align: middle;
        }

        .foto-destinasi {
            width: 75px;
            height: 55px;
            object-fit: cover;
            border-radius: 5px;
        }

        .app-footer {
            background: white;
            border-top: 1px solid #ddd;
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
                        <?= htmlspecialchars($_SESSION['nama'] ?? 'Admin'); ?>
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

                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">DATA WISATA</li>

                    <li class="nav-item">
                        <a href="tambah-destinasi.php" class="nav-link active">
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

                <div class="mb-4">

                    <h3 class="judul-halaman">
                        Data Destinasi Wisata
                    </h3>

                    <p class="text-secondary">
                        Tambahkan dan kelola destinasi wisata Purbalingga.
                    </p>

                </div>

                <!-- PESAN -->

                <?php if ($pesan !== ""): ?>

                    <div class="alert alert-<?= $jenis_pesan; ?> alert-dismissible fade show">

                        <?= htmlspecialchars($pesan); ?>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>

                    </div>

                <?php endif; ?>

                <!-- FORM TAMBAH DESTINASI -->

                <div class="card mb-4">

                    <div class="card-header">

                        <h5 class="card-title mb-0">

                            <i class="bi bi-plus-circle me-2"></i>

                            Tambah Destinasi Baru

                        </h5>

                    </div>

                    <div class="card-body">

                        <form action="tambah-destinasi.php"
                              method="POST"
                              enctype="multipart/form-data">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Nama Destinasi
                                    </label>

                                    <input type="text"
                                           name="nama_destinasi"
                                           class="form-control"
                                           maxlength="150"
                                           placeholder="Contoh: Curug Sumba"
                                           required>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Kategori Wisata
                                    </label>

                                    <select name="id_kategori"
                                            class="form-select"
                                            required>

                                        <option value="">
                                            -- Pilih Kategori --
                                        </option>

                                        <?php foreach ($daftar_kategori as $k): ?>

                                            <option value="<?= (int)$k['id_kategori']; ?>">

                                                <?= htmlspecialchars($k['nama_kategori']); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <div class="col-12 mb-3">

                                    <label class="form-label">
                                        Deskripsi Destinasi
                                    </label>

                                    <textarea name="deskripsi"
                                              class="form-control"
                                              rows="4"
                                              placeholder="Tuliskan deskripsi destinasi wisata..."></textarea>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Lokasi
                                    </label>

                                    <input type="text"
                                           name="lokasi"
                                           class="form-control"
                                           placeholder="Contoh: Kecamatan Karangreja">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Harga Tiket (Rp)
                                    </label>

                                    <input type="number"
                                           name="harga_tiket"
                                           class="form-control"
                                           min="0"
                                           value="0">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Jam Operasional
                                    </label>

                                    <input type="text"
                                           name="jam_operasional"
                                           class="form-control"
                                           placeholder="Contoh: 08.00 - 16.00 WIB">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Foto Destinasi
                                    </label>

                                    <input type="file"
                                           name="gambar"
                                           class="form-control"
                                           accept=".jpg,.jpeg,.png,.webp">

                                    <small class="text-muted">
                                        Format JPG, PNG, WEBP. Maksimal 2 MB.
                                    </small>

                                </div>

                            </div>

                            <button type="submit"
                                    name="simpan"
                                    class="btn btn-hijau">

                                <i class="bi bi-save me-1"></i>

                                Simpan Destinasi

                            </button>

                        </form>

                    </div>

                </div>

                <!-- TABEL DATA DESTINASI -->

                <div class="card">

                    <div class="card-header">

                        <h5 class="card-title mb-0">

                            <i class="bi bi-list-ul me-2"></i>

                            Daftar Destinasi

                            <span class="badge bg-success">
                                <?= $total_destinasi; ?>
                            </span>

                        </h5>

                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover">

                            <thead>

                                <tr>

                                    <th>No</th>
                                    <th>Gambar</th>
                                    <th>Nama Destinasi</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Harga Tiket</th>
                                    <th>Jam Operasional</th>
                                    <th>Aksi</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php if ($total_destinasi > 0): ?>

                                    <?php $no = 1; ?>

                                    <?php while ($d = mysqli_fetch_assoc($query_destinasi)): ?>

                                        <tr>

                                            <td>
                                                <?= $no++; ?>
                                            </td>

                                            <td>

                                                <img
                                                    src="../assets/img/<?= rawurlencode($d['gambar'] ?: 'default.jpg'); ?>"
                                                    class="foto-destinasi"
                                                    alt="Foto destinasi"
                                                >

                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['nama_destinasi']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['nama_kategori'] ?? $d['kategori']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['lokasi'] ?? '-'); ?>
                                            </td>

                                            <td>
                                                Rp <?= number_format((int)$d['harga_tiket'], 0, ',', '.'); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($d['jam_operasional'] ?? '-'); ?>
                                            </td>

                                            <!-- TOMBOL HAPUS -->

                                            <td>

                                                <form action="tambah-destinasi.php"
                                                      method="POST"
                                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus destinasi ini?');">

                                                    <input type="hidden"
                                                           name="id_destinasi"
                                                           value="<?= (int)$d['id_destinasi']; ?>">

                                                    <input type="hidden"
                                                           name="csrf_token"
                                                           value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

                                                    <button type="submit"
                                                            name="hapus_destinasi"
                                                            class="btn btn-danger btn-sm">

                                                        <i class="bi bi-trash"></i>

                                                        Hapus

                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                <?php else: ?>

                                    <tr>

                                        <td colspan="8" class="text-center">

                                            <i class="bi bi-info-circle me-1"></i>

                                            Belum ada data destinasi.

                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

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

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
