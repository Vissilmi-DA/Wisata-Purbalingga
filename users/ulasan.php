<?php
include '../koneksi.php';

$pesan_ulasan = "";
$tipe_pesan   = "";

// Ambil daftar semua destinasi untuk dropdown form & filter
$query_destinasi = mysqli_query($koneksi, "SELECT id_destinasi, nama_destinasi FROM destinasi ORDER BY nama_destinasi ASC");
$daftar_destinasi = [];
if ($query_destinasi) {
    while ($row = mysqli_fetch_assoc($query_destinasi)) {
        $daftar_destinasi[] =$row;
    }
}

// Proses simpan ulasan baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_ulasan'])) {
    $id_destinasi    = (int)($_POST['id_destinasi'] ?? 0);
    $nama_pengunjung = trim($_POST['nama_pengunjung'] ?? '');
    $rating          = (int)($_POST['rating'] ?? 5);
    $komentar        = trim($_POST['komentar'] ?? '');

    if ($id_destinasi > 0 && $nama_pengunjung !== '' &&$komentar !== '' && $rating >= 1 &&$rating <= 5) {
        $stmt_ulasan = mysqli_prepare($koneksi,
            "INSERT INTO ulasan (id_destinasi, nama_pengunjung, rating, komentar) VALUES (?, ?, ?, ?)"
        );

        if ($stmt_ulasan) {
            mysqli_stmt_bind_param($stmt_ulasan, "isis", $id_destinasi,$nama_pengunjung, $rating,$komentar);
            if (mysqli_stmt_execute($stmt_ulasan)) {$pesan_ulasan = "Terima kasih! Ulasan Anda berhasil dikirim.";
                $tipe_pesan   = "success";
            } else {
                $pesan_ulasan = "Gagal mengirim ulasan: " . mysqli_error($koneksi);$tipe_pesan   = "danger";
            }
            mysqli_stmt_close($stmt_ulasan);
        } else {
            $pesan_ulasan = "Terjadi kesalahan query. Pastikan tabel ulasan sudah dibuat.";
            $tipe_pesan   = "danger";
        }
    } else {
        $pesan_ulasan = "Harap pilih destinasi dan lengkapi nama, rating, serta komentar Anda.";
        $tipe_pesan   = "danger";
    }
}

// Filter ulasan berdasarkan destinasi (opsional)
$filter_destinasi = (int)($_GET['destinasi'] ?? 0);

if ($filter_destinasi > 0) {
    $stmt_list = mysqli_prepare($koneksi,
        "SELECT u.*, d.nama_destinasi
         FROM ulasan u
         JOIN destinasi d ON u.id_destinasi = d.id_destinasi
         WHERE u.id_destinasi = ?
         ORDER BY u.tanggal DESC"
    );
    mysqli_stmt_bind_param($stmt_list, "i", $filter_destinasi);
    mysqli_stmt_execute($stmt_list);
    $query_ulasan = mysqli_stmt_get_result($stmt_list);
} else {
    $query_ulasan = mysqli_query($koneksi,
        "SELECT u.*, d.nama_destinasi
         FROM ulasan u
         JOIN destinasi d ON u.id_destinasi = d.id_destinasi
         ORDER BY u.tanggal DESC"
    );
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Pengunjung - Wisata Purbalingga</title>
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

        .nav-link:hover,
        .nav-link.active {
            color: #168b43;
        }

        /* HEADER HALAMAN */
        .page-header {
            background:
                linear-gradient(90deg, rgba(7, 85, 46, 0.85), rgba(0, 0, 0, 0.55)),
                url('../assets/img/bukit - mertelu.jpg') center/cover;
            color: white;
            padding: 55px 7%;
            text-align: center;
        }

        .page-header h1 {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .page-header p {
            font-size: 16px;
            margin: 0;
            color: #e8f5ec;
        }

        /* BAGIAN ULASAN */
        .ulasan-section {
            flex: 1;
            padding: 45px 7%;
            background: linear-gradient(180deg, #e2f2e5, #f1f8f2);
        }

        .section-title {
            color: #07552e;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .ulasan-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            border: none;
        }

        .btn-wisata {
            background: #168b43;
            color: white;
            padding: 12px 25px;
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
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 6px;
        }

        .ulasan-nama {
            color: #07552e;
            font-weight: bold;
            font-size: 16px;
            margin: 0;
        }

        .ulasan-destinasi {
            display: inline-block;
            background: #e5f5e9;
            color: #07552e;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            margin-bottom: 8px;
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

        /* FOOTER */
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
            list-style