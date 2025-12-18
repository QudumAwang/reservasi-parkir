<?php

$input_user = $_POST['user'];
$input_reservasi = $_POST['lokasi'];
$input_update = $_POST['reservasi'];

include('database.php');

// Create connection
$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$sql = "UPDATE reservasi SET username='$input_user', reservasi='$input_update' WHERE username='$input_user' and reservasi='$input_reservasi'";

if (mysqli_query($conn, $sql)) {
  session_start();
  $_SESSION['user'] = $input_user;
  header("Location:halaman_utama.php?error=3");
} else {
  header("Location:halaman_update.php?error=1");
}

mysqli_close($conn);
?>