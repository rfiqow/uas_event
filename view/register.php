<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>
    <!-- ===================== REGISTER ===================== -->

    <div class="login-container">
        <div class="card shadow login-card">
            <div class="login-header">
                <i class="bi bi-calendar-event fs-1 mb-2"></i>
                <h3>Event Management</h3>
                <p class="text-muted mb-0">
                    Buat akun baru untuk melanjutkan.
                </p>
            </div>

            <div class="login-body">
                <form action="../proses.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">
                            Nama Lengkap
                        </label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Username
                        </label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Password
                        </label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Konfirmasi Password
                        </label>
                        <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password" required>
                    </div>

                    <div class="text-center">
                        <button type="submit" name="register" class="btn btn-primary btn-login">
                            Registrasi
                        </button>
                    </div>
                </form>

                <div class="register-text">
                    Sudah punya akun?
                    <a href="login.php">
                        Login
                    </a>

                </div>

            </div>

        </div>

    </div>

</body>

</html>