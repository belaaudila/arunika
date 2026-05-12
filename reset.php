<?php
include 'koneksi.php';

$user_baru = "admin"; // GANTI SESUAI MAUMU
$pass_baru = "admin123"; // GANTI SESUAI MAUMU
$hash = password_hash($pass_baru, PASSWORD_DEFAULT);

$query = "UPDATE users SET username='$user_baru', password='$hash' WHERE id=1";

if(mysqli_query($conn, $query)){
    echo "Berhasil! Username: $user_baru | Password: $pass_baru";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>