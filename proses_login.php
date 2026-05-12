<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Kita cari user yang username dan passwordnya persis seperti inputan
    $query  = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        $_SESSION['login'] = true;
        $_SESSION['nama']  = $row['nama_lengkap'];
        
        header("Location: index.php");
        exit;
    } else {
        // Jika masih gagal, kita tampilkan pesan error yang lebih detil di URL
        header("Location: login.php?pesan=gagal_total&user=$username&pass=$password");
        exit;
    }
}
?>