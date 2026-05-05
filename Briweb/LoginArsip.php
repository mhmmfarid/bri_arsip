<?php
include 'Konfigurasi/koneksi.php';
session_start();
if (isset($_POST['submit'])){
    $user= $_POST['pn'];
    $pass= $_POST['password'];


    $sql = "SELECT * FROM tb_akun WHERE pn='$user' AND password='$pass'";
    $result = mysqli_query($koneksi, $sql);
    
    if ($result->num_rows > 0){
      $row = mysqli_fetch_assoc($result);
     $_SESSION['id'] = $row['pn'];
     $_SESSION['pass'] = $row['password'];
      header("location:tampil_berkas_masuk.php");
      exit();
    }else{
      echo "<script>alert('ID atau Password Anda salah. Silahkan coba lagi')</script>";
    }
}
?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BRI Login Arsip</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: linear-gradient(#243ACC, #3E82E7);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .wave-header {
        width: 100%;
        position: relative;
    }

    .navbar {
        width: 100%;
        background-color: #041525;
        color: #8693A1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 50px;
    }

    .logo {
        display: flex;
        align-items: center;
    }

    .navbar-center {
        display: flex;
        justify-content: center;
        flex: 1;
    }

    .navbar ul {
        list-style: none;
        display: flex;
    }

    .navbar ul li {
        margin: 0 15px;
    }

    .navbar ul li a {
        text-decoration: none;
        color: #8693A1;
    }

    .navbar ul li a:hover {
        color: #fff;
    }

    .navbar ul li a.active {
        color: #00509F;
        border-bottom: 2px solid #00509F;
    }

    .login-container {
        text-align: center;
        color: white;
    }

    .illustration img {
        position: relative;
        top: -150px;
        max-width: 400px;
    }

    .login-form .input-group {
        position: relative;
        top: -150px;
        margin: 15px 0;
    }

    .login-form input {
        width: 400px;
        padding: 10px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
    }

    .login-form button {
        position: relative;
        top: -150px;
        width: 100%;
        padding: 10px;
        background-color: #1058AC;
        border: none;
        color: white;
        font-size: 18px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .login-form button:hover {
        background-color: #0d4481;
        color: rgb(190, 190, 190);
    }

    @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 10px 20px;
                text-align: center;
            }

            .login-form .input-group {
                top: -50px;
            }

            .navbar-center ul {
                flex-direction: column;
                align-items: center;
            }

            .navbar ul li {
                margin: 10px 0;
            }

            .login-form input,
            .login-form button {
                max-width: 100%;
                top: -50px;
            }

            .illustration img {
                width: 100%;
                justify-content: center;
                top: -50px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 10px;
            }

            .navbar ul li a {
                font-size: 14px;
            }

            .login-form input,
            .login-form button {
                width: 90%;
            }

            .illustration img {
                width: 70%;
                top: -30px;
            }
        }

</style>
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <a href="#"><img src="image/bri-logo.png" alt="bri-logo" width="100" height="50"></a>
        </div>
        <div class="navbar-center">
            <ul>
                <li><a href="LoginArsip.php" class="active">Arsip</a></li>
                <li><a href="LoginPajak.php">Pajak</a></li>
            </ul>
        </div>
        <div class="alerts">
            <ul>
                <li><a href="#">Alerts <i class="fa-solid fa-bell"></i></a></li>
            </ul>
        </div>
    </div>

    <div class="wave-header">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="#1058AC" fill-opacity="1" d="M0,160L80,181.3C160,203,320,245,480,266.7C640,288,800,288,960,256C1120,224,1280,160,1360,128L1440,96L1440,0L1360,0C1280,0,1120,0,960,0C800,0,640,0,480,0C320,0,160,0,80,0L0,0Z"></path>
            <text x="50%" y="30%" dominant-baseline="middle" text-anchor="middle" fill="white" font-family="Poppins" font-size="40px">SELAMAT DATANG!</text>
        </svg>
    </div>
    <div class="illustration">
        <img src="image/bri-1.png" alt="BRI Card" width="350px">
    </div>
    <div class="login-container">
        <div class="login-form">
            <form name="Flogin" method="POST">
                <div class="input-group">
                    <input type="text" placeholder="Masukan PN" id="pn" name="pn" maxlength="8" required>
                </div>
                <div class="input-group">
                    <input type="password" placeholder="Masukan Password" id="password" name="password" maxlength="16" required>
                </div>
                <button type="submit" name="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
