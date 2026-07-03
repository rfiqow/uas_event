<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->koneksi;

// Ambil data event
$id = $_GET['id'];

$query = "SELECT * FROM event WHERE id_event = '$id'";
$data = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <div class="logo">
            <i class="bi bi-calendar-event fs-1"></i>
            <h3>Event Management</h3>
        </div>

        <a href="dashboard.php">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="tambah.php">
            <i class="bi bi-plus-circle"></i> Tambah Data
        </a>

        <a href="../logout.php" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

    </div>

    <!-- Content -->
    <div class="content">

        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="dashboard.php">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Edit Data</li>
            </ol>
        </nav>

        <div class="card shadow">

            <div class="card-header">
                <h4 class="mb-1">Edit Data Event</h4>
                <small class="text-muted">
                    Silakan ubah data peserta event.
                </small>
            </div>

            <div class="card-body">

                <form action="../event_proses.php" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="id_event" value="<?= $row['id_event']; ?>">
                    <input type="hidden" name="bukti_lama" value="<?= $row['bukti']; ?>">

                    <div class="mb-3">
                        <label class="form-label">Nama Peserta</label>
                        <input type="text" name="nama_peserta" class="form-control" value="<?= $row['nama_peserta']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Event</label>
                        <input type="text" name="nama_event" class="form-control" value="<?= $row['nama_event']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $row['tanggal']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="<?= $row['lokasi']; ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Upload Bukti Baru</label>

                        <input type="file" name="bukti" class="form-control">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti file.
                        </small>
                    </div>

                    <button type="submit" name="edit" class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Update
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