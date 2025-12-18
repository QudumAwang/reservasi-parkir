

<!DOCTYPE html>
<html>
<head>
    <title>Data Reservasi</title>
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
  <li><a href="halaman_utama.php">Kembali</a></li>
  <li><a href="proses_logout.php">Logout</a></li>
  <li><a href="halaman_update.php">Ubah Reservasi</a></li>
  <li><a href="halaman_delete.php">Batalkan Reservasi</a></li>
    </ul>
    </div>
    <br>
    <br>
<?php

$input_user = $_POST['user'];

    include('database.php');

$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");
$sql = "SELECT * FROM reservasi where `username`='".$input_user."'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  echo "<table class='tabledata'><tr class='trdata'><th class='thdata'>Nama Pemesan</th><th class='thdata'>Reservasi</th></tr>";
  while($row = $result->fetch_assoc()) {
    echo "<tr class='trdata'><td class='thdata'>" . $row["username"]. "</td><td class='thdata'>" . $row["reservasi"].  "</td></tr>";
  }
  echo "</table>";
} else {
  echo "<p style='text-align: center;'>Tidak ada Reservasi ditemukan<p>";
}
$conn->close();
?>
<br>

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