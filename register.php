<?php
session_start();
require_once __DIR__ . '/koneksi.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi_password"] ?? "";

    if (
        $nama == "" ||
        $username == "" ||
        $email == "" ||
        $password == "" ||
        $konfirmasi == ""
    ) {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sesuai.";
    } elseif (!isset($_POST["agree"])) {
        $pesan = "Silakan setujui ketentuan terlebih dahulu.";
    } else {

        // Periksa username atau email yang sudah terdaftar
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id_user FROM users
             WHERE username = ? OR email = ?"
        );

        mysqli_stmt_bind_param($cek, "ss", $username, $email);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $pesan = "Username atau email sudah terdaftar.";
        } else {

            // Enkripsi password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan data pengguna
            $query = mysqli_prepare(
                $koneksi,
                "INSERT INTO users (nama, username, email, password)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $query,
                "ssss",
                $nama,
                $username,
                $email,
                $password_hash
            );

            if (mysqli_stmt_execute($query)) {
                mysqli_stmt_close($query);
                mysqli_stmt_close($cek);

                // Arahkan ke halaman login
                header("Location: index.php?daftar=berhasil");
                exit;
            } else {
                $pesan = "Pendaftaran gagal. Silakan coba lagi.";
            }

            mysqli_stmt_close($query);
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar | Wisata Purbalingga</title>

    <!-- Font -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="assets/css/adminlte.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body.register-page {
            min-height: 100vh;
            margin: 0;
            padding: 35px 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Source Sans 3', sans-serif;

            background:
                linear-gradient(
                    rgba(4, 48, 25, 0.76),
                    rgba(4, 48, 25, 0.76)
                ),
                url('assets/img/bukit - mertelu.jpg')
                center/cover no-repeat fixed;
        }

        .register-box {
            width: 480px;
            max-width: 100%;
        }

        /* LOGO */
        .register-logo {
            text-align: center;
            margin-bottom: 22px;
        }

        .register-logo a {
            color: white;
            font-size: 32px;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .register-logo span {
            display: block;
            color: #e5f3e8;
            font-size: 14px;
            margin-top: 5px;
        }

        /* CARD */
        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        .register-card-body {
            padding: 35px;
        }

        .register-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .register-title h4 {
            color: #07552e;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .register-title p {
            color: #777;
            font-size: 14px;
            margin-bottom: 0;
        }

        /* INPUT */
        .form-label {
            color: #333;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .form-control {
            padding: 12px;
            border: 1px solid #dce5dd;
            font-size: 14px;
        }

        .input-group-text {
            background: #f0f7f1;
            color: #168b43;
            border: 1px solid #dce5dd;
        }

        .form-control:focus {
            border-color: #168b43;
            box-shadow: 0 0 0 0.15rem rgba(22, 139, 67, 0.15);
        }

        /* BUTTON */
        .btn-register {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: #07552e;
            color: white;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #168b43;
            color: white;
        }

        /* LOGIN LINK */
        .register-login {
            text-align: center;
            margin-top: 23px;
            margin-bottom: 0;
            color: #666;
            font-size: 14px;
        }

        .register-login a {
            color: #08743a;
            font-weight: 700;
            text-decoration: none;
        }

        .register-login a:hover {
            text-decoration: underline;
        }

        /* FOOTER */
        .register-footer {
            text-align: center;
            color: white;
            font-size: 13px;
            margin-top: 20px;
        }

        .form-check-label {
            color: #555;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .register-card-body {
                padding: 25px 20px;
            }

            .register-logo a {
                font-size: 27px;
            }
        }
    </style>
</head>

<body class="register-page">

    <main class="register-box">

        <!-- LOGO -->
        <div class="register-logo">
            <a href="index.php">
                WISATA <b>PURBALINGGA</b>
            </a>

            <span>Jelajahi Keindahan Wisata Purbalingga</span>
        </div>

        <!-- REGISTER CARD -->
        <div class="card">

            <div class="card-body register-card-body">

                <!-- JUDUL -->
                <div class="register-title">
                    <h4>Buat Akun Baru</h4>
                    <p>Daftar untuk menikmati informasi wisata Purbalingga.</p>
                </div>

                <!-- PESAN -->
                <?php if (!empty($pesan)) { ?>
                    <div class="alert alert-danger text-center">
                        <?php echo htmlspecialchars($pesan); ?>
                    </div>
                <?php } ?>

                <!-- FORM REGISTER -->
                <form action="register.php" method="post">

                    <!-- NAMA LENGKAP -->
                    <label class="form-label" for="registerName">
                        Nama Lengkap
                    </label>

                    <div class="input-group">
                        <input
                            type="text"
                            id="registerName"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                        <span class="input-group-text">
                            <i class="bi bi-person-fill"></i>
                        </span>
                    </div>

                    <!-- USERNAME -->
                    <label class="form-label" for="registerUsername">
                        Username
                    </label>

                    <div class="input-group">
                        <input
                            type="text"
                            id="registerUsername"
                            name="username"
                            class="form-control"
                            placeholder="Buat username"
                            required
                        >

                        <span class="input-group-text">
                            <i class="bi bi-person-badge-fill"></i>
                        </span>
                    </div>

                    <!-- EMAIL -->
                    <label class="form-label" for="registerEmail">
                        Email
                    </label>

                    <div class="input-group">
                        <input
                            type="email"
                            id="registerEmail"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            required
                        >

                        <span class="input-group-text">
                            <i class="bi bi-envelope-fill"></i>
                        </span>
                    </div>

                    <!-- PASSWORD -->
                    <label class="form-label" for="registerPassword">
                        Password
                    </label>

                    <div class="input-group">
                        <input
                            type="password"
                            id="registerPassword"
                            name="password"
                            class="form-control"
                            placeholder="Buat password"
                            minlength="8"
                            required
                        >

                        <button
                            type="button"
                            class="input-group-text"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                        >
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <label class="form-label" for="confirmPassword">
                        Konfirmasi Password
                    </label>

                    <div class="input-group">
                        <input
                            type="password"
                            id="confirmPassword"
                            name="konfirmasi_password"
                            class="form-control"
                            placeholder="Ulangi password"
                            minlength="8"
                            required
                        >

                        <button
                            type="button"
                            class="input-group-text"
                            id="toggleConfirmPassword"
                            aria-label="Tampilkan konfirmasi password"
                        >
                            <i class="bi bi-eye" id="confirmEyeIcon"></i>
                        </button>
                    </div>

                    <!-- PERSETUJUAN -->
                    <div class="form-check mb-4">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="agree"
                            name="agree"
                            value="1"
                            required
                        >

                        <label class="form-check-label" for="agree">
                            Saya menyetujui ketentuan pendaftaran.
                        </label>
                    </div>

                    <!-- BUTTON -->
                    <button
                        type="submit"
                        name="daftar"
                        class="btn btn-register"
                    >
                        <i class="bi bi-person-plus-fill me-2"></i>
                        Daftar Sekarang
                    </button>

                </form>

                <!-- LOGIN -->
                <p class="register-login">
                    Sudah memiliki akun?
                    <a href="index.php">Login sekarang</a>
                </p>

            </div>
        </div>

        <!-- FOOTER -->
        <div class="register-footer">
            &copy; 2026 Wisata Purbalingga
        </div>

    </main>

    <!-- SHOW / HIDE PASSWORD -->
    <script>
        function setupPasswordToggle(buttonId, inputId, iconId) {
            const button = document.getElementById(buttonId);
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            button.addEventListener('click', function () {
                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';

                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);

                button.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        }

        setupPasswordToggle(
            'togglePassword',
            'registerPassword',
            'eyeIcon'
        );

        setupPasswordToggle(
            'toggleConfirmPassword',
            'confirmPassword',
            'confirmEyeIcon'
        );

        // Validasi konfirmasi password
        document.querySelector('form').addEventListener('submit', function (e) {
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Konfirmasi password tidak sesuai!');
            }
        });
    </script>

</body>
</html>
