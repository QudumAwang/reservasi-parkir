<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Data</title>

    <link href="alldesign.css" rel="stylesheet">
</head>
<body>
    <h1>Data Reservasi</h1>
<div class="container">
<header>
        <h1>Login</h1>
    </header>
<form action="proses_data.php" method="POST">

    <p>Login ulang untuk melihat reservasi yang telah dibuat</p>
        <table>
            <tr>
                <td>username</td>
                <td>:</td>
                <td><input type="text" name="user"></td>
            </tr>
            <tr>
                <td>password</td>
                <td>:</td>
                <td><input type="password" name="pass"></td>
            </tr>
            <tr>
                <td><a class="button" href="halaman_utama.php">Kembali</a></td>
                <td></td>
                <td><input class="formbutton" type="submit" value="Login"></td>
            </tr>

        </table>
    </form>
    </div>
</body>
</html>