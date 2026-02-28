<!DOCTYPE html>
<html>
<head>
    <title>CRUD MyData Student</title>
</head>
<body>
    <a href="index.php">BACK</a>
    <br/><br/>
    <h3>ADD DATA STUDENT</h3>
    <form method="post" action="plusprocess.php">
        <table>
            <tr>
                <td>Name</td>
                <td><input type="text" name="your_name" required></td>
            </tr>
            <tr>
                <td>NIS</td>
                <td><input type="text" name="your_nis" required pattern="[0-9]{1,20}" title="Masukkan hanya angka"></td>
            </tr>
            <tr>
                <td>Address</td>
                <td><input type="text" name="your_address" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="SAVE"></td>
            </tr>
        </table>
    </form>
</body>
</html>
