<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <!-- Sidebar -->

    <div class="sidebar">

        <div class="logo">

            <i class="bi fs-1"></i>

            <h3>Event Management</h3>

        </div>

        <a href="dashboard.php">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="tambah.php" class="active">
            <i class="bi bi-plus-circle"></i>
            Tambah Data
        </a>

        <a href="../logout.php">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

    <!-- Content -->
    

    <div class="content">

        <nav aria-label="breadcrumb" class="mb-3">

            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="dashboard.php">Dashboard</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Tambah Data
                </li>

            </ol>

        </nav>

        <div class="card shadow">

            <div class="card-header">

                <h4>Tambah Data Event</h4>

            </div>

            <div class="card-body">

                <form action="../event_proses.php" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">

                        <label class="form-label">ID Event</label>

                        <input
                            type="number"
                            name="id_event"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Nama Peserta</label>

                        <input
                            type="text"
                            name="nama_peserta"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Nama Event</label>

                        <input
                            type="text"
                            name="nama_event"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Tanggal</label>

                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Lokasi</label>

                        <input
                            type="text"
                            name="lokasi"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">Upload Bukti</label>

                        <input
                            type="file"
                            name="bukti"
                            class="form-control">

                    </div>

                    <button type="submit" name="tambah" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i>
                        Simpan
                    </button>

                    <a href="dashboard.php" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>

        </div>

    </div>

</body>

</html>