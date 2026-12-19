<?php
session_start();

if (empty($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../index.php");
    exit;
}

require_once '../koneksi.php';

// Inisialisasi variabel
$pesan = "";

/**
 * Menentukan gambar untuk tiap destinasi.
 * Urutan pencarian:
 * 1. Nama file dari kolom `gambar` di database (jika filenya ada)
 * 2. Nama file otomatis dari nama destinasi, contoh: owabong.jpg
 * 3. default.jpg sebagai cadangan
 */
function gambar_destinasi(array $data): string
{
    $folder = __DIR__ . '/../assets/img/';
    $url    = '../assets/img/';

    // 1. Pakai nama file dari database jika filenya ada
    if (!empty($data['gambar']) && is_file($folder . $data['gambar'])) {
        return $url . rawurlencode($data['gambar']);
    }

    // 2. Coba nama file otomatis dari nama destinasi
    $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '_', $data['nama_destinasi']), '_'));
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (is_file($folder . $slug . '.' . $ext)) {
            return $url . $slug . '.' . $ext;
        }
    }

    // 3. Gambar cadangan
    return $url . 'default.jpg';
}

// Query destinasi wisata populer
$query_populer = mysqli_query($koneksi, "
    SELECT * FROM destinasi
    WHERE nama_destinasi IN (
        'Owabong',
        'Purbasari Pancuran Mas',
        'D''Las Serang',
        'Situ Tirta Marta'
    )
    ORDER BY FIELD(
        nama_destinasi,
        'Owabong',
        'Purbasari Pancuran Mas',
        'D''Las Serang',
        'Situ Tirta Marta'
    )
");

// Query Rekomendasi Wisata
$query_rekomendasi= mysqli_query($koneksi,"
    SELECT * FROM destinasi
    WHERE nama_destinasi IN (
        'Puncak Bukit Beser',
        'Sanggaluri Park',
        'Goa Lawa Siwarak',
        'Curug Duwur'
    )
    ORDER BY FIELD(
        nama_destinasi,
        'Puncak Bukit Beser',
        'Sanggaluri Park',
        'Goa Lawa Siwarak',
        'Curug Duwur'
    )
");

// Periksa query
if (!$query_populer || !$query_rekomendasi) {
    die("Query database gagal: " . mysqli_error($koneksi));
}

//PROSES PENCARIAN DESTINASI
$query_cari = null;
$kata_kunci = trim($_GET['cari'] ?? '');

if ($kata_kunci !== '') {
    $keyword = "%" . $kata_kunci . "%";

    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT * FROM destinasi
         WHERE nama_destinasi LIKE ?
         ORDER BY nama_destinasi ASC"
    );

    mysqli_stmt_bind_param($stmt, "s", $keyword);
    mysqli_stmt_execute($stmt);

    $query_cari = mysqli_stmt_get_result($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Wisata Purbalingga</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #D0D8CA;
        }

        .navbar {
            background: white;
            padding: 15px 7%;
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

        .hero {
            min-height: 430px;
            background:
                linear-gradient(90deg, rgba(0,0,0,.65), transparent),
                url('../assets/img/bukit - mertelu.jpg') center/cover;
            display: flex;
            align-items: center;
            padding: 60px 8%;
            color: white;
        }

        .hero h1 {
            font-size: 55px;
            font-weight: bold;
        }
        /* FITUR PENCARIAN */
        .hero-content {
            width: 100%;
            flex: 1;
            min-width: 0;
        }

        .search-box {
            display: flex;
            width: 100%;
            max-width: 100%;
            margin: 0 0 25px 0;
            background: white;
            padding: 6px;
            border-radius: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,.2);
        }

        .search-box input {
            flex: 1;
            border: none;
            outline: none;
            padding: 10px 15px;
            border-radius: 30px;
            }

        .search-box button {
            border: none;
            background: #168b43;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
        }

        .search-box button:hover {
            background: #07552e;
         }
            /* Tulisan Purbalingga Explore */
        .hero {
            position: relative;
        }

        .hero-slogan {
            position: absolute;
            right: 6%;
            bottom: 18%;
            color: white;
            font-family: cursive;
            font-size: 32px;
            font-weight: bold;
            font-style: italic;
            text-align: center;
            line-height: 1.2;
            text-shadow: 2px 3px 5px rgba(0, 0, 0, 0.7);
            transform: rotate(-15deg);
            z-index: 2;
         }

        .hero-slogan span {
            display: block;
            font-size: 38px;
        }

        .btn-wisata {
            background: #168b43;
            color: white;
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-wisata:hover {
            background: #07552e;
            color: white;
        }

        .section {
            padding: 45px 7%;
        }

        .section-title {
            color: #07552e;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,.1);
            transition: .3s;

        }
        /* Merapikan isi kartu destinasi */
        .card-body {
            display: flex;
            flex-direction: column;
        }

        .card-body .btn {
            margin-top: auto;
            align-self: flex-start;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            height: 220px;
            object-fit: cover;
        }
        /* BAGIAN KATEGORI WISATA */
        .kategori-section {
            padding: 45px 7%;
            background: linear-gradient(180deg, #e2f2e5, #f1f8f2);
        
        }

        .kategori-heading {
            text-align: center;
            color: #07552e;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .kategori-subtitle {
            text-align: center;
            color: #666;
            margin-top: -18px;
            margin-bottom: 30px;
        }

        .kategori-card {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 15px;
            padding: 18px 15px;
            background: white;
            border: none;
            border-radius: 18px;
            min-height: 125px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
            transition: .3s;
        }

        .kategori-link {
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }

        .kategori-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,.12);
        }

        .kategori-icon {
            width: 75px;
            height: 75px;
            min-width: 75px;
            border-radius: 50%;
            background: #e5f5e9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
        }

        .kategori-info {
            flex: 1;
        }

        .kategori-info h5 {
            color: #07552e;
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .kategori-info p {
            color: #555;
            font-size: 13px;
            margin-bottom: 0;
            line-height: 1.5;
        }

        .kategori-arrow {
            color: #168b43;
            font-size: 22px;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .kategori-section {
                padding: 35px 5%;
            }

            .kategori-card {
                min-height: 110px;
            }

            .kategori-icon {
                width: 60px;
                height: 60px;
                min-width: 60px;
                font-size: 29px;
    }
}

        footer {
    background: #064326;
    color: white;
    padding: 45px 7% 25px;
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
            .hero h1 {
                font-size: 36px;
            }

            .hero {
                min-height: 350px;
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
                        <a class="nav-link" href="#destinasi">Destinasi Wisata</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#kategori">Kategori</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang Kami</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">Logout</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- PESAN -->
    <?php if (!empty($pesan)) { ?>
        <div class="container mt-3">
            <div class="alert alert-info">
                <?= htmlspecialchars($pesan); ?>
            </div>
        </div>
    <?php } ?>

    <!-- HERO -->
    <section class="hero">

     <div class="hero-content">

        <!-- FORM PENCARIAN -->
        <form action="index.php" method="GET" class="search-box">
            <input
                type="text"
                name="cari"
                placeholder="Cari tempat wisata..."
                value="<?= htmlspecialchars($_GET['cari'] ?? ''); ?>"
            >

            <button type="submit">
                🔍 Cari
            </button>
        </form>

        <h1>Jelajahi Keindahan<br>Purbalingga</h1>

        <p>
            Temukan destinasi wisata menarik dan nikmati keindahan alamnya!
        </p>

        <a href="#destinasi" class="btn-wisata">
            Jelajahi Wisata →
        </a>

    </div>
            <div class="hero-slogan">
                Purbalingga
                <span>Explore!</span>
            </div>

    </section>
    <!-- HASIL PENCARIAN -->
    <?php if ($kata_kunci !== '') { ?>

    <section class="section" id="hasil-pencarian">

        <h2 class="section-title">
            Hasil Pencarian: <?= htmlspecialchars($kata_kunci); ?>
        </h2>

        <div class="row g-4">

            <?php if (mysqli_num_rows($query_cari) > 0) { ?>

                <?php while ($data = mysqli_fetch_assoc($query_cari)) { ?>

                    <div class="col-md-3">

                        <div class="card h-100">

                            <img
                                src="<?= htmlspecialchars(gambar_destinasi($data)); ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($data['nama_destinasi']); ?>"
                            >

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?php
                                    $nama_tampil = $data['nama_destinasi'];

                                    if ($nama_tampil == 'Taman Sanggaluri') {
                                        $nama_tampil = 'Sanggaluri Park';
                                    }

                                    echo htmlspecialchars($nama_tampil);
                                    ?>
                                </h5>

                                <p class="card-text">
                                    <?= htmlspecialchars($data['deskripsi'] ?? 'Informasi destinasi wisata Purbalingga.'); ?>
                                </p>

                                <a
                                    href="detail.php?id=<?= (int)$data['id_destinasi']; ?>"
                                    class="btn btn-success">
                                    Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="col-12">
                    <p>Maaf, destinasi wisata yang kamu cari belum ditemukan.</p>
                </div>

            <?php } ?>

        </div>

    </section>

<?php } ?>
     <!-- KATEGORI WISATA -->
    <section class="kategori-section" id="kategori">
        <div class="container-fluid">
            <h2 class="kategori-heading">
                🍃 Kategori Wisata
            </h2>

            <p class="kategori-subtitle">
                Pilih kategori wisata sesuai minat Anda
            </p>

            <div class="row g-3">

                <!-- WISATA ALAM -->
                <div class="col-lg-3 col-md-6">
                    <a href="kategori.php?kategori=alam" class="kategori-link">
                        <div class="card kategori-card">
                            <div class="kategori-icon">🏞️</div>
                            <div class="kategori-info">
                                <h5>Wisata Alam</h5>
                                <p>Menikmati keindahan alam Purbalingga.</p>
                            </div>
                            <span class="kategori-arrow">➜</span>
                        </div>
                    </a>
                </div>

                <!-- WISATA BUDAYA -->
                <div class="col-lg-3 col-md-6">
                    <a href="kategori.php?kategori=budaya" class="kategori-link">
                        <div class="card kategori-card">
                            <div class="kategori-icon" style="background:#fff0d9;">🏛️</div>
                            <div class="kategori-info">
                                <h5>Wisata Budaya</h5>
                                <p>Mengenal tradisi dan kebudayaan lokal.</p>
                            </div>
                            <span class="kategori-arrow">➜</span>
                        </div>
                    </a>
                </div>

                <!-- WISATA SEJARAH -->
                <div class="col-lg-3 col-md-6">
                    <a href="kategori.php?kategori=sejarah" class="kategori-link">
                        <div class="card kategori-card">
                            <div class="kategori-icon" style="background:#fff1dc;">🏯</div>
                            <div class="kategori-info">
                                <h5>Wisata Sejarah</h5>
                                <p>Mengenal sejarah dan peninggalan masa lalu.</p>
                            </div>
                            <span class="kategori-arrow">➜</span>
                        </div>
                    </a>
                </div>

                <!-- WISATA KELUARGA -->
                <div class="col-lg-3 col-md-6">
                    <a href="kategori.php?kategori=keluarga" class="kategori-link">
                        <div class="card kategori-card">
                            <div class="kategori-icon" style="background:#e3f4ff;">👨‍👩‍👧‍👦</div>
                            <div class="kategori-info">
                                <h5>Wisata Keluarga</h5>
                                <p>Menikmati wisata bersama keluarga.</p>
                            </div>
                            <span class="kategori-arrow">➜</span>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- DESTINASI POPULER -->
    <section class="section" id="destinasi">

        <h2 class="section-title">Destinasi Wisata Populer</h2>

        <div class="row g-4">

            <?php if (mysqli_num_rows($query_populer) > 0) { ?>

                <?php while ($data = mysqli_fetch_assoc($query_populer)) { ?>

                    <div class="col-md-3">

                        <div class="card h-100">

                            <img
                                src="<?= htmlspecialchars(gambar_destinasi($data)); ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($data['nama_destinasi']); ?>"
                                onerror="this.onerror=null; this.src='../assets/img/dLas_serang.jpg';"
                            >

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?= htmlspecialchars($data['nama_destinasi']); ?>
                                </h5>

                                <p class="card-text">
                                    <?= htmlspecialchars($data['deskripsi'] ?? 'Informasi destinasi wisata Purbalingga.'); ?>
                                </p>

                                <a
                                    href="detail.php?id=<?= (int)$data['id_destinasi']; ?>"
                                    class="btn btn-success">
                                    Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="col-12">
                    <p>Belum ada data destinasi populer.</p>
                </div>

            <?php } ?>

        </div>

    </section>


    <!-- Rekomendasi Wisata -->
    <section class="section">

        <h2 class="section-title">Rekomendasi Wisata</h2>

        <div class="row g-4">

            <?php if (mysqli_num_rows($query_rekomendasi) > 0) { ?>

                <?php while ($data = mysqli_fetch_assoc($query_rekomendasi)) { ?>

                    <div class="col-md-3">

                        <div class="card h-100">

                            <img
                                src="<?= htmlspecialchars(gambar_destinasi($data)); ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($data['nama_destinasi']); ?>"
                                onerror="this.onerror=null; this.src='../assets/img/dLas_serang.jpg';"
                            >

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?= htmlspecialchars($data['nama_destinasi']); ?>
                                </h5>

                                <p class="card-text">
                                    <?= htmlspecialchars($data['deskripsi'] ?? 'Informasi destinasi wisata Purbalingga.'); ?>
                                </p>

                                <a
                                    href="detail.php?id=<?= (int)$data['id_destinasi']; ?>"
                                    class="btn btn-success">
                                    Selengkapnya
                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="col-12">
                    <p>Belum ada Rekomendasi Wisata.</p>
                </div>

            <?php } ?>

        </div>

    </section>

    <!-- TENTANG KAMI -->
    <section class="section" id="tentang">

        <h2 class="section-title">Tentang Kami</h2>

        <p>
            Wisata Purbalingga merupakan website informasi pariwisata
            yang membantu pengunjung mengenal berbagai destinasi wisata
            menarik di Kabupaten Purbalingga.
        </p>

    </section>

    <!-- FOOTER -->
<footer id="kontak">
    <div class="container-fluid p-0">
        <div class="row g-4">

            <!-- Kolom 1: Brand & Deskripsi -->
            <div class="col-lg-5 col-md-6">
                <h5 class="footer-brand">🌿 Wisata Purbalingga</h5>
                <p class="footer-text">
                    Jelajahi dan kenali keindahan wisata Purbalingga. Temukan berbagai
                    destinasi alam, budaya, sejarah, hingga wisata keluarga terbaik di
                    Kabupaten Purbalingga.
                </p>
            </div>

            <!-- Kolom 2: Menu Navigasi -->
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title">MENU NAVIGASI</h6>
                <ul class="footer-links">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="#destinasi">Destinasi Wisata</a></li>
                    <li><a href="#kategori">Kategori</a></li>
                    <li><a href="#tentang">Tentang Kami</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Hubungi Kami -->
            <div class="col-lg-4 col-md-12">
                <h6 class="footer-title">HUBUNGI KAMI</h6>
                <ul class="footer-contact">
                    <li>📍 Kabupaten Banjarnegara, Jawa Tengah</li>
                    <li>📧 infovissilmidwianitaauliah@gmail.com</li>
                    <li>📞 +62 821-3413-3794</li>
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