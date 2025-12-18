<html>

<head>
    <title>Login Reservasi Parkir</title>
    <link href="alldesign.css" rel="stylesheet">
    
</head>
<body>
<script>
        
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        
        if (error === '1') {
            
            alert("Username atau Password Salah!");
        } if (error === '0') {
            alert("Register berhasil");
        }

    </script>
    <br>
    <h1>RESERVASI PARKIR</h1>

    
    <div class="container">
        <header>
            <h1>Login Akun</h1>
        </header>
        <br>
    <form action="proses_login.php" method="POST">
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
                <td><a>Dont have account? </a><a href="halaman_register.php" style="color:black;">Register!</a></td>
                <td></td>
                <td><input class="formbutton" type="submit" value="Login"></td>
            </tr>

        </table>
    </form>
    </div>
</body>

</html>