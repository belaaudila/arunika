<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<?php 
include 'koneksi.php'; 

// Hitung Statistik
$pemasukan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(nominal) as total FROM transaksi WHERE jenis='Pemasukan'"))['total'] ?? 0;
$pengeluaran = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(nominal) as total FROM transaksi WHERE jenis='Pengeluaran'"))['total'] ?? 0;
$saldo = $pemasukan - $pengeluaran;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SAKU.KITA | Smart Finance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<!-- Ganti bagian Navbar di index.php -->
<nav class="navbar navbar-light sticky-top mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-cpu-fill"></i> SAKU.KITA</a>
        <div class="d-flex align-items-center">
            <span class="me-3 d-none d-md-block text-muted small">Halo, <strong><?= $_SESSION['nama']; ?></strong></span>
            <button class="btn btn-primary shadow-sm me-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i>
            </button>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill">Logout</a>
        </div>
    </div>
</nav>
<nav class="navbar navbar-light sticky-top mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-cpu-fill"></i> SAKU.KITA</a>
        <div class="d-flex">
            <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Transaksi Baru
            </button>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Row Statistik -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card stat-card bg-gradient-primary text-white p-3">
                <div class="card-body">
                    <h6 class="opacity-75">Total Saldo</h6>
                    <h2 class="fw-bold">Rp <?= number_format($saldo, 0, ',', '.'); ?></h2>
                    <i class="bi bi-wallet2 mt-2" style="font-size: 2rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-white p-3">
                <div class="card-body">
                    <h6 class="text-muted">Total Pemasukan</h6>
                    <h2 class="fw-bold text-success">+Rp <?= number_format($pemasukan, 0, ',', '.'); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-white p-3">
                <div class="card-body">
                    <h6 class="text-muted">Total Pengeluaran</h6>
                    <h2 class="fw-bold text-danger">-Rp <?= number_format($pengeluaran, 0, ',', '.'); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold m-0">Riwayat Transaksi</h5>
        <a href="export.php" class="btn btn-outline-success btn-sm">
            <i class="bi bi-download"></i> Export Laporan
        </a>
    </div>

    <div class="card card-table">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Item</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Nominal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal DESC");
                    while($row = mysqli_fetch_assoc($res)) :
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-box me-3 bg-light p-2 rounded text-primary">
                                    <i class="bi <?= $row['jenis'] == 'Pemasukan' ? 'bi-arrow-down-left-circle' : 'bi-arrow-up-right-circle'; ?>"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark"><?= $row['keterangan']; ?></div>
                                    <small class="text-muted"><?= $row['jenis']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= $row['kategori']; ?></span></td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                        <td>
                            <span class="fw-bold <?= $row['jenis'] == 'Pemasukan' ? 'text-success' : 'text-danger'; ?>">
                                <?= $row['jenis'] == 'Pemasukan' ? '+' : '-'; ?> Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-link text-warning"><i class="bi bi-pencil-square"></i></a>
                                <a href="proses.php?hapus=<?= $row['id']; ?>" class="btn btn-link text-danger" onclick="return confirm('Hapus transaksi ini?')"><i class="bi bi-trash3"></i></a>
                            </div>
                            <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0">
                <h5 class="fw-bold">Tambah Transaksi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="proses.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="small fw-bold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Beli Makan Tengah Hari" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Kategori</label>
                        <select name="kategori" class="form-select">
                            <option>Makanan & Minuman</option>
                            <option>Transportasi</option>
                            <option>Hiburan</option>
                            <option>Gaji</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Jenis</label>
                        <select name="jenis" class="form-select">
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold">Nominal (Rp)</label>
                        <input type="number" name="nominal" class="form-control" placeholder="0" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="simpan" class="btn btn-primary w-100 rounded-pill">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Sertakan Modal Tambah Data yang sama seperti sebelumnya di sini -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>