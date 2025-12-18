<?php

$input_user = $_POST['user'];
$input_pass = $_POST['pass'];
$db_user = "qudumawangdwicahyo";
$db_pass = "qudumawangdwicahyo";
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

if($input_user == 'admin' && $input_pass == 'admin'){
  session_start();
  $_SESSION['user'] = $input_user;
  header("Location:halaman_beranda.php");

} elseif($input_user == 'admins' && $input_pass == 'admins'){
  session_start();
  $_SESSION['user'] = $input_user;
  header("Location:halaman_utama_admin.php");

} elseif($input_user == $db_user && $input_pass == $db_pass){
  session_start();
  $_SESSION['user'] = $input_user;
  header("Location:halaman_beranda.php");

} elseif ($result->num_rows > 0) {
    echo "ditemukan username";
    session_start();
    $_SESSION['user'] = $input_user;
    $_SESSION['pass'] = $input_pass;
    header("Location:halaman_utama.php?error=4");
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