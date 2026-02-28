<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "studentmydate";

// Buat koneksi
$myconnection = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Tidak Terhubug ke Database: " . mysqli_connect_error();
    exit();
}
?>


