<?php

$input_user = $_POST['user'];
$input_pass = $_POST['pass'];
$input_email = $_POST['email'];

include('database.php');

// Create connection
$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO `datauser`(`username`, `password`, `email`)
        VALUES ('$input_user','$input_pass','$input_email')";

if ($conn->query($sql) === TRUE) {
  session_start();
  $_SESSION['user'] = $input_user;
  header("Location:index.php?error=0");
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
  header("Location:halaman_register.php?error=1");
}

$conn->close();
?>