<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Data</title>

    <link href="alldesign.css" rel="stylesheet">

    <script>
        
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        
        if (error === '1') {
            
            alert("Masukkan Username sekali lagi!");
        }
</script>
</head>
<body>
    <div class="container">
<form action="halaman_data.php" method="POST">
        <table>
            <tr>
                <td>username</td>
                <td>:</td>
                <td><input type="text" name="user"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><input class="formbutton" type="submit" value="Login"></td>
            </tr>

        </table>
    </form>
</div>
</body>
</html>