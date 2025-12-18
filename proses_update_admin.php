<?php
session_start();
if (!isset($_SESSION['user'])) {
    echo "<script>alert('Harus Login'); window.location.href='index.php';</script>";
    exit();
}

$user = $_POST['user'];
$lokasi = $_POST['lokasi'];

include('database.php');


$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$sql_cek = "SELECT * FROM reservasi WHERE reservasi = '$lokasi'";
$result = $conn->query($sql_cek);

if ($result->num_rows > 0) {
    header("Location: halaman_utama_admin.php?error=0");
} else {
    $sql = "INSERT INTO reservasi (username, reservasi) VALUES ('$user', '$lokasi')";
    if ($conn->query($sql) === TRUE) {
        header("Location: halaman_utama_admin.php?error=1");
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
