
<?php
include '../koneksi.php';

// Mengambil kategori dari URL
$kategori = strtolower(trim($_GET['kategori'] ?? ''));

// Daftar kategori
$daftar_kategori = [
    'alam' => [
        'nama' => 'Wisata Alam',
        'ikon' => '🏞️',
        'deskripsi' => 'Nikmati keindahan alam dan suasana asri Purbalingga.',
        'kategori_db' => 'Wisata Alam'
    ],
    'budaya' => [
        'nama' => 'Wisata Budaya',
        'ikon' => '🏛️',
        'deskripsi' => 'Kenali tradisi, kesenian, dan kebudayaan lokal.',
        'kategori_db' => 'Wisata Budaya'
    ],
    'sejarah' => [
        'nama' => 'Wisata Sejarah',
        'ikon' => '🏯',
        'deskripsi' => 'Jelajahi tempat bersejarah dan peninggalan masa lalu.',
        'kategori_db' => 'Wisata Sejarah'
    ],
    'keluarga' => [
        'nama' => 'Wisata Keluarga',
        'ikon' => '👨‍👩‍👧‍👦',
        'deskripsi' => 'Temukan tempat wisata menarik untuk dikunjungi bersama keluarga.',
        'kategori_db' => 'Wisata Keluarga'
    ]
];

// Memeriksa kategori
if (!isset($daftar_kategori[$kategori])) {
    header("Location: index.php");
    exit;
}

$info = $daftar_kategori[$kategori];

// Mengambil destinasi berdasarkan kategori database
$sql = "SELECT * FROM destinasi
        WHERE kategori = ?
        ORDER BY nama_destinasi ASC";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    die("Query gagal: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "s", $info['kategori_db']);
mysqli_stmt_execute($stmt);

$query_destinasi = mysqli_stmt_get_result($stmt);

// Fungsi gambar destinasi
function gambar_destinasi(array $data): string
{
    $folder = __DIR__ . '/../assets/img/';
    $url = '../assets/img/';

    if (
        !empty($data['gambar']) &&
        is_file($folder . $data['gambar'])
    ) {
        return $url . rawurlencode($data['gambar']);
    }

    $slug = strtolower(trim(
        preg_replace('/[^a-z0-9]+/i', '_', $data['nama_destinasi']),
        '_'
    ));

    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (is_file($folder . $slug . '.' . $ext)) {
            return $url . $slug . '.' . $ext;
        }
    }

    return $url . 'default.jpg';
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($info['nama']); ?> | Wisata Purbalingga</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #D0D8CA;
        }

        /* NAVBAR */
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

        /* HEADER KATEGORI */
        .kategori-hero {
            background: linear-gradient(
                90deg,
                rgba(0, 50, 25, .85),
                rgba(0, 80, 40, .55)
            );
            padding: 65px 7%;
            color: white;
            text-align: center;
        }

        .kategori-hero h1 {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .kategori-hero p {
            font-size: 16px;
            margin-bottom: 0;
        }

        .kategori-icon {
            font-size: 55px;
            margin-bottom: 10px;
        }

        /* BAGIAN DESTINASI */
        .section {
            padding: 45px 7%;
        }

        .section-title {
            color: #07552e;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .section-subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        /* KARTU DESTINASI */
        .card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,.1);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            height: 220px;
            object-fit: cover;
        }

        .card-body {
            display: flex;
            flex-direction: column;
        }

        .card-title {
            color: #07552e;
            font-weight: bold;
        }

        .card-text {
            color: #555;
            font-size: 14px;
        }

        .card-body .btn {
            margin-top: auto;
            align-self: flex-start;
            background: #168b43;
            border: none;
            border-radius: 25px;
            padding: 9px 20px;
        }

        .card-body .btn:hover {
            background: #07552e;
        }

        /* TOMBOL KEMBALI */
        .btn-kembali {
            display: inline-block;
            background: #168b43;
            color: white;
            text-decoration: none;
            padding: 11px 23px;
            border-radius: 25px;
            margin-top: 30px;
        }

        .btn-kembali:hover {
            background: #07552e;
            color: white;
        }

        /* JIKA DATA KOSONG */
        .kosong {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        .kosong h4 {
            color: #07552e;
            font-weight: bold;
        }

        /* FOOTER */
        footer {
            background: #064326;
            color: white;
            padding: 35px 7%;
        }

        @media (max-width: 768px) {
            .kategori-hero h1 {
                font-size: 30px;
            }

            .kategori-hero {
                padding: 45px 5%;
            }

            .section {
                padding: 35px 5%;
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
                    data-bs-toggle="collapse"
                    data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav ms-auto gap-3">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php#destinasi">
                            Destinasi Wisata
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php#kategori">
                            Kategori
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php#tentang">
                            Tentang Kami
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php#kontak">
                            Kontak
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            Logout
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- HEADER KATEGORI -->
    <section class="kategori-hero">

        <div class="kategori-icon">
            <?= $info['ikon']; ?>
        </div>

        <h1><?= htmlspecialchars($info['nama']); ?></h1>

        <p><?= htmlspecialchars($info['deskripsi']); ?></p>

    </section>

    <!-- DAFTAR DESTINASI -->
    <section class="section">

        <h2 class="section-title">
            Daftar <?= htmlspecialchars($info['nama']); ?>
        </h2>

        <p class="section-subtitle">
            Temukan berbagai destinasi wisata sesuai kategori pilihan Anda.
        </p>

        <div class="row g-4">

            <?php if (mysqli_num_rows($query_destinasi) > 0) { ?>

                <?php while ($data = mysqli_fetch_assoc($query_destinasi)) { ?>

                    <div class="col-lg-3 col-md-6">

                        <div class="card h-100">

                            <img
                                src="<?= htmlspecialchars(gambar_destinasi($data)); ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($data['nama_destinasi']); ?>"
                                onerror="this.onerror=null; this.src='../assets/img/default.jpg';"
                            >

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?php
                                    $nama = $data['nama_destinasi'];

                                    if ($nama == 'Taman Sanggaluri') {
                                        $nama = 'Sanggaluri Park';
                                    }

                                    echo htmlspecialchars($nama);
                                    ?>
                                </h5>

                                <p class="card-text">
                                    <?= htmlspecialchars(
                                        $data['deskripsi'] ??
                                        'Informasi destinasi wisata Purbalingga.'
                                    ); ?>
                                </p>

                                <a
                                    href="detail.php?id=<?= (int)$data['id_destinasi']; ?>"
                                    class="btn btn-success">

                                    Selengkapnya →

                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="col-12">

                    <div class="kosong">

                        <div style="font-size:50px;">🌿</div>

                        <h4>Belum Ada Destinasi</h4>

                        <p class="text-muted">
                            Belum terdapat destinasi wisata dalam kategori ini.
                            Silakan kunjungi kategori lainnya.
                        </p>

                    </div>

                </div>

            <?php } ?>

        </div>

        <a href="index.php#kategori" class="btn-kembali">
            ← Kembali ke Kategori
        </a>

    </section>

    <!-- FOOTER -->
    <footer>

        <h5>Wisata Purbalingga</h5>

        <p>Jelajahi dan kenali keindahan wisata Purbalingga.</p>

        <p class="mb-0">
            &copy; 2026 Wisata Purbalingga
        </p>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
