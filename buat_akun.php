
<?php
include 'koneksi.php';

// Membuat password dalam bentuk hash
$password_admin = password_hash("Silmi180", PASSWORD_DEFAULT);
$password_user = password_hash("User123!", PASSWORD_DEFAULT);

// Membuat akun admin
$query_admin = mysqli_query($koneksi, "
    INSERT INTO users (user, pass, role)
    VALUES ('admin', '$password_admin', 'admin')
");

// Membuat akun user
$query_user = mysqli_query($koneksi, "
    INSERT INTO users (user, pass, role)
    VALUES ('pengunjung', '$password_user', 'user')
");

if ($query_admin && $query_user) {
    echo "Akun admin dan user berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . mysqli_error($koneksi);
}
?>
