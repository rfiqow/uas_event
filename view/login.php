<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <title>Login Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>
<div class="login-container">
    <div class="card shadow login-card">
        <div class="login-header">
            <h3>Event Management</h3>
        </div>
        <div class="login-body">
            <form action="../proses.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="text-center">
                    <button type="submit" name="login" class="btn btn-primary btn-login">
                        Login
                    </button>
                </div>
            </form>

            <div class="register-text">
                Belum punya akun?
                <a href="register.php">Registrasi</a>

            </div>

        </div>

    </div>

</div>

</body>

</html>