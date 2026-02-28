<?php


include 'auth.php';
include 'myconnection.php';


$id = $_GET['id'];

$query = "DELETE FROM mystudenttables WHERE your_id='$id'";
mysqli_query($myconnection, $query) or die("Delete Failed: " . mysqli_error($myconnection));

header("Location: index.php");



// koneksi database include 'koneksi.php';

// menangkap data id yang di kirim dari url
// $id = $_GET['id'];
// menghapus data dari database mysqli_query($koneksi,”delete from tb_siswa where id='$id'“);

// mengalihkan halaman kembali ke index.php header(“location:index.php”);

?>
