<?php
include 'myconnection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO armuzzuser (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($myconnection, $query)) {
        header("Location: login.php");
    } else {
        echo "Register failed: " . mysqli_error($myconnection);
    }
}
?>

<h2>Register</h2>
<form method="post">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" value="Register">
</form>
<h5>
<p>Do You Have An Account? Click This: <a href="login.php">Login Now</a></p>
</h5>
