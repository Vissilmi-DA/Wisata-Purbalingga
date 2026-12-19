<?php
session_start();
require_once __DIR__ . '/koneksi.php';

$pesan = "";
$status_pesan = "danger";

// Jika sudah login, arahkan sesuai role.
if (!empty($_SESSION["login"]) && $_SESSION["login"] === true) {
    if (($_SESSION["role"] ?? "") === "admin") {
        header("Location: admin/index.php");
    } else {
        header("Location: users/index.php");
    }
    exit;
}

if (isset($_GET["daftar"]) && $_GET["daftar"] === "berhasil") {
    $pesan = "Pendaftaran berhasil! Silakan login menggunakan akun Anda.";
    $status_pesan = "success";
}

// Proses login
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["clogin"])) {
    $user = trim($_POST["tuser"] ?? "");
    $pass = $_POST["tpass"] ?? "";

    if ($user === "" || $pass === "") {
        $pesan = "Username dan password wajib diisi.";
    } else {
        $query = mysqli_prepare(
            $koneksi,
            "SELECT id_user, nama, username, email, password, role
             FROM users
             WHERE username = ? OR email = ?
             LIMIT 1"
        );

        if ($query) {
            mysqli_stmt_bind_param($query, "ss", $user, $user);
            mysqli_stmt_execute($query);
            mysqli_stmt_bind_result(
                $query,
                $id_user,
                $nama,
                $username,
                $email,
                $password_hash,
                $role
            );

            $akun_ditemukan = mysqli_stmt_fetch($query);
            $password_cocok = false;
            $perlu_upgrade_hash = false;

            if ($akun_ditemukan) {
                // Hash baru (bcrypt/Argon) diverifikasi dengan password_verify().
                if (password_verify($pass, $password_hash)) {
                    $password_cocok = true;
                // Kompatibilitas sementara untuk password lama yang tersimpan sebagai MD5.
                } elseif (preg_match('/^[a-f0-9]{32}$/i', $password_hash)
                    && hash_equals(strtolower($password_hash), md5($pass))) {
                    $password_cocok = true;
                    $perlu_upgrade_hash = true;
                }
            }

            mysqli_stmt_close($query);

            if ($akun_ditemukan && $password_cocok) {
                // Pastikan role yang tersimpan valid.
                if (!in_array($role, ["admin", "user"], true)) {
                    $pesan = "Role akun tidak valid. Hubungi administrator.";
                } else {
                    // Otomatis perbarui hash MD5 lama menjadi password_hash yang lebih aman.
                    if ($perlu_upgrade_hash) {
                        $hash_baru = password_hash($pass, PASSWORD_DEFAULT);
                        $update = mysqli_prepare(
                            $koneksi,
                            "UPDATE users SET password = ? WHERE id_user = ?"
                        );
                        if ($update) {
                            mysqli_stmt_bind_param($update, "si", $hash_baru, $id_user);
                            mysqli_stmt_execute($update);
                            mysqli_stmt_close($update);
                        }
                    }

                    session_regenerate_id(true);
                    $_SESSION["id_user"] = $id_user;
                    $_SESSION["nama"] = $nama;
                    $_SESSION["username"] = $username;
                    $_SESSION["email"] = $email;
                    $_SESSION["role"] = $role;
                    $_SESSION["login"] = true;

                    if ($role === "admin") {
                        header("Location: admin/index.php");
                    } else {
                        header("Location: users/index.php");
                    }
                    exit;
                }
            } else {
                $pesan = "Username atau password salah.";
            }
        } else {
            $pesan = "Terjadi kesalahan saat memproses login: " . mysqli_error($koneksi);
        }
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | Wisata Purbalingga</title>

    <!-- Font -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css">

    <!-- Bootstrap -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="assets/css/adminlte.css">

    <style>
        body.login-page {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            font-family: 'Source Sans 3', sans-serif;
            background:
                linear-gradient(rgba(4, 48, 25, 0.72), rgba(4, 48, 25, 0.72)),
                url('assets/img/bukit - mertelu.jpg') center/cover no-repeat;
        }

        .login-box {
            width: 420px;
            max-width: 100%;
        }

        .login-logo {
            margin-bottom: 22px;
            text-align: center;
        }

        .login-logo a {
            color: white;
            font-size: 34px;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: 1px;
        }

        .login-logo span {
            display: block;
            color: #e5f3e8;
            font-size: 14px;
            margin-top: 3px;
        }

        .card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.22);
        }

        .login-card-body {
            padding: 35px;
        }

        .login-box-msg {
            color: #555;
            font-size: 15px;
            text-align: center;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .login-box-msg strong {
            display: block;
            color: #07552e;
            font-size: 21px;
            margin-bottom: 5px;
        }

        .form-label {
            color: #333;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .form-control {
            padding: 12px;
            border: 1px solid #dce5dd;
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

        .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 9px;
            background: #07552e;
            color: white;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #168b43;
            color: white;
        }

        .login-register {
            text-align: center;
            margin-top: 22px;
            margin-bottom: 0;
            color: #666;
            font-size: 14px;
        }

        .login-register a {
            color: #08743a;
            font-weight: 600;
            text-decoration: none;
        }

        .login-register a:hover {
            text-decoration: underline;
        }

        .login-footer {
            text-align: center;
            color: white;
            margin-top: 20px;
            font-size: 13px;
        }

        @media (max-width: 480px) {
            .login-card-body {
                padding: 25px 20px;
            }

            .login-logo a {
                font-size: 29px;
            }
        }
    </style>
</head>

<body class="login-page">

    <main class="login-box">

        <!-- Logo -->
        <div class="login-logo">
            <a href="index.php">
                WISATA <b>PURBALINGGA</b>
            </a>
            <span>Jelajahi Keindahan Wisata Purbalingga</span>
        </div>

        <!-- Login Card -->
        <div class="card">
            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    <strong>Selamat Datang!</strong>
                    Silakan masuk menggunakan akun Anda.
                </p>

                <!-- Pesan -->
                <?php if (!empty($pesan)) { ?>
                    <div class="alert alert-<?php echo $status_pesan; ?> text-center">
                        <?php echo htmlspecialchars($pesan); ?>
                    </div>
                <?php } ?>

                <!-- Form Login -->
                <form action="index.php" method="POST">

                    <!-- Username -->
                    <label class="form-label" for="loginEmail">
                        Username atau Email
                    </label>

                    <div class="input-group">
                        <input
                            id="loginEmail"
                            type="text"
                            class="form-control"
                            placeholder="Masukkan username atau email"
                            name="tuser"
                            required
                        >

                        <span class="input-group-text">
                            <i class="bi bi-person-fill"></i>
                        </span>
                    </div>

                    <!-- Password -->
                    <label class="form-label" for="loginPassword">
                        Password
                    </label>

                    <div class="input-group">
                        <input
                            id="loginPassword"
                            type="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            name="tpass"
                            required
                        >

                        <button
                            class="input-group-text"
                            type="button"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                        >
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>

                    <!-- Remember Me -->
                    <div class="form-check mb-4">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            value="1"
                            id="rememberMe"
                        >

                        <label class="form-check-label" for="rememberMe">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Tombol Masuk -->
                    <button
                        type="submit"
                        class="btn btn-login"
                        name="clogin"
                    >
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Masuk
                    </button>

                </form>

                <!-- Link Register -->
                <p class="login-register">
                    Belum memiliki akun?
                    <a href="register.php">Daftar sekarang</a>
                </p>

            </div>
        </div>

        <div class="login-footer">
            &copy; 2026 Wisata Purbalingga
        </div>

    </main>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AdminLTE -->
    <script src="assets/js/adminlte.js"></script>

    <!-- Show / Hide Password -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('loginPassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            eyeIcon.classList.toggle('bi-eye', !isPassword);
            eyeIcon.classList.toggle('bi-eye-slash', isPassword);

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    </script>

</body>
</html>
