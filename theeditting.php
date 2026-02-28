<?php
include 'myconnection.php';
$id = $_GET['id'];
$data = mysqli_query($myconnection, "SELECT * FROM mystudenttables WHERE your_id='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>
    <a href="index.php">BACK</a>
    <h3>EDIT STUDENT DATA</h3>
    <form method="post" action="editingprocess.php">
        <input type="hidden" name="your_id" value="<?php echo $row['your_id']; ?>">
        <table>
            <tr>
                <td>Name</td>
                <td><input type="text" name="your_name" value="<?php echo $row['your_name']; ?>" required></td>
            </tr>
            <tr>
                <td>NIS</td>
                <td><input type="number" name="your_nis" value="<?php echo $row['your_nis']; ?>" required></td>
            </tr>
            <tr>
                <td>Address</td>
                <td><input type="text" name="your_address" value="<?php echo $row['your_address']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="UPDATE"></td>
            </tr>
        </table>
    </form>
</body>
</html>
