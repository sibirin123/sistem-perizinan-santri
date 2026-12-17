
<?php
include "config/koneksi.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$nama = "Administrator";

$cek = mysqli_query($conn,
    "SELECT * FROM admin WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
    echo "Akun admin sudah tersedia!";
} else {
    $sql = "INSERT INTO admin (username, password, nama_admin)
            VALUES ('$username', '$password', '$nama')";

    if (mysqli_query($conn, $sql)) {
        echo "Akun admin berhasil dibuat!";
    } else {
        echo "Gagal membuat akun: " . mysqli_error($conn);
    }
}
?>
