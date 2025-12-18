<?php
session_start();
if(!isset($_SESSION['user'])){
    echo "<script>alert('Harus Login'); window.location.href='index.php';</script>";
    exit();

}  
include('database.php');

// Create connection
$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data</title>
    <link href="alldesign.css" rel="stylesheet">
  <style>

.tabledata {
  border: 1px solid black;
  border-collapse: collapse;
  width: 100%;
}

.thdata {
  border: 1px solid black;
  background-color: #04AA6D;
  text-align: center;
  padding: 8px;
}
.tddara {
  border: 1px solid black;
  background-color: #04AA6D;
  text-align: center;
  padding: 8px;
}

.trdata {
  border: 1px solid black;
  background-color: #04AA6D;
  text-align: center;
}

.thdata {
  border: 1px solid black;
  background-color: #04AA6D;
  color: white;
}

ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  background-color: #333;
}

li {
  float: left;
}

li a {
  display: block;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
}

li a:hover:not(.active) {
  background-color: #111;
}
</style>
</head>
<body>
  <div>
    <ul>
<li><a href="halaman_beranda.php">Monitoring</a></li>
<li><a href="halaman_beranda_data.php">Data User</a></li>
<li><a href="halaman_beranda_edit.php">Edit Data</a></li>
<li><a href="halaman_beranda_data_list.php">List Data Reservasi</a></li>
</ul>
</div>
<br>
<?php

include('database.php');
// Create connection
$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}


$sql = "SELECT * FROM `datauser`";
//$sql = "SELECT `user_id`, `username`, `password`, `email`, `username`, `reservasi` FROM `datauser`, `reservasi`";
//$sql = "SELECT * from `datauser` INNER JOIN `reservasi` ON reservasi.username = datauser.username where reservasi.username = datauser.username";
$result = $conn->query($sql);

 if ($result->num_rows > 0)  {     
    echo "<table class='tabledata'><tr class='trdata'><th class='thdata'>username</th><th class='thdata'>password</th><th class='thdata'>email</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr class='trdata'><td class='thdata'>" . $row["username"]. "</td><td class='thdata'>" . md5($row["password"]).  "</td><td class='thdata'>" . $row["email"]. "</td></tr>";
      }
      echo "</table>";
  }
  $conn->close();
?>


<div class="container">
<form action="proses_update.php" method="POST">
    <table>
            <tr>
                <td>Reservasi Awal</td>
                <td>:</td>
                <td><label for="lokasi"></label>
  <input list="lokasis" name="lokasi" id="lokasi" type="text"><datalist id="lokasis">
    <option value="A1">
    <option value="A2">
    <option value="A3">
    <option value="A4">

    <option value="B1">
    <option value="B2">
    <option value="B3">
    <option value="B4">

  </datalist></td>
            </tr>

            <tr>
                <td>Ubah Reservasi</td>
                <td>:</td>
                <td><label for="reservasi"></label>
  <input list="reservasis" name="reservasi" id="reservasi" type="text"><datalist id="reservasis">
    <option value="A1">
    <option value="A2">
    <option value="A3">
    <option value="A4">

    <option value="B1">
    <option value="B2">
    <option value="B3">
    <option value="B4">

  </datalist></td>
            </tr>
            <tr>
                <td>Nama Pemesan</td>
                <td>:</td>
                <td><input type="text" name="user"></td>
            </tr>
            <tr>
            <td></td>
            <td></td>
      <td><input class="formbutton" type="submit" value="Ubah">
</td>
</tr>
</table>
</form>

<br>
<br>
<form action="proses_delete.php" method="POST">
    <table>
            <tr>
                <td>Reservasi</td>
                <td>:</td>
                <td><label for="lokasi"></label>
  <input list="lokasis" name="lokasi" id="lokasi" type="text"><datalist id="lokasis">
    <option value="A1">
    <option value="A2">
    <option value="A3">
    <option value="A4">

    <option value="B1">
    <option value="B2">
    <option value="B3">
    <option value="B4">

  </datalist></td>
            </tr>
            <tr>
                <td>Nama Pemesan</td>
                <td>:</td>
                <td><input type="text" name="user"></td>
            </tr>
            <tr>
            <td></td>
            <td></td>
      <td><input class="formbutton" type="submit" value="Batalkan">
</td>
</tr>
</table>
</form>



</div>
</body>
</html>

