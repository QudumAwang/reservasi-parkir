<?php

$input_user = $_POST['user'];
$input_reservasi = $_POST['lokasi'];

include('database.php');

// Create connection
$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}


$sql = "DELETE FROM reservasi WHERE username='$input_user' and reservasi='$input_reservasi'";

if (mysqli_query($conn, $sql)) {
  session_start();
  $_SESSION['user'] = $input_user;
  header("Location:halaman_utama.php?error=2");
} else {
  echo "Error deleting record: " . mysqli_error($conn);
  header("Location:halaman_delete.php?error=1");
}

mysqli_close($conn);
?>