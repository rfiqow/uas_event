<?php

session_start();

include "config/Database.php";

$db = new Database();
$conn = $db->koneksi;


// ===================== REGISTER =====================

if(isset($_POST['register'])){

    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // Cek password
    if($password != $konfirmasi){

        echo "<script>
                alert('Konfirmasi password tidak sama!');
                window.location='view/register.php';
              </script>";
        exit;
    }

    // Cek username
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){

        echo "<script>
                alert('Username sudah digunakan!');
                window.location='view/register.php';
              </script>";
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users(nama, username, password)
              VALUES('$nama', '$username', '$passwordHash')";

    if(mysqli_query($conn, $query)){

        echo "<script>
                alert('Registrasi berhasil!');
                window.location='view/login.php';
              </script>";

    }else{

        echo "<script>
                alert('Registrasi gagal!');
                window.location='view/register.php';
              </script>";

    }

}



// ===================== LOGIN =====================

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username'";

    $data = mysqli_query($conn, $query);

    if(mysqli_num_rows($data) > 0){

        $user = mysqli_fetch_assoc($data);

        if(password_verify($password, $user['password'])){

            $_SESSION['login'] = true;
            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];

            header("Location:view/dashboard.php");
            exit;

        }

    }

    echo "<script>
            alert('Username atau Password salah!');
            window.location='view/login.php';
          </script>";

}