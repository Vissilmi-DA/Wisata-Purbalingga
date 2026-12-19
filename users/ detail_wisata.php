<?php
include '../koneksi.php';

/**
 * Fungsi penentu gambar destinasi (sama seperti di index.php)
 */
function gambar_destinasi(array $data): string
{
    $folder = __DIR__ . '/../assets/img/';
    $url    = '../assets/img/';

    if (!empty($data['gambar']) && is_file($folder . $data['gambar'])) {
        return $url . rawurlencode($data['gambar']);
    }

    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '_', $data['nama_destinasi']), '_'));
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (is_file($folder . $slug . '.' . $ext)) {
            return $url . $slug . '.' . $ext;
        }
    }

    return $url . 'default.jpg';
}

// Ambil ID destinasi dari URL (contoh: detail_wisata.php?id=1)
$id_destinasi = (int)($_GET['id'] ?? 0);

if ($id_destinasi <= 0) {
    header("Location: index.php");
    exit;
}

// Ambil data detail destinasi dari database
$stmt_dest = mysqli_prepare($koneksi, "SELECT * FROM destinasi WHERE id_destinasi = ?");
mysqli_stmt_bind_param($stmt_dest, "i", $id_destinasi);
mysqli_stmt_execute($stmt_dest);
$result_dest = mysqli_stmt_get_result($stmt_dest);
$destinasi   = mysqli_fetch_assoc($result_dest);

if (!$destinasi) {
    die("Destinasi wisata tidak ditemukan. <a href='index.php'>Kembali ke Beranda</a>");
}

// Proses simpan ulasan baru ke tabel `ulasan`
$pesan_ulasan = "";
$tipe_pesan   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_ulasan'])) {
    $nama_pengunjung = trim($_POST['nama_pengunjung'] ?? '');
    $rating          = (int)($_POST['rating'] ?? 5);
    $komentar        = trim($_POST['komentar'] ?? '');

    if ($nama_pengunjung !== '' && $komentar !== '' && $rating >= 1 && $rating <= 5) {
        $stmt_insert = mysqli_prepare(
            $koneksi,
            "INSERT INTO ulasan (id_destinasi, nama_pengunjung, rating, komentar) VALUES (?, ?, ?, ?)"
        );

        if ($stmt_insert) {
            mysqli_stmt_bind_param($stmt_insert, "isis", $id_destinasi, $nama_pengunjung, $rating, $komentar);
            if (mysqli_stmt_execute($stmt_insert)) {
                $pesan_ulasan = "Terima kasih! Ulasan Anda berhasil dikirim.";
                $tipe_pesan   = "success";
            } else {
                $pesan_ulasan = "Gagal mengirim ulasan: " . mysqli_error($koneksi);
                $tipe_pesan   = "danger";
            }
            mysqli_stmt_close($stmt_insert);
        } else {
            $pesan_ulasan = "Tabel ulasan belum siap. Pastikan Anda sudah membuat tabel ulasan di database.";
            $tipe_pesan   = "danger";
        }
    } else {
        $pesan_ulasan = "Harap lengkapi nama, rating, dan komentar Anda.";
        $tipe_pesan   = "danger";
    }
}

// Hitung rata-rata rating & total ulasan dari database
$stmt_avg = mysqli_prepare(
    $koneksi,
    "SELECT COUNT(*) AS total, COALESCE(AVG(rating), 0) AS rata FROM ulasan WHERE id_destinasi = ?"
);
mysqli_stmt_bind_param($stmt_avg, "i", $id_destinasi);
mysqli_stmt_execute($stmt_avg);
$stat_ulasan  = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_avg));
$total_ulasan = (int)($stat_ulasan['total'] ?? 0);
$rata_rating  = number_format((float)($stat_ulasan['rata'] ?? 0), 1);

// Ambil 5 ulasan terbaru untuk destinasi ini
$stmt_list = mysqli_prepare(
    $koneksi,
    "SELECT * FROM ulasan WHERE id_destinasi = ? ORDER BY tanggal DESC LIMIT 5"
);
mysqli_stmt_bind_param($stmt_list, "i", $id_destinasi);
mysqli_stmt_execute($stmt_list);
$query_ulasan = mysqli_stmt_get_result($stmt_list);

// Ambil 4 destinasi lainnya sebagai rekomendasi
$stmt_lain = mysqli_prepare(
    $koneksi,
    "SELECT * FROM destinasi WHERE id_destinasi != ? ORDER BY RAND() LIMIT 4"
);
mysqli_stmt_bind_param($stmt_lain, "i", $id_destinasi);
mysqli_stmt_execute($stmt_lain);
$query_lain = mysqli_stmt_get_result($stmt_lain);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($destinasi['nama_destinasi']); ?> - Wisata Purbalingga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #D0D8CA;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: white;
            padding: 15px 7%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
        }

        .navbar-brand {
            color: #07552e;
            font-weight: bold;
            font-size: 23px;
        }

        .nav-link {
            color: #173d29;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #168b43;
        }

        /* BREADCRUMB */
        .breadcrumb-bar {
            padding: 18px 7% 0;
        }

        .breadcrumb-bar a {
            color: #07552e;
            text-decoration: none;
            font-weight: 600;
        }

        .breadcrumb-bar a:hover {
            text-decoration: underline;
        }

        /* DETAIL UTAMA */
        .detail-section {
            padding: 25px 7% 45px;
        }

        .detail-card {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .1);
        }

        .detail-img {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }

        .detail-content {
            padding: 30px;
        }

        .badge-kategori {
            display: inline-block;
            background: #e5f5e9;
            color: #07552e;
            font-size: 13px;
            font-weight: bold;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 12px;
        }

        .detail-title {
            color: #07552e;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .rating-summary {
            color: #f5a623;
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .rating-summary span {
            color: #555;
            font-weight: normal;
            font-size: 14px;
        }

        .detail-deskripsi {
            color: #444;
            line-height: 1.7;
            font-size: 15px;
            margin-bottom: 24px;
        }

        .info-box {
            background: #f4faf5;
            border: 1px solid #d9ebd9;
            border-radius: 14px;
            padding: 18px 20px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-icon {
            font-size: 18px;
            min-width: 24px;
        }

        .info-label {
            color: #07552e;
            font-weight: bold;
            display: block;
            font-size: 13px;
        }

        .info-value {
            color: #444;
        }

        .btn-wisata {
            background: #168b43;
            color: white;
            padding: 11px 24px;
            border-radius: 30px;
            border: none;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            transition: .3s;
        }

        .btn-wisata:hover {
            background: #07552e;
            color: white;
        }

        .btn-outline-wisata {
            background: transparent;
            color: #168b43;
            border: 2px solid #168b43;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: .3s;
        }

        .btn-outline-wisata:hover {
            background: #168b43;
            color: white;
        }

        /* BAGIAN ULASAN */
        .ulasan-section {
            padding: 45px 7%;
            background: linear-gradient(180deg, #e2f2e5, #f1f8f2);
        }

        .section-title {
            color: #07552e;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .ulasan-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
        }

        .ulasan-item {
            background: white;
            border-radius: 14px;
            padding: 18px 20px;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .06);
            border-left: 4px solid #168b43;
        }

        .ulasan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 5px;
        }

        .ulasan-nama {
            color: #07552e;
            font-weight: bold;
            font-size: 16px;
            margin: 0;
        }

        .ulasan-tanggal {
            color: #777;
            font-size: 12px;
        }

        .ulasan-bintang {
            color: #f5a623;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .ulasan-komentar {
            color: #444;
            font-size: 14px;
            margin: 0;
            line-height: 1.5;
        }

        /* DESTINASI LAINNYA */
        .other-section {
            padding: 45px 7%;
        }

        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .1);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            height: 180px;
            object-fit: cover;
        }

        .card-body {
            display: flex;
            flex-direction: column;
        }

        .card-body .btn {
            margin-top: auto;
            align-self: flex-start;
        }

        /* FOOTER */
        footer {
            background: #064326;
            color: white;
            padding: 45px 7% 25px;
            margin-top: auto;
        }

        .footer-brand {
            font-weight: bold;
            font-size: 22px;
            margin-bottom: 12px;
        }

        .footer-title {
            font-weight: bold;
            font-size: 15px;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
            color: #e2f2e5;
        }

        .footer-text {
            color: #d7e5dc;
            font-size: 14px;
            line-height: 1.6;
            max-width: 380px;
        }

        .footer-links,
        .footer-contact {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li,
        .footer-contact li {
            margin-bottom: 9px;
            font-size: 14px;
            color: #d7e5dc;
        }

        .footer-links a {
            color: #d7e5dc;
            text-decoration: none;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: #ffffff;
            padding-left: 4px;
        }

        .footer-divider {
            border-color: rgba(255, 255, 255, 0.18);
            margin: 30px 0 18px;
        }

        .footer-bottom {
            text-align: center;
            font-size: 13px;
            color: #cfe0d5;
        }

        @media (max-width: 768px) {
            .detail-img {
                height: 260px;
            }

            .detail-content {
                padding: 22px 18px;
            }

            .detail-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                🌿 Wisata Purbalingga
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#destinasi">Destinasi Wisata</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ulasan.php">Ulasan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#tentang">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- BREADCRUMB -->
    <div class="breadcrumb-bar">
        <a href="index.php">← Kembali ke Beranda</a>
    </div>

    <!-- DETAIL DESTINASI -->
    <section class="detail-section">
        <div class="detail-card">
            <div class="row g-0">
                <div class="col-lg-6">
                    <img
                        src="<?= htmlspecialchars(gambar_destinasi($destinasi)); ?>"
                        alt="<?= htmlspecialchars($destinasi['nama_destinasi']); ?>"
                        class="detail-img"
                        onerror="this.onerror=null; this.src='../assets/img/default.jpg';"
                    >
                </div>

                <div class="col-lg-6">
                    <div class="detail-content">
                        <?php if (!empty($destinasi['kategori'])) { ?>
                            <span class="badge-kategori">
                                🍃 <?= htmlspecialchars($destinasi['kategori']); ?>
                            </span>
                        <?php } ?>

                        <h1 class="detail-title">
                            <?= htmlspecialchars($destinasi['nama_destinasi']); ?>
                        </h1>

                        <div class="rating-summary">
                            ★ <?= $rata_rating; ?> / 5.0
                            <span>(<?= $total_ulasan; ?> ulasan pengunjung)</span>
                        </div>

                        <p class="detail-deskripsi">
                            <?= nl2br(htmlspecialchars($destinasi['deskripsi'] ?? 'Informasi deskripsi destinasi wisata Purbalingga.')); ?>
                        </p>

                        <!-- INFO LENGKAP -->
                        <div class="info-box mb-4">
                            <div class="info-item">
                                <span class="info-icon">📍</span>
                                <div>
                                    <span class="info-label">Alamat Lengkap</span>
                                    <span class="info-value">
                                        <?= htmlspecialchars($destinasi['alamat'] ?? $destinasi['lokasi'] ?? 'Kabupaten Purbalingga, Jawa Tengah'); ?>
                                    </span>
                                </div>
                            </div>

                            <div class="info-item">
                                <span class="info-icon">🎟️</span>
                                <div>
                                    <span class="info-label">Harga Tiket Masuk (HTM)</span>
                                    <span class="info-value">
                                        <?php
                                        if (!empty($destinasi['harga_tiket'])) {
                                            echo htmlspecialchars($destinasi['harga_tiket']);
                                        } elseif (!empty($destinasi['htm'])) {
                                            echo htmlspecialchars($destinasi['htm']);
                                        } else {
                                            echo 'Cek langsung di lokasi wisata';
                                        }
                                        ?>
                                    </span>
                                </div>
                            </div>

                            <div class="info-item">
                                <span class="info-icon">🕒</span>
                                <div>
                                    <span class="info-label">Jam Operasional</span>
                                    <span class="info-value">
                                        <?= htmlspecialchars($destinasi['jam_buka'] ?? '08.00 – 17.00 WIB'); ?>
                                    </span>
                                </div>
                            </div>

                            <?php if (!empty($destinasi['fasilitas'])) { ?>
                                <div class="info-item">
                                    <span class="info-icon">✨</span>
                                    <div>
                                        <span class="info-label">Fasilitas</span>
                                        <span class="info-value">
                                            <?= htmlspecialchars($destinasi['fasilitas']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                        <a href="#ulasan" class="btn-wisata">
                            💬 Tulis Ulasan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BAGIAN ULASAN PENGUNJUNG -->
    <section class="ulasan-section" id="ulasan">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h2 class="section-title mb-0">
                💬 Ulasan Pengunjung (<?= $total_ulasan; ?>)
            </h2>
            <a href="ulasan.php?destinasi=<?= $id_destinasi; ?>" class="btn-outline-wisata">
                Lihat Semua di Halaman Ulasan →
            </a>
        </div>

        <div class="row g-4">
            <!-- Form Tambah Ulasan -->
            <div class="col-lg-5">
                <div class="ulasan-card">
                    <h5 style="color:#07552e; font-weight:bold;" class="mb-3">Tulis Ulasan Anda</h5>

                    <?php if ($pesan_ulasan !== '') { ?>
                        <div class="alert alert-<?= htmlspecialchars($tipe_pesan); ?> py-2">
                            <?= htmlspecialchars($pesan_ulasan); ?>
                        </div>
                    <?php } ?>

                    <form action="detail_wisata.php?id=<?= $id_destinasi; ?>#ulasan" method="POST">
                        <div class="mb-3">
                            <label for="nama_pengunjung" class="form-label fw-semibold">Nama Anda</label>
                            <input
                                type="text"
                                name="nama_pengunjung"
                                id="nama_pengunjung"
                                class="form-control"
                                placeholder="Contoh: Budi Santoso"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="rating" class="form-label fw-semibold">Rating</label>
                            <select name="rating" id="rating" class="form-select" required>
                                <option value="5">⭐⭐⭐⭐⭐ (5/5 - Sangat Bagus)</option>
                                <option value="4">⭐⭐⭐⭐ (4/5 - Bagus)</option>
                                <option value="3">⭐⭐⭐ (3/5 - Cukup)</option>
                                <option value="2">⭐⭐ (2/5 - Kurang)</option>
                                <option value="1">⭐ (1/5 - Buruk)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="komentar" class="form-label fw-semibold">Komentar</label>
                            <textarea
                                name="komentar"
                                id="komentar"
                                rows="4"
                                class="form-control"
                                placeholder="Ceritakan pengalaman Anda di <?= htmlspecialchars($destinasi['nama_destinasi']); ?>..."
                                required
                            ></textarea>
                        </div>

                        <button type="submit" name="kirim_ulasan" class="btn-wisata w-100">
                            Kirim Ulasan →
                        </button>
                    </form>
                </div>
            </div>

            <!-- Daftar 5 Ulasan Terbaru -->
            <div class="col-lg-7">
                <?php if ($query_ulasan && mysqli_num_rows($query_ulasan) > 0) { ?>
                    <?php while ($u = mysqli_fetch_assoc($query_ulasan)) { ?>
                        <div class="ulasan-item">
                            <div class="ulasan-header">
                                <h6 class="ulasan-nama"><?= htmlspecialchars($u['nama_pengunjung']); ?></h6>
                                <span class="ulasan-tanggal">
                                    <?= date('d M Y, H:i', strtotime($u['tanggal'])); ?>
                                </span>
                            </div>

                            <div class="ulasan-bintang">
                                <?= str_repeat('★', (int)$u['rating']) . str_repeat('☆', 5 - (int)$u['rating']); ?>
                            </div>

                            <p class="ulasan-komentar">
                                <?= nl2br(htmlspecialchars($u['komentar'])); ?>
                            </p>
                        </div>
                    <?php } ?>

                    <?php if ($total_ulasan > 5) { ?>
                        <div class="text-center mt-3">
                            <a href="ulasan.php?destinasi=<?= $id_destinasi; ?>" class="btn-outline-wisata">
                                Tampilkan Semua <?= $total_ulasan; ?> Ulasan →
                            </a>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="ulasan-card text-center text-muted py-5">
                        Belum ada ulasan untuk destinasi ini. Jadilah yang pertama memberikan ulasan!
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- REKOMENDASI DESTINASI LAINNYA -->
    <?php if ($query_lain && mysqli_num_rows($query_lain) > 0) { ?>
        <section class="other-section">
            <h2 class="section-title">Destinasi Wisata Lainnya</h2>

            <div class="row g-4">
                <?php while ($lain = mysqli_fetch_assoc($query_lain)) { ?>
                    <div class="col-md-3">
                        <div class="card h-100">
                            <img
                                src="<?= htmlspecialchars(gambar_destinasi($lain)); ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($lain['nama_destinasi']); ?>"
                                onerror="this.onerror=null; this.src='../assets/img/default.jpg';"
                            >
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($lain['nama_destinasi']); ?></h5>
                                <p class="card-text">
                                    <?= htmlspecialchars($lain['deskripsi'] ?? 'Informasi destinasi wisata Purbalingga.'); ?>
                                </p>
                                <a href="detail_wisata.php?id=<?= (int)$lain['id_destinasi']; ?>" class="btn btn-success">
                                    Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    <?php } ?>

    <!-- FOOTER -->
    <footer id="kontak">
        <div class="container-fluid p-0">
            <div class="row g-4">
                <div class="col-lg-5 col-md-6">
                    <h5 class="footer-brand">🌿 Wisata Purbalingga</h5>
                    <p class="footer-text">
                        Jelajahi dan kenali keindahan wisata Purbalingga. Temukan berbagai
                        destinasi alam, budaya, sejarah, hingga wisata keluarga terbaik di
                        Kabupaten Purbalingga.
                    </p>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">MENU NAVIGASI</h6>
                    <ul class="footer-links">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="index.php#destinasi">Destinasi Wisata</a></li>
                        <li><a href="index.php#kategori">Kategori</a></li>
                        <li><a href="ulasan.php">Ulasan</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-12">
                    <h6 class="footer-title">HUBUNGI KAMI</h6>
                    <ul class="footer-contact">
                        <li>📍 Kabupaten Purbalingga, Jawa Tengah</li>
                        <li>📧 info@wisatapurbalingga.id</li>
                        <li>📞 +62 812-3456-7890</li>
                        <li>🕒 Senin – Minggu, 08.00 – 17.00 WIB</li>
                    </ul>
                </div>
            </div>

            <hr class="footer-divider">

            <div class="footer-bottom">
                <p class="mb-0">&copy; 2026 Wisata Purbalingga. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>