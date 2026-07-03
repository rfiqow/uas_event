<?php

include "../config/Database.php";

$db = new Database();
$conn = $db->koneksi;

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Event.xls");

$query = "SELECT * FROM event ORDER BY id_event ASC";

$data = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>

    <h2>Laporan Data Event</h2>

    <table border="1">

        <tr>

            <th>No</th>
            <th>ID Event</th>
            <th>Nama Peserta</th>
            <th>Nama Event</th>
            <th>Tanggal</th>
            <th>Lokasi</th>

        </tr>

        <?php

        $no = 1;

        while ($row = mysqli_fetch_assoc($data)) {

        ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $row['id_event']; ?></td>

                <td><?= $row['nama_peserta']; ?></td>

                <td><?= $row['nama_event']; ?></td>

                <td><?= $row['tanggal']; ?></td>

                <td><?= $row['lokasi']; ?></td>

            </tr>

        <?php } ?>

    </table>

</body>

</html>