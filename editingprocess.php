<?php


// koneksi database include 'koneksi.php';
// menangkap data yang di kirim dari form
// $id = $_POST['id'];
// $nama = $_POST['nama'];
// $nis = $_POST['nis'];
// $alamat = $_POST['alamat'];

// update data ke database
// mysqli_query($koneksi,”update tb_siswa setnama ='$nama', nis='$nis', alamat= ’$alamat’ WHERE id = '$id'“);

// mengalihkan halaman kembali ke index.php

// header(“location:index.php”);

/*
?>
// Disini kita hubungkan dulu dengan file koneksi.
include 'koneksi.php';
kemudian kita tangkap data yang dikirim dari form edit
$id = $_POST['id'];
$nama = $_POST['nama'];
$nis = $_POST['nis'];
$alamat = $_POST['alamat'];
Kemudian kita update ke database dengan query berikut

mysqli_query($koneksi,”update tb_siswa set nama='$nama', nis='$nim', alamat='$alamat' where id='$id'“);
dan terakhir setelah data berhasil di update. halaman akan di alihkan kembali ke file index.php atau halaman depan kita.
header(“location:index.php”);
Sekarang mari kita coba, apakah berhasil?
jalankan pada browser dan klik edit. di sini saya akan mencoba mengedit data mahasiswa yang bernama “Abdul Wibowo”. dan saya mengubah namanya menjadi “Abdul Wahab”. dan klik tombol simpan.
*/


include 'auth.php';
include 'myconnection.php';

$id = $_POST['your_id'];
$name = $_POST['your_name'];
$nis = $_POST['your_nis'];
$address = $_POST['your_address'];

$query = "UPDATE mystudenttables SET your_name='$name', your_nis='$nis', your_address='$address' WHERE your_id='$id'";
mysqli_query($myconnection, $query) or die("Update Failed: " . mysqli_error($myconnection));

header("Location: index.php");
?>

 
