<?php

session_start();

include "config/Database.php";

$db = new Database();
$conn = $db->koneksi;


// ===================== TAMBAH DATA =====================

if (isset($_POST['tambah'])) {

    $id_event = $_POST['id_event'];
    $nama_peserta = mysqli_real_escape_string($conn, trim($_POST['nama_peserta']));
    $nama_event = mysqli_real_escape_string($conn, trim($_POST['nama_event']));
    $tanggal = $_POST['tanggal'];
    $lokasi = mysqli_real_escape_string($conn, trim($_POST['lokasi']));

    // Upload Bukti

    $bukti = "";

    if ($_FILES['bukti']['name'] != "") {

        $bukti = time() . "_" . $_FILES['bukti']['name'];
        $tmp = $_FILES['bukti']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $bukti);
    }

    $query = "INSERT INTO event
              (id_event, nama_peserta, nama_event, tanggal, lokasi, bukti)
              VALUES
              ('$id_event', '$nama_peserta', '$nama_event', '$tanggal', '$lokasi', '$bukti')";

    if (mysqli_query($conn, $query)) {

        echo "
            <script>

                alert('Data berhasil ditambahkan!');

                window.location='view/dashboard.php';

            </script>
        ";

    } else {

        echo "
            <script>

                alert('Data gagal ditambahkan!');

                window.location='view/tambah.php';

            </script>
        ";

    }

}

// ===================== EDIT DATA =====================

if (isset($_POST['edit'])) {

    $id_event = $_POST['id_event'];
    $nama_peserta = mysqli_real_escape_string($conn, trim($_POST['nama_peserta']));
    $nama_event = mysqli_real_escape_string($conn, trim($_POST['nama_event']));
    $tanggal = $_POST['tanggal'];
    $lokasi = mysqli_real_escape_string($conn, trim($_POST['lokasi']));
    $bukti = $_POST['bukti_lama']; // Bisa kosong ("") kalau belum ada file

        if ($_FILES['bukti']['name'] != "") {

            // Hapus file lama jika memang ada
            if ($bukti != "" && file_exists("uploads/" . $bukti)) {
                unlink("uploads/" . $bukti);
            }
            // Upload file baru
            $bukti = time() . "_" . $_FILES['bukti']['name'];
            move_uploaded_file(
                $_FILES['bukti']['tmp_name'],
                "uploads/" . $bukti
            );
}

    $query = "UPDATE event SET

                nama_peserta = '$nama_peserta',
                nama_event = '$nama_event',
                tanggal = '$tanggal',
                lokasi = '$lokasi',
                bukti = '$bukti'

              WHERE id_event = '$id_event'";

    if (mysqli_query($conn, $query)) {

        echo "

        <script>

            alert('Data berhasil diupdate!');

            window.location='view/dashboard.php';

        </script>

        ";

    } else {

        echo "

        <script>

            alert('Data gagal diupdate!');

            window.location='view/edit.php?id=$id_event';

        </script>

        ";

    }

}

// ===================== HAPUS DATA =====================

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"DELETE FROM event WHERE id_event='$id'");

    header("Location:view/dashboard.php");
    exit;

}

?>