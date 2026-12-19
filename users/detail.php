
<?php
session_start();
include '../koneksi.php';

// Mengambil ID destinasi dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$pesan = "";

// Memeriksa apakah pengguna sudah login
$sudah_login = isset($_SESSION['id_user']) &&
               isset($_SESSION['login']) &&
               $_SESSION['login'] === true;

// Fungsi menentukan gambar destinasi
function gambar_destinasi(array $data): string
{
    $folder = __DIR__ . '/../assets/img/';
    $url = '../assets/img/';

    if (!empty($data['gambar']) && is_file($folder . $data['gambar'])) {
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

// Mengambil data destinasi
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM destinasi WHERE id_destinasi = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

// Mengambil foto tambahan destinasi
$query_foto = mysqli_prepare(
    $koneksi,
    "SELECT nama_foto FROM foto_destinasi
     WHERE id_destinasi = ?
     ORDER BY id_foto ASC"
);

mysqli_stmt_bind_param($query_foto, "i", $id);
mysqli_stmt_execute($query_foto);

$result_foto = mysqli_stmt_get_result($query_foto);

// Memproses ulasan yang dikirim pengunjung
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $data) {

    if (!$sudah_login) {
        header("Location: ../index.php");
        exit;
    }

    $rating = (int) ($_POST['rating'] ?? 0);
    $komentar = trim($_POST['komentar'] ?? '');

    if ($rating < 1 || $rating > 5) {
        $pesan = "Silakan pilih rating antara 1 sampai 5 bintang.";
    } elseif ($komentar === '') {
        $pesan = "Komentar tidak boleh kosong.";
    } else {

        // Mengambil nama pengunjung dari akun yang sedang login
        $nama_pengunjung = $_SESSION['nama'] ?? '';

        // Jika session nama belum tersedia, ambil dari tabel users
        if ($nama_pengunjung === '') {
            $id_user = (int) $_SESSION['id_user'];

            $stmt_user = mysqli_prepare(
                $koneksi,
                "SELECT nama FROM users WHERE id_user = ?"
            );

            mysqli_stmt_bind_param($stmt_user, "i", $id_user);
            mysqli_stmt_execute($stmt_user);

            $result_user = mysqli_stmt_get_result($stmt_user);
            $user = mysqli_fetch_assoc($result_user);

            $nama_pengunjung = $user['nama'] ?? '';
        }

        if ($nama_pengunjung === '') {
            $pesan = "Nama akun tidak ditemukan. Silakan login kembali.";
        } else {

            // INSERT sesuai struktur tabel ulasan
            $stmt_insert = mysqli_prepare(
                $koneksi,
                "INSERT INTO ulasan
                (id_destinasi, nama_pengunjung, rating, komentar)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt_insert,
                "isis",
                $id,
                $nama_pengunjung,
                $rating,
                $komentar
            );

            if (mysqli_stmt_execute($stmt_insert)) {
                header("Location: detail.php?id=" . $id . "&ulasan=berhasil#ulasan");
                exit;
            } else {
                $pesan = "Ulasan gagal dikirim. Silakan coba lagi.";
            }
        }
    }
}

// Menghitung rating rata-rata dan jumlah ulasan
$rating_query = mysqli_prepare(
    $koneksi,
    "SELECT AVG(rating) AS rata_rating,
            COUNT(*) AS jumlah_ulasan
     FROM ulasan
     WHERE id_destinasi = ?"
);

mysqli_stmt_bind_param($rating_query, "i", $id);
mysqli_stmt_execute($rating_query);

$rating_result = mysqli_stmt_get_result($rating_query);
$rating_data = mysqli_fetch_assoc($rating_result);

$rata_rating = $rating_data['rata_rating'] ?? 0;
$jumlah_ulasan = $rating_data['jumlah_ulasan'] ?? 0;

// Mengambil daftar ulasan langsung dari tabel ulasan
$ulasan_query = mysqli_prepare(
    $koneksi,
    "SELECT *
     FROM ulasan
     WHERE id_destinasi = ?
     ORDER BY tanggal DESC"
);

mysqli_stmt_bind_param($ulasan_query, "i", $id);
mysqli_stmt_execute($ulasan_query);

$result_ulasan = mysqli_stmt_get_result($ulasan_query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Wisata - Wisata Purbalingga</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-image:
                linear-gradient(
                    rgba(235, 248, 235, 0.65),
                    rgba(235, 248, 235, 0.75)
                ),
                url('../assets/img/background-wisata.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            color: #304638;
        }

        .navbar {
            background: white;
            padding: 15px 7%;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .navbar-brand {
            color: #07552e;
            font-size: 23px;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: #168b43;
        }

        .detail-container {
            max-width: 1050px;
            margin: 40px auto;
            padding: 0 18px;
        }

        .detail-image {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 22px;
            box-shadow: 0 6px 20px rgba(0,0,0,.12);
        }

        .galeri-destinasi {
            width: 100%;
            margin-bottom: 22px;
        }

        .detail-content {
            background: rgba(248, 252, 249, 0.92);
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        }

        .foto-thumbnail {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 15px;
        }

        .foto-thumbnail img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .foto-thumbnail img:hover {
            border-color: #168b43;
        }

        .kategori-badge {
            background: #e2f3e5;
            color: #07552e;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
        }

        .judul-wisata {
            color: #07552e;
            font-size: 34px;
            font-weight: bold;
            margin-top: 15px;
        }

        .lokasi {
            color: #718078;
        }

        .section-heading {
            color: #07552e;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .info-card {
            background: #f1f8f1;
            border-radius: 15px;
            padding: 20px;
            height: 100%;
        }

        .info-card h6 {
            color: #64806c;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .info-card p {
            color: #07552e;
            font-weight: bold;
            margin-bottom: 0;
        }

        .rating-angka {
            color: #d69b18;
            font-size: 35px;
            font-weight: bold;
        }

        .bintang {
            color: #e3a51b;
            font-size: 20px;
        }

        .ulasan-card {
            background: #f7faf6;
            padding: 20px;
            border-radius: 14px;
            margin-bottom: 15px;
        }

        .form-ulasan {
            background: #f1f8f1;
            padding: 22px;
            border-radius: 15px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 12px;
        }

        .btn-hijau {
            background: #168b43;
            color: white;
            border: none;
            padding: 11px 23px;
            border-radius: 25px;
            text-decoration: none;
        }

        .btn-hijau:hover {
            background: #07552e;
            color: white;
        }

        .btn-kembali {
            display: inline-block;
            background: #e5f3e8;
            color: #07552e;
            padding: 11px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-kembali:hover {
            background: #d2ead8;
            color: #07552e;
        }

        footer {
            background: #064326;
            color: white;
            padding: 28px;
            margin-top: 50px;
        }

        @media (max-width: 768px) {
            .detail-image {
                height: 260px;
            }

            .foto-thumbnail {
                grid-template-columns: repeat(2, 1fr);
            }

            .detail-content {
                padding: 22px;
            }

            .judul-wisata {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a class="navbar-brand text-decoration-none" href="index.php">
        🌿 Wisata Purbalingga
    </a>
</nav>

<div class="detail-container">

    <?php if ($data) { ?>

        <?php if (isset($_GET['ulasan']) && $_GET['ulasan'] === 'berhasil') { ?>
            <div class="alert alert-success">
                Ulasan berhasil dikirim. Terima kasih sudah berbagi pengalaman!
            </div>
        <?php } ?>

        <?php if ($pesan !== '') { ?>
            <div class="alert alert-warning">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php } ?>

        <div class="detail-content">

            <!-- GALERI FOTO DESTINASI -->
            <?php
            $foto_galeri = [];

            while ($foto = mysqli_fetch_assoc($result_foto)) {
                $foto_galeri[] = $foto['nama_foto'];
            }

            $foto_utama = !empty($foto_galeri)
                ? "../assets/img/galeri/" . $foto_galeri[0]
                : gambar_destinasi($data);
            ?>

            <div class="galeri-destinasi">

                <img
                    src="<?= htmlspecialchars($foto_utama); ?>"
                    id="fotoUtama"
                    class="detail-image"
                    alt="<?= htmlspecialchars($data['nama_destinasi']); ?>"
                >

                <?php if (!empty($foto_galeri)) { ?>
                    <div class="foto-thumbnail">

                        <?php foreach ($foto_galeri as $foto) { ?>
                            <img
                                src="../assets/img/galeri/<?= htmlspecialchars($foto); ?>"
                                onclick="gantiFoto(this)"
                                alt="Foto wisata"
                            >
                        <?php } ?>

                    </div>
                <?php } ?>

            </div>

            <span class="kategori-badge">
                <?= htmlspecialchars($data['kategori'] ?? 'Wisata'); ?>
            </span>

            <h1 class="judul-wisata">
                <?= htmlspecialchars($data['nama_destinasi']); ?>
            </h1>

            <p class="lokasi">
                📍 <?= htmlspecialchars($data['lokasi'] ?? 'Lokasi belum tersedia'); ?>
            </p>

            <hr class="my-4">

            <!-- DESKRIPSI -->
            <h4 class="section-heading">Tentang Destinasi</h4>

            <p>
                <?= nl2br(htmlspecialchars(
                    $data['deskripsi'] ?? 'Deskripsi belum tersedia.'
                )); ?>
            </p>

            <hr class="my-4">

            <!-- INFORMASI WISATA -->
            <h4 class="section-heading">Informasi Wisata</h4>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="info-card">
                        <h6>🎟️ Harga Tiket Masuk</h6>
                        <p>
                            <?php if (isset($data['harga_tiket']) && $data['harga_tiket'] !== null) { ?>
                                Rp <?= number_format((float)$data['harga_tiket'], 0, ',', '.'); ?>
                            <?php } else { ?>
                                Belum tersedia
                            <?php } ?>
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-card">
                        <h6>🕒 Jam Operasional</h6>
                        <p>
                            <?= htmlspecialchars(
                                $data['jam_operasional'] ?? 'Belum tersedia'
                            ); ?>
                        </p>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-card">
                        <h6>📍 Lokasi Wisata</h6>
                        <p>
                            <?= htmlspecialchars(
                                $data['lokasi'] ?? 'Belum tersedia'
                            ); ?>
                        </p>
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <!-- ULASAN -->
            <section id="ulasan">

                <h4 class="section-heading">⭐ Ulasan Pengunjung</h4>

                <div class="info-card mb-4">

                    <div class="rating-angka">
                        <?= number_format((float)$rata_rating, 1); ?>/5
                    </div>

                    <div class="bintang">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            echo $i <= round($rata_rating) ? '★' : '☆';
                        }
                        ?>
                    </div>

                    <p class="text-secondary mb-0">
                        Berdasarkan <?= (int)$jumlah_ulasan; ?> ulasan pengunjung
                    </p>

                </div>

                <!-- FORM TAMBAH ULASAN -->
                <h5 class="section-heading">Bagikan Pengalamanmu</h5>

                <?php if ($sudah_login) { ?>

                    <form method="POST" class="form-ulasan">

                        <label class="form-label fw-bold">
                            Berikan Rating
                        </label>

                        <select name="rating" class="form-select mb-3" required>
                            <option value="">Pilih rating</option>
                            <option value="5">★★★★★ - Sangat Baik</option>
                            <option value="4">★★★★ - Baik</option>
                            <option value="3">★★★ - Cukup</option>
                            <option value="2">★★ - Kurang</option>
                            <option value="1">★ - Sangat Kurang</option>
                        </select>

                        <label class="form-label fw-bold">
                            Komentar
                        </label>

                        <textarea
                            name="komentar"
                            class="form-control mb-3"
                            rows="4"
                            placeholder="Ceritakan pengalamanmu mengunjungi tempat wisata ini..."
                            required
                        ></textarea>

                        <button type="submit" class="btn-hijau">
                            Kirim Ulasan →
                        </button>

                    </form>

                <?php } else { ?>

                    <div class="alert alert-info">
                        Silakan login terlebih dahulu untuk memberikan rating dan ulasan.
                        <br><br>
                        <a href="../index.php" class="btn btn-success">
                            Login Sekarang
                        </a>
                    </div>

                <?php } ?>

                <hr class="my-4">

                <!-- DAFTAR ULASAN -->
                <h5 class="section-heading">Ulasan Pengunjung</h5>

                <?php if ($jumlah_ulasan > 0) { ?>

                    <?php while ($ulasan = mysqli_fetch_assoc($result_ulasan)) { ?>

                        <div class="ulasan-card">

                            <div class="d-flex justify-content-between flex-wrap">

                                <strong>
                                    <?= htmlspecialchars($ulasan['nama_pengunjung']); ?>
                                </strong>

                                <small class="text-secondary">
                                    <?= date(
                                        'd-m-Y',
                                        strtotime($ulasan['tanggal'])
                                    ); ?>
                                </small>

                            </div>

                            <div class="bintang my-2">
                                <?php
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= (int)$ulasan['rating'] ? '★' : '☆';
                                }
                                ?>
                            </div>

                            <p class="mb-0">
                                <?= nl2br(htmlspecialchars($ulasan['komentar'])); ?>
                            </p>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <p class="text-secondary">
                        Belum ada ulasan untuk destinasi ini. Jadilah yang pertama memberikan ulasan!
                    </p>

                <?php } ?>

            </section>

            <hr class="my-4">

            <a href="index.php#destinasi" class="btn-kembali">
                ← Kembali ke Beranda
            </a>

        </div>

    <?php } else { ?>

        <div class="detail-content text-center">

            <h2 class="section-heading">
                Destinasi Tidak Ditemukan
            </h2>

            <p>
                Maaf, informasi wisata yang kamu cari tidak tersedia.
            </p>

            <a href="index.php" class="btn-hijau">
                Kembali ke Beranda
            </a>

        </div>

    <?php } ?>

</div>

<footer class="text-center">
    © 2026 Wisata Purbalingga
</footer>

<script>
function gantiFoto(gambar) {
    document.getElementById("fotoUtama").src = gambar.src;
}
</script>

</body>
</html>
