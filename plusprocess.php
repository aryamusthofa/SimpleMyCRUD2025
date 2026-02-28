<?php
include 'myconnection.php';
session_start();

$name = $_POST['your_name'];
$nis = $_POST['your_nis'];
$address = $_POST['your_address'];
$username = $_SESSION['login_user'];

// cari id user berdasarkan username
$result = mysqli_query($myconnection, "SELECT id FROM armuzzuser WHERE username='$username'");
$user = mysqli_fetch_assoc($result);
$user_id = $user['id'];

$query = "INSERT INTO mystudenttables (your_name, your_nis, your_address, user_id) VALUES ('$name', '$nis', '$address', '$user_id')";
mysqli_query($myconnection, $query);

header("Location: index.php");
?>
