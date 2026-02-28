<!DOCTYPE html>
<html>
<head>
    <title>My CRUD</title>
</head>
<body>
    <h2>My Data Project in SMK Negeri 1 Wonosobo</h2>
    <br/>
    <a href="plusdate.php">+ ADD Student</a>
    <br/><br/>
    <table border="1">
        <tr>
            <th>Number</th>
            <th>Name</th>
            <th>NIS</th>
            <th>Address</th>
            <th>Options</th>
        </tr>
        <?php
        include 'auth.php';
        include 'myconnection.php';
        $number = 1;
        $username = $_SESSION['login_user'];
        $result = mysqli_query($myconnection, "SELECT id FROM armuzzuser WHERE username='$username'");
        $user = mysqli_fetch_assoc($result);
        $user_id = $user['id'];
        $query = "SELECT * FROM mystudenttables WHERE user_id='$user_id'";
        $result = mysqli_query($myconnection, $query);
        $result = mysqli_query($myconnection, $query);
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $number++; ?></td>
            <td><?php echo htmlspecialchars($row['your_name']); ?></td>
            <td><?php echo htmlspecialchars($row['your_nis']); ?></td>
            <td><?php echo htmlspecialchars($row['your_address']); ?></td>
            <td>
                <a href="theeditting.php?id=<?php echo $row['your_id']; ?>">Edit</a>
                <a href="executed.php?id=<?php echo $row['your_id']; ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <h1></h1>
    <h1></h1>
    <h1></h1>
    <p>Welcome, <?php echo $_SESSION['login_user']; ?> | <a href="logout.php">Logout</a></p>
</body>
</html>
