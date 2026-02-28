<?php
include 'myconnection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM armuzzuser WHERE username='$username'";
    $result = mysqli_query($myconnection, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login_user'] = $user['username'];
        header("Location: index.php");
    } else {
        echo "Login failed.";
    }
}
?>

<h2>Login</h2>
<form method="post">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" value="Login">
</form>

<h5>
<p> Did Not Have Account? Click This: <a href="register.php">Register Now</a></p>
</h5>
