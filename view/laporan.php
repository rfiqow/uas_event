<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/Database.php";

$db = new Database();
$conn = $db->koneksi;

// ===================== FILTER =====================

$where = "";

if (isset($_GET['filter'])) {
    $event = mysqli_real_escape_string($conn, $_GET['event']);
    $lokasi = mysqli_real_escape_string($conn, $_GET['lokasi']);

    $where = "WHERE 1=1";

    if ($event != "") {
        $where .= " AND nama_event LIKE '%$event%'";
    }

    if ($lokasi != "") {
        $where .= " AND lokasi LIKE '%$lokasi%'";
    }
}

$query = "SELECT * FROM event
          $where
          ORDER BY tanggal DESC";

$data = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Event</title>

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

        <a href="dashboard.php">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="tambah.php">
            <i class="bi bi-plus-circle"></i>
            Tambah Data
        </a>

        <a href="laporan.php" class="active">
            <i class="bi bi-file-earmark-text"></i>
            Laporan
        </a>

        <a href="../logout.php" onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

    <!-- ===================== CONTENT ===================== -->

    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>
                <i class="bi bi-file-earmark-text"></i>
                Laporan Data Event
            </h2>

            <div>
                <a href="../report/pdf.php" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf"></i>
                    Export PDF
                </a>

                <a href="../report/excel.php" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i>
                    Export Excel
                </a>
            </div>

        </div>

        <!-- FILTER -->

        <div class="card shadow mb-4">

            <div class="card-header">
                <b>
                    <i class="bi bi-funnel-fill"></i>
                    Filter Laporan
                </b>
            </div>

            <div class="card-body">

                <form method="GET">

                    <div class="row">

                        <div class="col-md-5">
                            <label class="form-label">Nama Event</label>

                            <input
                                type="text"
                                name="event"
                                class="form-control"
                                value="<?= isset($_GET['event']) ? $_GET['event'] : ''; ?>"
                                placeholder="Masukkan nama event">
                        </div>

                        <div class="col-md-5">
                            <label class="form-label">Lokasi</label>

                            <input
                                type="text"
                                name="lokasi"
                                class="form-control"
                                value="<?= isset($_GET['lokasi']) ? $_GET['lokasi'] : ''; ?>"
                                placeholder="Masukkan lokasi">
                        </div>

                        <div class="col-md-2 d-flex align-items-end">

                            <button
                                type="submit"
                                name="filter"
                                class="btn btn-primary w-100">

                                <i class="bi bi-search"></i>
                                Filter

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <!-- TABEL -->

        <div class="card shadow">

            <div class="card-header">
                <b>
                    <i class="bi bi-table"></i>
                    Data Event
                </b>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Event</th>
                                <th>Nama Peserta</th>
                                <th>Nama Event</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Bukti</th>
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

                                            <i class="bi bi-eye"></i>
                                            Lihat

                                        </a>

                                    <?php } else { ?>

                                        <span class="badge bg-secondary">
                                            Tidak Ada
                                        </span>

                                    <?php } ?>

                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</body>

</html>