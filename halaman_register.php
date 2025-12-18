<html>
<head>

    <title>Register Akun</title>
    <link href="alldesign.css" rel="stylesheet">
    <script>
        
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        
        if (error === '1') {
            
            alert("Username already in use. Please use another username!");
        }
    </script>
</head>
<body>
    <br>
    <h1>RESERVASI PARKIR</h1>
    <div class="container">
        <header>
            <h1>Register Akun</h1>
        </header>
        <br>
    <form action="proses_register.php" method="POST">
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
                <td>email</td>
                <td>:</td>
                <td><input type="text" name="email"></td>
            </tr>
            <tr>
                <td><a>Already have account? </a><a href="index.php" style="color:black;">Login!</a></td>
                <td></td>
                <td><button class="formbutton" type="submit">Register</button></td>
            </tr>

        </table>
    </form>
    </div>
</body>
</html>