<?php
session_start();
if (isset($_SESSION['login'])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login | DompetKu AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh; display: flex; align-items: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px; border: none;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card shadow-lg p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-primary">SAKU.KITA</h3>
                    <p class="text-muted">Silakan masuk ke akun Anda</p>
                </div>
                
                <?php if (isset($_GET['pesan']) && $_GET['pesan'] == "gagal"): ?>
                    <div class="alert alert-danger py-2 text-center" style="font-size: 0.8rem;">Username/Password salah!</div>
                <?php endif; ?>

                <form action="proses_login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control rounded-pill" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100 rounded-pill fw-bold">Masuk Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>