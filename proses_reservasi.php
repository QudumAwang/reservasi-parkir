<?php

$input_user = $_POST['user'];
$input_lokasi = $_POST['lokasi'];

include('database.php');

// Create connection
$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


$sql_check = "SELECT * FROM `reservasi` WHERE `reservasi` = '$input_lokasi'";
$result_check = $conn->query($sql_check);

if ($result_check->num_rows > 0) {
  
  header("Location:halaman_utama.php?error=0");
} else {
  // Jika lokasi belum terisi, lakukan insert
  $sql = "INSERT INTO `reservasi`(`username`, `reservasi`) VALUES ('$input_user','$input_lokasi')";

  if ($conn->query($sql) === TRUE) {
    session_start();
    $_SESSION['user'] = $input_user;
    header("Location:halaman_utama.php?error=1"); // Reservasi berhasil
  } else {
    header("Location:halaman_utama.php?error=0"); // Reservasi gagal
  }
}

$conn->close();
?>
