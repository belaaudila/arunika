<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM transaksi WHERE id = $id");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Transaksi | DompetKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Edit Transaksi</h4>
                    <form action="proses.php" method="POST">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $row['tanggal']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" value="<?= $row['keterangan']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option <?= $row['kategori'] == 'Makanan & Minuman' ? 'selected' : ''; ?>>Makanan & Minuman</option>
                                <option <?= $row['kategori'] == 'Transportasi' ? 'selected' : ''; ?>>Transportasi</option>
                                <option <?= $row['kategori'] == 'Hiburan' ? 'selected' : ''; ?>>Hiburan</option>
                                <option <?= $row['kategori'] == 'Gaji' ? 'selected' : ''; ?>>Gaji</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Jenis</label>
                            <select name="jenis" class="form-select">
                                <option value="Pemasukan" <?= $row['jenis'] == 'Pemasukan' ? 'selected' : ''; ?>>Pemasukan</option>
                                <option value="Pengeluaran" <?= $row['jenis'] == 'Pengeluaran' ? 'selected' : ''; ?>>Pengeluaran</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nominal (Rp)</label>
                            <input type="number" name="nominal" class="form-control" value="<?= (int)$row['nominal']; ?>" required>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-light rounded-pill px-4">Batal</a>
                            <button type="submit" name="update" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>