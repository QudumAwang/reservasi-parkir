<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delete Data</title>


    <script>
        
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        
        if (error === '1') {
            
            alert("Reservasi gagal dihapus");
        } 
    </script>
<link href="alldesign.css" rel="stylesheet">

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
    </style>
</head>
<body>
<div>
        <ul>
  <li><a href="halaman_utama.php">Kembali</a></li>
  <li><a href="proses_logout.php">Logout</a></li>
    </ul>
    </div>

    
    <div class="container">
        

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

</body>
</html>