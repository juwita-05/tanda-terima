<?php
session_start();
include 'includes/koneksi.php';


if (isset($_SESSION['admin_logged_in'])) {
    header("Location: laporan.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek user di database
    // Catatan: Gunakan password_hash & password_verify untuk keamanan produksi
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: laporan.php");
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - E-Receipt PUSRI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fc;
            height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 30px;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .btn-login {
            background: #4e73df;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #224abe;
            transform: translateY(-2px);
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
            background-color: #f8fafc;
        }

        .logo-img {
            width: 80px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card login-card shadow mx-auto text-center">
            <div class="card-body">
                <img src="assets/img/logo.png" alt="Logo PUSRI" class="logo-img">

                <h4 class="fw-bold mb-1">E-Receipt Admin</h4>
                <p class="text-muted small mb-4">Dashboard Monitoring PUSRI</p>

                <?php if (isset($error)): ?>
                    <div class='alert alert-danger py-2 small'><?= $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold text-secondary">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>
                    <div class="mb-4 text-start">
                        <label class="form-label small fw-bold text-secondary">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary btn-login w-100 shadow-sm text-white">
                        MASUK KE DASHBOARD
                    </button>
                </form>

                <div class="mt-4 pt-3 border-top">
                    <a href="index.php" class="text-decoration-none text-muted small">
                        <i class="bi bi-arrow-left"></i> Kembali ke Form Kurir
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>