
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Data</title>

    <link href="alldesign.css" rel="stylesheet">



</head>
<body>
<?php

$input_user = $_POST['user'];
$input_pass = $_POST['pass'];

include('database.php');

// Create connection
$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";

$sql = "SELECT * FROM `datauser` WHERE `username`='".$input_user."' AND `password`='".$input_pass."'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "ditemukan username";
    session_start();
    $_SESSION['user'] = $input_user;
    header("Location:proses_data2.php?error=1");
} else {
    echo "username tidak ditemukan";
    header("Location:index.php?error=1");
}

//database
//$db_user = "admin";
//$db_pass = "admin";

//if($input_user == $db_user && $input_pass == $db_pass){
//    session_start();
//    $_SESSION['user'] = $input_user;
//    header("Location:beranda.php");
//} else {
//    header("Location:index.php?error=1");
//    exit();
//}
$conn->close();
?>
<div class="container">
<form action="proses_data.php" method="POST">
        <table>
            <tr>
                <td>username</td>
                <td>:</td>
                <td><input type="text" name="user" value="$input_user"></td>
            </tr>
            <tr>
                <td>password</td>
                <td>:</td>
                <td><input type="password" name="pass" value="$input_pass"></td>
            </tr>
        </table>
    </form>
</div>
</body>
</html>