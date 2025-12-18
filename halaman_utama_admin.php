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


<html>

<head>

    <title>Reservasi Parkir</title>
    <link href="alldesign.css" rel="stylesheet">    
    <script>
        
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        
        if (error === '1') {
            
            alert("Reservasi Berhasil dilakukan");
        } if (error === '0') {
            alert("Reservasi gagal karna sudah di pesan!");
        } if (error === '2'){
            alert("Reservasi berhasil dihapus");
        } if (error === '3') {
            alert("Reservasi berhasil diubah");
        } if (error === '4'){
            alert("Login Berhasil");
        }
    </script>
    <style>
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

.kontainer {
    width: 50%;
    margin: auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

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

.reservasi-kotak {
    width: 50px;
    height: 50px;
    margin: 5px;
    display: inline-block;
    text-align: center;
    line-height: 50px;
    font-weight: bold;
    color: white;
    border-radius: 5px;
    text-decoration: none;
}

.tersedia {
    background-color: green;
}

.terisi {
    background-color: red;
        }


.baris-lokasi {
    display: flex;
    justify-content: center;
    margin-bottom: 10px;
}

    </style>

</head>

<body>
<div>
        <ul>
        <li><a href="halaman_utama_admin.php">Monitoring</a></li>
<li><a href="halaman_beranda_data.php">Data Reservasi</a></li>
<li><a href="halaman_beranda_edit.php">Edit Data</a></li>
<li><a href="halaman_beranda_data_list.php">Data User</a></li>
  <li><a href="proses_logout.php">Logout</a></li>
    </ul>
    </div>
<main>


        <div class="kontainer">
    <header>
        <h1>Reservasi Parkir</h1>
    </header>

    <h2>Pilih Lokasi</h2>

<?php

$user = $_SESSION['user'];
include('database.php');
// Create connection
$conn = new mysqli("localhost", "root", "", "if0_35798213_reservasiparkir");

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$reservasiLokasi1 = ["A1", "A2", "A3", "A4"];
$reservasiLokasi2 = ["B1", "B2", "B3", "B4"];
$reservedLokasi = [];
$sql = "SELECT reservasi FROM `reservasi`";
//$sql = "SELECT `user_id`, `username`, `password`, `email`, `username`, `reservasi` FROM `datauser`, `reservasi`";
//$sql = "SELECT * from `datauser` INNER JOIN `reservasi` ON reservasi.username = datauser.username where reservasi.username = datauser.username";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $reservedLokasi[] = $row["reservasi"];
    }
}

// Tampilkan kotak reservasi
echo "<div class='baris-lokasi'>";
foreach ($reservasiLokasi1 as $lokasi1) {
  $class = in_array($lokasi1, $reservedLokasi) ? 'terisi' : 'tersedia';

  if ($class === 'terisi') {
      // tombol delete (merah)
      echo "<div>
              <form action='proses_delete_admin.php' method='POST'>
                  <input type='hidden' name='user' value='$user'>
                  <input type='hidden' name='lokasi' value='$lokasi1'>
                  <button type='submit' class='reservasi-kotak $class'>$lokasi1</button>
              </form>
            </div>";
  } else {
      // tombol insert (hijau)
      echo "<div>
              <form action='proses_update_admin.php' method='POST'>
                  <input type='hidden' name='user' value='admin'>
                  <input type='hidden' name='lokasi' value='$lokasi1'>
                  <button type='submit' class='reservasi-kotak $class'>$lokasi1</button>
              </form>
            </div>";
  }
}

echo "</div>";

echo "<div class='baris-lokasi'>";
foreach ($reservasiLokasi2 as $lokasi2) {
  $class = in_array($lokasi2, $reservedLokasi) ? 'terisi' : 'tersedia';

  if ($class === 'terisi') {
      // tombol delete (merah)
      echo "<div>
              <form action='proses_delete_admin.php' method='POST'>
                  <input type='hidden' name='user' value='$user'>
                  <input type='hidden' name='lokasi' value='$lokasi2'>
                  <button type='submit' class='reservasi-kotak $class'>$lokasi2</button>
              </form>
            </div>";
  } else {
      // tombol insert (hijau)
      echo "<div>
              <form action='proses_update_admin.php' method='POST'>
                  <input type='hidden' name='user' value='admin'>
                  <input type='hidden' name='lokasi' value='$lokasi2'>
                  <button type='submit' class='reservasi-kotak $class'>$lokasi2</button>
              </form>
            </div>";
  }
}

echo "</div>";
  $conn->close();
?>


    <form action="proses_reservasi.php" method="POST">
    <table>
            <tr>
                <td>Reservasi tempat dan waktu</td>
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
                <td><input class="formbutton" type="submit" value="Pesan"></td>
            </tr>
<p><i>Note : Nama Pemesan harus sama dengan username</i></p>
        </table>
    </form>
    </div>
    </main>


</body>

</html>