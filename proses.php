<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
include 'koneksi.php';

// PROSES SIMPAN
if (isset($_POST['simpan'])) {
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $kategori = $_POST['kategori'];
    $jenis = $_POST['jenis'];
    $nominal = $_POST['nominal'];

    $query = "INSERT INTO transaksi (tanggal, keterangan, kategori, jenis, nominal) 
              VALUES ('$tanggal', '$keterangan', '$kategori', '$jenis', '$nominal')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=sukses");
    }
}

// PROSES UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];
    $kategori = $_POST['kategori'];
    $jenis = $_POST['jenis'];
    $nominal = $_POST['nominal'];

    $query = "UPDATE transaksi SET tanggal='$tanggal', keterangan='$keterangan', 
              kategori='$kategori', jenis='$jenis', nominal='$nominal' WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=updated");
    }
}

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM transaksi WHERE id=$id");
    header("Location: index.php?status=deleted");
}
?>