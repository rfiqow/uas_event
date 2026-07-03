<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "../config/Database.php";

$db = new Database();
$conn = $db->koneksi;


// ===================== CARD DASHBOARD =====================

$totalEvent = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(DISTINCT nama_event) AS total FROM event")
);

$totalPeserta = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(DISTINCT nama_peserta) AS total FROM event")
);

$eventBulan = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM event
         WHERE MONTH(tanggal) = MONTH(CURDATE())
         AND YEAR(tanggal) = YEAR(CURDATE())"
    )
);

$totalLokasi = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(DISTINCT lokasi) AS total
         FROM event"
    )
);


// ===================== SEARCH =====================

if (isset($_GET['cari'])) {

    $keyword = mysqli_real_escape_string($conn, $_GET['cari']);

    $query = "SELECT *
              FROM event
              WHERE nama_peserta LIKE '%$keyword%'
              ORDER BY id_event ASC";

} else {

    $query = "SELECT *
              FROM event
              ORDER BY id_event ASC";
}

$data = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

    <!-- ===================== SIDEBAR ===================== -->

    <div class="sidebar">
        <div class="logo">
            <i class="bi fs-1"></i>
            <h3>Event Management</h3>
        </div>

        <a href="dashboard.php" class="active">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="tambah.php">
            <i class="bi bi-plus-circle"></i>
            Tambah Data
        </a>

        <a href="laporan.php">
            <i class="bi bi-file-earmark-text"></i>
            Laporan
        </a>

        <a
            href="../logout.php"
            onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

    <!-- ===================== CONTENT ===================== -->

    <div class="content">
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-secondary">
            Selamat datang,
            <b><?= $_SESSION['nama']; ?></b>
        </p>

        <!-- ===================== CARD ===================== -->

        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card info-card card-blue shadow">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h2><?= $totalEvent['total']; ?></h2>
                            <p class="mb-0">Total Event</p>
                        </div>
                        <i class="bi bi-calendar-event-fill fs-1"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card info-card card-green shadow">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h2><?= $totalPeserta['total']; ?></h2>
                            <p class="mb-0">Total Peserta</p>
                        </div>
                        <i class="bi bi-people-fill fs-1"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card info-card card-yellow shadow">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h2><?= $eventBulan['total']; ?></h2>
                            <p class="mb-0">Event Bulan Ini</p>
                        </div>
                        <i class="bi bi-calendar-check-fill fs-1"></i>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card info-card card-cyan shadow">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h2><?= $totalLokasi['total']; ?></h2>
                            <p class="mb-0">Total Lokasi</p>
                        </div>
                        <i class="bi bi-pin-map-fill fs-1"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================== TABEL ===================== -->

        <div class="table-container shadow">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Data Pendaftaran Event</h4>
                <div>
                    <a href="tambah.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        Tambah Data
                    </a>
                </div>
            </div>

            <form method="GET" class="mb-3">
                <div class="input-group search-box">
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari nama peserta..."
                        value="<?= isset($_GET['cari']) ? $_GET['cari'] : ''; ?>">

                    <button class="btn btn-primary">
                         <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Event</th>
                            <th>Nama Peserta</th>
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Bukti</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($data)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['id_event']; ?></td>
                                <td><?= $row['nama_peserta']; ?></td>
                                <td><?= $row['nama_event']; ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                <td><?= $row['lokasi']; ?></td>
                                <td>

                                    <?php if ($row['bukti'] != "") { ?>
                                        <a
                                            href="../uploads/<?= $row['bukti']; ?>"
                                            target="_blank"
                                            class="btn btn-info btn-sm">

                                            <i class="bi bi-eye-fill"></i>

                                        </a>

                                    <?php } else { ?>
                                        <span class="badge bg-secondary">
                                            Belum Ada
                                        </span>
                                    <?php } ?>

                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a
                                            href="edit.php?id=<?= $row['id_event']; ?>"
                                            class="btn btn-warning action-btn">

                                            <i class="bi bi-pencil-square"></i>

                                        </a>
                                        <a
                                            href="../event_proses.php?hapus=<?= $row['id_event']; ?>"
                                            class="btn btn-danger action-btn"
                                            onclick="return confirm('Yakin ingin menghapus data?')">

                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>